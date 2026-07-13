<?php

namespace Tests\Unit;

use App\Exceptions\BlockonomicsException;
use App\Services\BlockonomicsService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class BlockonomicsServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.blockonomics.api_key' => 'private-test-key',
            'services.blockonomics.match_callback' => 'blockonomics/callback',
            'services.blockonomics.new_address_url' => 'https://www.blockonomics.co/api/new_address',
        ]);

        Http::preventStrayRequests();
    }

    public function test_it_requests_a_fresh_btc_address_with_bearer_authentication(): void
    {
        Http::fake([
            'www.blockonomics.co/api/new_address*' => Http::response([
                'address' => 'bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh',
            ]),
        ]);

        $address = app(BlockonomicsService::class)->createBtcAddress();

        $this->assertSame('bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh', $address);
        Http::assertSent(fn (Request $request) => $request->hasHeader('Authorization', 'Bearer private-test-key')
            && str_contains($request->url(), 'match_callback=blockonomics%2Fcallback')
            && str_contains($request->url(), 'crypto=BTC')
            && str_contains($request->url(), 'reset=0'));
    }

    public function test_it_rejects_an_invalid_address_response(): void
    {
        Http::fake([
            'www.blockonomics.co/api/new_address*' => Http::response(['address' => 'not-a-bitcoin-address']),
        ]);

        $this->expectException(BlockonomicsException::class);
        $this->expectExceptionMessage('invalid BTC address');

        app(BlockonomicsService::class)->createBtcAddress();
    }

    public function test_upstream_error_details_and_api_key_are_not_exposed(): void
    {
        Http::fake([
            'www.blockonomics.co/api/new_address*' => Http::response([
                'message' => 'Sensitive diagnostic private-test-key',
            ], 500),
        ]);

        try {
            app(BlockonomicsService::class)->createBtcAddress();
            $this->fail('Expected a BlockonomicsException.');
        } catch (BlockonomicsException $exception) {
            $this->assertStringNotContainsString('private-test-key', $exception->getMessage());
            $this->assertSame(502, $exception->responseStatus());
        }
    }

    public function test_unauthorized_key_has_a_sanitized_configuration_error(): void
    {
        Http::fake([
            'www.blockonomics.co/api/new_address*' => Http::response(['message' => 'Leaked upstream detail'], 401),
        ]);

        try {
            app(BlockonomicsService::class)->createBtcAddress();
            $this->fail('Expected a BlockonomicsException.');
        } catch (BlockonomicsException $exception) {
            $this->assertSame(503, $exception->responseStatus());
            $this->assertStringNotContainsString('Leaked upstream detail', $exception->getMessage());
        }
    }

    public function test_callback_mismatch_has_a_sanitized_configuration_error(): void
    {
        Http::fake([
            'www.blockonomics.co/api/new_address*' => Http::response([
                'status' => 400,
                'error' => [
                    'message' => 'Sensitive upstream callback detail',
                    'code' => 1049,
                ],
            ], 400),
        ]);

        try {
            app(BlockonomicsService::class)->createBtcAddress();
            $this->fail('Expected a BlockonomicsException.');
        } catch (BlockonomicsException $exception) {
            $this->assertSame(503, $exception->responseStatus());
            $this->assertStringContainsString('store callback', $exception->getMessage());
            $this->assertStringNotContainsString('Sensitive upstream callback detail', $exception->getMessage());
        }
    }
}

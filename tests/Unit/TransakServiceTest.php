<?php

namespace Tests\Unit;

use App\Exceptions\TransakException;
use App\Services\TransakService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TransakServiceTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.transak.environment' => 'staging',
            'services.transak.api_key' => 'test-api-key',
            'services.transak.api_secret' => 'test-api-secret',
            'services.transak.referrer_domain' => 'https://example.test',
            'services.transak.token_url' => 'https://api-stg.transak.com/partners/api/v2/refresh-token',
            'services.transak.widget_session_url' => 'https://api-gateway-stg.transak.com/api/v2/auth/session',
            'services.transak.order_url' => 'https://api-stg.transak.com/partners/api/v2/order',
        ]);

        Cache::flush();
        Http::preventStrayRequests();
    }

    public function test_it_generates_and_caches_a_token_before_creating_widget_sessions(): void
    {
        Http::fake([
            config('services.transak.token_url') => Http::response([
                'data' => ['accessToken' => 'partner-token', 'expiresAt' => now()->addDays(7)->timestamp],
            ]),
            config('services.transak.widget_session_url') => Http::response([
                'data' => ['widgetUrl' => 'https://global-stg.transak.com?sessionId=test-session'],
            ]),
        ]);

        $service = app(TransakService::class);
        $parameters = ['crypto_currency' => 'BTC', 'fiat_currency' => 'USD', 'fiat_amount' => 100];

        $this->assertStringContainsString('global-stg.transak.com', $service->createWidgetUrl($parameters, '203.0.113.5', 'user@example.test'));
        $service->createWidgetUrl($parameters, '203.0.113.5', 'user@example.test');

        Http::assertSentCount(3);
        Http::assertSent(fn (Request $request) => $request->url() === config('services.transak.token_url')
            && $request->hasHeader('api-secret', 'test-api-secret')
            && $request['apiKey'] === 'test-api-key');
        Http::assertSent(fn (Request $request) => $request->url() === config('services.transak.widget_session_url')
            && $request->hasHeader('access-token', 'partner-token')
            && $request->hasHeader('x-api-key', 'test-api-key')
            && $request->hasHeader('x-user-ip', '203.0.113.5')
            && data_get($request->data(), 'widgetParams.productsAvailed') === 'BUY'
            && data_get($request->data(), 'widgetParams.email') === 'user@example.test');
    }

    public function test_it_refreshes_the_access_token_once_after_unauthorized_widget_response(): void
    {
        Http::fake([
            config('services.transak.token_url') => Http::sequence()
                ->push(['data' => ['accessToken' => 'expired-token', 'expiresAt' => now()->addDays(7)->timestamp]])
                ->push(['data' => ['accessToken' => 'fresh-token', 'expiresAt' => now()->addDays(7)->timestamp]]),
            config('services.transak.widget_session_url') => Http::sequence()
                ->push(['error' => ['message' => 'Unauthorized']], 401)
                ->push(['data' => ['widgetUrl' => 'https://global-stg.transak.com?sessionId=fresh']], 200),
        ]);

        $url = app(TransakService::class)->createWidgetUrl([
            'crypto_currency' => 'ETH',
            'fiat_currency' => 'EUR',
        ], '198.51.100.10');

        $this->assertSame('https://global-stg.transak.com?sessionId=fresh', $url);
        Http::assertSentCount(4);
    }

    public function test_it_rejects_untrusted_widget_urls(): void
    {
        Http::fake([
            config('services.transak.token_url') => Http::response([
                'data' => ['accessToken' => 'partner-token', 'expiresAt' => now()->addDays(7)->timestamp],
            ]),
            config('services.transak.widget_session_url') => Http::response([
                'data' => ['widgetUrl' => 'https://malicious.example/widget'],
            ]),
        ]);

        $this->expectException(TransakException::class);
        $this->expectExceptionMessage('invalid widget URL');

        app(TransakService::class)->createWidgetUrl([
            'crypto_currency' => 'USDT',
            'fiat_currency' => 'INR',
        ], '192.0.2.4');
    }

    public function test_third_party_error_details_are_not_exposed(): void
    {
        Http::fake([
            config('services.transak.token_url') => Http::response([
                'error' => ['message' => 'Leaked upstream secret: test-api-secret'],
            ], 500),
        ]);

        try {
            app(TransakService::class)->createWidgetUrl([
                'crypto_currency' => 'BTC',
                'fiat_currency' => 'USD',
            ], '192.0.2.8');
            $this->fail('Expected a TransakException.');
        } catch (TransakException $exception) {
            $this->assertStringNotContainsString('test-api-secret', $exception->getMessage());
            $this->assertSame(503, $exception->responseStatus());
        }
    }

    public function test_invalid_staging_key_has_an_actionable_sanitized_error(): void
    {
        Http::fake([
            config('services.transak.token_url') => Http::response([
                'error' => ['message' => 'Invalid API key with sensitive upstream diagnostics'],
            ], 400),
        ]);

        $this->expectException(TransakException::class);
        $this->expectExceptionMessage('Confirm that the key belongs to the staging environment.');

        app(TransakService::class)->createWidgetUrl([
            'crypto_currency' => 'BTC',
            'fiat_currency' => 'USD',
        ], '192.0.2.9');
    }

    public function test_card_checkout_locks_the_btc_wallet_and_purchase_details(): void
    {
        Http::fake([
            config('services.transak.token_url') => Http::response([
                'data' => ['accessToken' => 'partner-token', 'expiresAt' => now()->addDays(7)->timestamp],
            ]),
            config('services.transak.widget_session_url') => Http::response([
                'data' => ['widgetUrl' => 'https://global-stg.transak.com?sessionId=card-session'],
            ]),
        ]);

        app(TransakService::class)->createWidgetUrl([
            'crypto_currency' => 'BTC',
            'fiat_currency' => 'USD',
            'fiat_amount' => 125,
            'lock_fiat_amount' => true,
            'wallet_address' => 'bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh',
            'network' => 'bitcoin',
            'payment_method' => 'credit_debit_card',
            'hide_exchange_screen' => true,
            'partner_order_id' => 'card_test_order',
            'partner_customer_id' => 'USER100',
        ], '203.0.113.10', 'buyer@example.test');

        Http::assertSent(fn (Request $request) => $request->url() === config('services.transak.widget_session_url')
            && data_get($request->data(), 'widgetParams.fiatAmount') === 125
            && data_get($request->data(), 'widgetParams.walletAddress') === 'bc1qxy2kgdygjrsqtzq2n0yrf2493p83kkfjhx0wlh'
            && data_get($request->data(), 'widgetParams.disableWalletAddressForm') === true
            && data_get($request->data(), 'widgetParams.paymentMethod') === 'credit_debit_card'
            && data_get($request->data(), 'widgetParams.hideExchangeScreen') === true
            && data_get($request->data(), 'widgetParams.partnerOrderId') === 'card_test_order');
    }

    public function test_it_fetches_order_status_with_partner_credentials(): void
    {
        Http::fake([
            config('services.transak.token_url') => Http::response([
                'data' => ['accessToken' => 'partner-token', 'expiresAt' => now()->addDays(7)->timestamp],
            ]),
            config('services.transak.order_url').'/transak-order-1' => Http::response([
                'data' => [
                    '_id' => 'transak-order-1',
                    'status' => 'COMPLETED',
                    'cryptoCurrency' => 'BTC',
                ],
            ]),
        ]);

        $order = app(TransakService::class)->fetchOrder('transak-order-1');

        $this->assertSame('COMPLETED', $order['status']);
        Http::assertSent(fn (Request $request) => $request->url() === config('services.transak.order_url').'/transak-order-1'
            && $request->hasHeader('access-token', 'partner-token')
            && $request->hasHeader('x-api-key', 'test-api-key'));
    }
}

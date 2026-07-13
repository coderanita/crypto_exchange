<?php

namespace Tests\Feature;

use App\Http\Middleware\User_Auth;
use App\Services\TransakService;
use Mockery;
use Tests\TestCase;

class TransakWidgetTest extends TestCase
{
    public function test_guest_cannot_access_transak_page_or_session_endpoint(): void
    {
        $this->get('/transak-test')->assertRedirect('/login');
        $this->postJson('/transak/session', [])->assertRedirect('/login');
        $this->postJson('/transak/card/session', [])->assertRedirect('/login');
        $this->postJson('/transak/card/orders/card_test/sync', [])->assertRedirect('/login');
    }

    public function test_page_does_not_render_credentials(): void
    {
        config([
            'services.transak.api_key' => 'private-test-key',
            'services.transak.api_secret' => 'private-test-secret',
        ]);

        $response = $this->withoutMiddleware(User_Auth::class)->get('/transak-test');

        $response->assertOk()
            ->assertSee('Transak staging widget')
            ->assertDontSee('private-test-key')
            ->assertDontSee('private-test-secret');
    }

    public function test_session_endpoint_validates_supported_currencies_and_amount(): void
    {
        $response = $this->withoutMiddleware(User_Auth::class)->postJson('/transak/session', [
            'crypto_currency' => 'DOGE',
            'fiat_currency' => 'GBP',
            'fiat_amount' => 1,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['crypto_currency', 'fiat_currency', 'fiat_amount']);
    }

    public function test_session_endpoint_returns_only_a_widget_url(): void
    {
        $service = Mockery::mock(TransakService::class);
        $service->shouldReceive('createWidgetUrl')
            ->once()
            ->andReturn('https://global-stg.transak.com?sessionId=test');
        $this->app->instance(TransakService::class, $service);

        $response = $this->withoutMiddleware(User_Auth::class)
            ->withSession(['s_user' => ['email' => 'user@example.test']])
            ->postJson('/transak/session', [
                'crypto_currency' => 'BTC',
                'fiat_currency' => 'USD',
                'fiat_amount' => 100,
            ]);

        $response->assertOk()
            ->assertExactJson(['widgetUrl' => 'https://global-stg.transak.com?sessionId=test']);
    }

    public function test_session_endpoint_is_rate_limited(): void
    {
        $this->withoutMiddleware(User_Auth::class);

        for ($attempt = 1; $attempt <= 6; $attempt++) {
            $this->postJson('/transak/session', [])->assertUnprocessable();
        }

        $this->postJson('/transak/session', [])->assertTooManyRequests();
    }
}

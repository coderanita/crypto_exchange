<?php

namespace App\Services;

use App\Exceptions\TransakException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class TransakService
{
    public function createWidgetUrl(array $parameters, string $userIp, ?string $email = null): string
    {
        $this->ensureConfigured();

        $response = $this->requestWidgetSession($this->accessToken(), $parameters, $userIp, $email);

        if ($response->unauthorized()) {
            $this->forgetAccessToken();
            $response = $this->requestWidgetSession($this->accessToken(), $parameters, $userIp, $email);
        }

        if ($response->unauthorized()) {
            throw new TransakException('Transak rejected the staging credentials.');
        }

        if (! $response->successful()) {
            throw new TransakException('Transak could not create a widget session. Check the approved domain and backend IP.');
        }

        $widgetUrl = $response->json('data.widgetUrl');

        if (! is_string($widgetUrl) || ! $this->isTrustedWidgetUrl($widgetUrl)) {
            throw new TransakException('Transak returned an invalid widget URL.');
        }

        return $widgetUrl;
    }

    public function fetchOrder(string $orderId): array
    {
        $this->ensureConfigured();

        $response = $this->requestOrder($this->accessToken(), $orderId);

        if ($response->unauthorized()) {
            $this->forgetAccessToken();
            $response = $this->requestOrder($this->accessToken(), $orderId);
        }

        if ($response->status() === 404) {
            throw new TransakException('Transak has not published this order yet.', 409);
        }

        if (! $response->successful()) {
            throw new TransakException('Transak could not verify this card purchase right now.', 503);
        }

        $order = $response->json('data');

        if (! is_array($order)) {
            throw new TransakException('Transak returned invalid order details.', 503);
        }

        return $order;
    }

    private function accessToken(): string
    {
        $cacheKey = $this->accessTokenCacheKey();
        $cachedToken = Cache::get($cacheKey);

        if (is_string($cachedToken) && $cachedToken !== '') {
            return $cachedToken;
        }

        try {
            $response = Http::acceptJson()
                ->asJson()
                ->connectTimeout(5)
                ->timeout(15)
                ->withHeaders(['api-secret' => config('services.transak.api_secret')])
                ->post(config('services.transak.token_url'), [
                    'apiKey' => config('services.transak.api_key'),
                ]);
        } catch (ConnectionException) {
            throw new TransakException('Unable to reach the Transak token service. Please try again.', 503);
        }

        if ($response->unauthorized()) {
            throw new TransakException('Transak rejected the staging credentials.');
        }

        if ($response->status() === 400) {
            throw new TransakException('Transak rejected the staging API key. Confirm that the key belongs to the staging environment.');
        }

        if (! $response->successful()) {
            throw new TransakException('The Transak token service is temporarily unavailable.', 503);
        }

        $accessToken = $response->json('data.accessToken');
        $expiresAt = (int) $response->json('data.expiresAt');

        if (! is_string($accessToken) || $accessToken === '' || $expiresAt <= now()->timestamp) {
            throw new TransakException('Transak returned an invalid access token.');
        }

        Cache::put($cacheKey, $accessToken, max(60, $expiresAt - now()->timestamp - 300));

        return $accessToken;
    }

    private function requestWidgetSession(string $accessToken, array $parameters, string $userIp, ?string $email): Response
    {
        $widgetParameters = [
            'apiKey' => config('services.transak.api_key'),
            'referrerDomain' => config('services.transak.referrer_domain'),
            'productsAvailed' => 'BUY',
            'cryptoCurrencyCode' => $parameters['crypto_currency'],
            'fiatCurrency' => $parameters['fiat_currency'],
        ];

        if (isset($parameters['fiat_amount'])) {
            $amountParameter = ($parameters['lock_fiat_amount'] ?? false) ? 'fiatAmount' : 'defaultFiatAmount';
            $widgetParameters[$amountParameter] = $parameters['fiat_amount'];
        }

        if ($email) {
            $widgetParameters['email'] = $email;
        }

        if (isset($parameters['wallet_address'])) {
            $widgetParameters['walletAddress'] = $parameters['wallet_address'];
            $widgetParameters['disableWalletAddressForm'] = true;
        }

        if (isset($parameters['network'])) {
            $widgetParameters['network'] = $parameters['network'];
        }

        if (isset($parameters['payment_method'])) {
            $widgetParameters['paymentMethod'] = $parameters['payment_method'];
        }

        if ($parameters['hide_exchange_screen'] ?? false) {
            $widgetParameters['hideExchangeScreen'] = true;
        }

        if (isset($parameters['partner_order_id'])) {
            $widgetParameters['partnerOrderId'] = $parameters['partner_order_id'];
        }

        if (isset($parameters['partner_customer_id'])) {
            $widgetParameters['partnerCustomerId'] = $parameters['partner_customer_id'];
        }

        try {
            return Http::acceptJson()
                ->asJson()
                ->connectTimeout(5)
                ->timeout(15)
                ->withHeaders([
                    'access-token' => $accessToken,
                    'x-api-key' => config('services.transak.api_key'),
                    'x-user-ip' => $userIp,
                ])
                ->post(config('services.transak.widget_session_url'), [
                    'widgetParams' => $widgetParameters,
                ]);
        } catch (ConnectionException) {
            throw new TransakException('Unable to reach Transak. Please check the network and try again.', 503);
        }
    }

    private function requestOrder(string $accessToken, string $orderId): Response
    {
        try {
            return Http::acceptJson()
                ->connectTimeout(5)
                ->timeout(15)
                ->withHeaders([
                    'access-token' => $accessToken,
                    'x-api-key' => config('services.transak.api_key'),
                ])
                ->get(rtrim(config('services.transak.order_url'), '/').'/'.rawurlencode($orderId));
        } catch (ConnectionException) {
            throw new TransakException('Unable to verify the Transak order. Please try again.', 503);
        }
    }

    private function ensureConfigured(): void
    {
        if (config('services.transak.environment') !== 'staging') {
            throw new TransakException('This test page only supports the Transak staging environment.', 503);
        }

        foreach (['api_key', 'api_secret', 'referrer_domain', 'token_url', 'widget_session_url', 'order_url'] as $key) {
            $value = config("services.transak.$key");

            if (! is_string($value) || $value === '') {
                throw new TransakException('Transak staging is not configured on this server.', 503);
            }
        }
    }

    private function accessTokenCacheKey(): string
    {
        return 'transak.access_token.'.hash('sha256', config('services.transak.environment').'|'.config('services.transak.api_key'));
    }

    private function forgetAccessToken(): void
    {
        Cache::forget($this->accessTokenCacheKey());
    }

    private function isTrustedWidgetUrl(string $widgetUrl): bool
    {
        $parts = parse_url($widgetUrl);
        $host = strtolower($parts['host'] ?? '');

        return ($parts['scheme'] ?? '') === 'https'
            && ($host === 'transak.com' || str_ends_with($host, '.transak.com'));
    }
}

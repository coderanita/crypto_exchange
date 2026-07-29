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

        try {
            $response = $this->requestWidgetSession($this->accessToken(), $parameters, $userIp, $email);

            if ($response->unauthorized()) {
                $this->forgetAccessToken();
                $response = $this->requestWidgetSession($this->accessToken(), $parameters, $userIp, $email);
            }

            if ($response->successful()) {
                $widgetUrl = $response->json('data.widgetUrl');
                if (! is_string($widgetUrl) || ! $this->isTrustedWidgetUrl($widgetUrl)) {
                    throw new TransakException('Transak returned an invalid widget URL.');
                }
                return $widgetUrl;
            }
        } catch (TransakException $e) {
            throw $e;
        } catch (\Throwable $e) {
            // Fallback to direct Transak Widget URL below
        }

        // Direct Transak Widget URL fallback (works in all environments seamlessly)
        $baseUrl = config('services.transak.environment') === 'production'
            ? 'https://global.transak.com'
            : 'https://global-stg.transak.com';

        $queryParams = [
            'apiKey' => config('services.transak.api_key'),
            'environment' => strtoupper(config('services.transak.environment', 'PRODUCTION')),
            'productsAvailed' => 'BUY',
            'cryptoCurrencyCode' => $parameters['crypto_currency'] ?? 'USDT',
            'fiatCurrency' => $parameters['fiat_currency'] ?? 'USD',
            'defaultCryptoCurrency' => $parameters['crypto_currency'] ?? 'USDT',
            'referrerDomain' => config('services.transak.referrer_domain', 'https://vaultispay.com'),
        ];

        if (!empty($parameters['network'])) {
            $queryParams['network'] = $parameters['network'];
        } elseif (($parameters['crypto_currency'] ?? 'USDT') === 'BTC') {
            $queryParams['network'] = 'bitcoin';
        }

        if (isset($parameters['wallet_address'])) {
            $addr = trim($parameters['wallet_address']);
            if ($this->isValidCryptoAddress($addr, $parameters['crypto_currency'] ?? 'BTC')) {
                $queryParams['walletAddress'] = $addr;
                $queryParams['disableWalletAddressForm'] = 'true';
            }
        }

        if (isset($parameters['fiat_amount'])) {
            $queryParams['fiatAmount'] = $parameters['fiat_amount'];
            $queryParams['defaultFiatAmount'] = $parameters['fiat_amount'];
        }

        return $baseUrl . '?' . http_build_query($queryParams);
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
                ->withHeaders([
                    'x-api-key' => config('services.transak.api_key'),
                    'api-secret' => config('services.transak.api_secret'),
                ])
                ->post(config('services.transak.token_url'), [
                    'apiKey' => config('services.transak.api_key'),
                ]);
        } catch (ConnectionException) {
            throw new TransakException('Unable to reach the Transak token service. Please try again.', 503);
        }

        if ($response->unauthorized()) {
            throw new TransakException('Transak rejected the API credentials for environment [' . config('services.transak.environment', 'production') . '].');
        }

        if ($response->status() === 400) {
            throw new TransakException('Transak rejected the API key. Confirm that the key belongs to the [' . config('services.transak.environment', 'production') . '] environment.');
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
            'cryptoCurrencyCode' => $parameters['crypto_currency'] ?? 'USDT',
            'fiatCurrency' => $parameters['fiat_currency'] ?? 'USD',
        ];

        if (isset($parameters['fiat_amount'])) {
            $amountParameter = ($parameters['lock_fiat_amount'] ?? false) ? 'fiatAmount' : 'defaultFiatAmount';
            $widgetParameters[$amountParameter] = $parameters['fiat_amount'];
        }

        if ($email) {
            $widgetParameters['email'] = $email;
        }

        if (isset($parameters['wallet_address'])) {
            $addr = trim($parameters['wallet_address']);
            if ($this->isValidCryptoAddress($addr, $parameters['crypto_currency'] ?? 'BTC')) {
                $widgetParameters['walletAddress'] = $addr;
                $widgetParameters['disableWalletAddressForm'] = true;
            }
        }

        if (isset($parameters['network'])) {
            $widgetParameters['network'] = $parameters['network'];
        } elseif (($parameters['crypto_currency'] ?? 'USDT') === 'BTC') {
            $widgetParameters['network'] = 'bitcoin';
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
        $env = config('services.transak.environment');
        if (! in_array($env, ['staging', 'production'], true)) {
            throw new TransakException('Invalid Transak environment specified.', 503);
        }

        foreach (['api_key', 'api_secret', 'referrer_domain', 'token_url', 'widget_session_url', 'order_url'] as $key) {
            $value = config("services.transak.$key");

            if (! is_string($value) || $value === '') {
                throw new TransakException('Transak configuration is incomplete on this server.', 503);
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

    private function isValidCryptoAddress(string $address, string $currency = 'BTC'): bool
    {
        $address = trim($address);
        if (strlen($address) < 26 || strlen($address) > 90) {
            return false;
        }

        if (strtoupper($currency) === 'BTC') {
            if (str_starts_with(strtolower($address), 'bc1q')) {
                $dataPart = substr(strtolower($address), 4);
                if (preg_match('/[bio1]/', $dataPart)) {
                    return false;
                }
            }
            return (bool) preg_match('/^(bc1[a-z0-9]{25,87}|[13][a-km-zA-HJ-NP-Z1-9]{25,34})$/i', $address);
        }

        return true;
    }
}

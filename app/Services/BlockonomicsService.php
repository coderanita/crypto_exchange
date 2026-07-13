<?php

namespace App\Services;

use App\Exceptions\BlockonomicsException;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class BlockonomicsService
{
    public function createBtcAddress(): string
    {
        $apiKey = config('services.blockonomics.api_key');
        $matchCallback = config('services.blockonomics.match_callback');
        $endpoint = config('services.blockonomics.new_address_url');

        if (! is_string($apiKey) || $apiKey === '' || ! is_string($matchCallback) || $matchCallback === '' || ! is_string($endpoint) || $endpoint === '') {
            throw new BlockonomicsException('Blockonomics is not configured on this server.', 503);
        }

        try {
            $response = Http::acceptJson()
                ->withToken($apiKey)
                ->connectTimeout(5)
                ->timeout(15)
                ->post($endpoint.'?'.http_build_query([
                    'match_callback' => $matchCallback,
                    'crypto' => 'BTC',
                    'reset' => 0,
                ]));
        } catch (ConnectionException) {
            throw new BlockonomicsException('Unable to reach Blockonomics. Please try again.', 503);
        }

        if ($response->status() === 401) {
            throw new BlockonomicsException('Blockonomics rejected the API key. Check the configured store API key.', 503);
        }

        if ($response->status() === 400) {
            throw new BlockonomicsException('Blockonomics could not match this store callback. Check the configured callback URL.', 503);
        }

        if ($response->status() === 409) {
            throw new BlockonomicsException('Attach a BTC wallet to the configured Blockonomics store.', 503);
        }

        if (! $response->successful()) {
            throw new BlockonomicsException('Blockonomics could not generate a BTC address. Check the store callback configuration.');
        }

        $address = $response->json('address');

        if (! is_string($address) || ! $this->isBitcoinAddress($address)) {
            throw new BlockonomicsException('Blockonomics returned an invalid BTC address.');
        }

        return $address;
    }

    public function qrCodeUrl(string $address): string
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=300x300&data='.urlencode($address);
    }

    private function isBitcoinAddress(string $address): bool
    {
        return preg_match('/^(?:[13][a-km-zA-HJ-NP-Z1-9]{25,34}|bc1[ac-hj-np-z02-9]{11,71})$/', $address) === 1;
    }
}

<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CryptoPriceService
{
    private const FRESH_CACHE_KEY = 'crypto.price.btc_usd';

    private const LAST_CACHE_KEY = 'crypto.price.btc_usd.last';

    public function cached(): float
    {
        $cache = Cache::store('file');

        return max(0, (float) ($cache->get(self::FRESH_CACHE_KEY) ?? $cache->get(self::LAST_CACHE_KEY, 0)));
    }

    public function current(): float
    {
        $cache = Cache::store('file');

        try {
            return (float) $cache->remember(self::FRESH_CACHE_KEY, now()->addMinutes(5), function () use ($cache) {
                $response = Http::acceptJson()
                    ->connectTimeout(1)
                    ->timeout(3)
                    ->get('https://www.blockonomics.co/api/price', ['currency' => 'USD'])
                    ->throw();

                $price = (float) $response->json('price');

                if ($price <= 0) {
                    throw new \RuntimeException('The BTC price provider returned an invalid price.');
                }

                $cache->forever(self::LAST_CACHE_KEY, $price);

                return $price;
            });
        } catch (\Throwable $exception) {
            Log::warning('BTC price refresh failed.', ['message' => $exception->getMessage()]);

            return max(0, (float) $cache->get(self::LAST_CACHE_KEY, 0));
        }
    }
}

<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\Http;

$apiKey = 'd672b294-cdc1-430e-bcc6-32804fce836b';
$apiSecret = '7DOmlv2ZcaUCRJxVUkJ0Ww==';
$userIp = '127.0.0.1';
$referrerDomain = 'https://vaultispay.com';

// Step 1: Refresh Token with x-api-key and api-secret headers
$tokenRes = Http::withHeaders([
    'x-api-key' => $apiKey,
    'api-secret' => $apiSecret,
    'Content-Type' => 'application/json',
])->post('https://api.transak.com/partners/api/v2/refresh-token', [
    'apiKey' => $apiKey,
]);

echo "Step 1 Token Status: " . $tokenRes->status() . "\n";
echo "Step 1 Body:\n" . $tokenRes->body() . "\n\n";

$accessToken = $tokenRes->json('data.accessToken');

// Step 2: Widget Session with x-user-ip, x-api-key, access-token headers and widgetParams payload
$sessionRes = Http::withHeaders([
    'x-user-ip' => $userIp,
    'x-api-key' => $apiKey,
    'access-token' => $accessToken,
    'Content-Type' => 'application/json',
])->post('https://api-gateway.transak.com/api/v2/auth/session', [
    'widgetParams' => [
        'apiKey' => $apiKey,
        'referrerDomain' => $referrerDomain,
        'productsAvailed' => 'BUY',
        'cryptoCurrencyCode' => 'USDT',
        'fiatCurrency' => 'USD',
        'fiatAmount' => 100,
    ]
]);

echo "Step 2 Session Status: " . $sessionRes->status() . "\n";
echo "Step 2 Body:\n" . $sessionRes->body() . "\n\n";

if ($sessionRes->successful()) {
    echo "SUCCESSFUL WIDGET URL: " . $sessionRes->json('data.widgetUrl') . "\n";
}

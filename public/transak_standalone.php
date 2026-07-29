<?php
/**
 * Ultimate Transak Production API & SDK Debugger
 * Single-file PHP & HTML tool with raw response inspector & JS SDK launcher
 */

error_reporting(E_ALL);
ini_set('display_errors', '1');

$apiKey = $_POST['api_key'] ?? 'd672b294-cdc1-430e-bcc6-32804fce836b';
$apiSecret = $_POST['api_secret'] ?? '7DOmlv2ZcaUCRJxVUkJ0Ww==';
$referrerDomain = $_POST['referrer_domain'] ?? 'https://vaultispay.com';
$fiatAmount = $_POST['fiat_amount'] ?? '100';
$cryptoCurrency = $_POST['crypto_currency'] ?? 'USDT';
$walletAddress = $_POST['wallet_address'] ?? '';

$userIp = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
if ($userIp === '::1' || $userIp === '127.0.0.1') {
    $userIp = '203.0.113.195';
}

$cacheFile = sys_get_temp_dir() . '/transak_prod_token_' . md5($apiKey) . '.json';

if (isset($_POST['action']) && $_POST['action'] === 'clear_cache') {
    if (file_exists($cacheFile)) {
        unlink($cacheFile);
    }
}

// -------------------------------------------------------------
// STEP 1: Refresh Access Token
// -------------------------------------------------------------
$accessToken = null;
$step1Raw = '';
$step1Status = 0;
$step1Cached = false;

if (file_exists($cacheFile) && !isset($_POST['force_refresh'])) {
    $cacheData = json_decode(file_get_contents($cacheFile), true);
    if (isset($cacheData['token']) && isset($cacheData['expires_at']) && $cacheData['expires_at'] > time() + 300) {
        $accessToken = $cacheData['token'];
        $step1Cached = true;
        $step1Status = 200;
        $step1Raw = json_encode(['info' => 'Loaded from local temp cache', 'data' => $cacheData], JSON_PRETTY_PRINT);
    }
}

if (!$accessToken) {
    $ch = curl_init('https://api.transak.com/partners/api/v2/refresh-token');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'x-api-key: ' . trim($apiKey),
            'api-secret: ' . trim($apiSecret),
            'Content-Type: application/json',
            'Accept: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode(['apiKey' => trim($apiKey)]),
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $step1Raw = curl_exec($ch);
    $step1Status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $json1 = json_decode($step1Raw, true);
    if ($step1Status === 200 && !empty($json1['data']['accessToken'])) {
        $accessToken = $json1['data']['accessToken'];
        $expiresAt = $json1['data']['expiresAt'] ?? (time() + 600000);
        file_put_contents($cacheFile, json_encode([
            'token' => $accessToken,
            'expires_at' => $expiresAt,
        ]));
    }
}

// -------------------------------------------------------------
// STEP 2: Request Session API Widget URL
// -------------------------------------------------------------
$step2Raw = '';
$step2Status = 0;
$sessionWidgetUrl = null;

if ($accessToken) {
    $sessionPayload = [
        'widgetParams' => [
            'apiKey' => trim($apiKey),
            'referrerDomain' => trim($referrerDomain),
            'productsAvailed' => 'BUY',
            'cryptoCurrencyCode' => $cryptoCurrency,
            'fiatCurrency' => 'USD',
            'defaultCryptoCurrency' => $cryptoCurrency,
            'fiatAmount' => (float)$fiatAmount,
        ]
    ];

    if (!empty($walletAddress)) {
        $sessionPayload['widgetParams']['walletAddress'] = trim($walletAddress);
        $sessionPayload['widgetParams']['disableWalletAddressForm'] = true;
    }

    $ch = curl_init('https://api-gateway.transak.com/api/v2/auth/session');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'x-user-ip: ' . $userIp,
            'x-api-key: ' . trim($apiKey),
            'access-token: ' . $accessToken,
            'Content-Type: application/json',
            'Accept: application/json',
        ],
        CURLOPT_POSTFIELDS => json_encode($sessionPayload),
        CURLOPT_TIMEOUT => 15,
        CURLOPT_SSL_VERIFYPEER => true,
    ]);
    $step2Raw = curl_exec($ch);
    $step2Status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $json2 = json_decode($step2Raw, true);
    if ($step2Status === 200 && !empty($json2['data']['widgetUrl'])) {
        $sessionWidgetUrl = $json2['data']['widgetUrl'];
    }
}

// -------------------------------------------------------------
// Direct Transak Launch URL
// -------------------------------------------------------------
$directParams = [
    'apiKey' => trim($apiKey),
    'environment' => 'PRODUCTION',
    'productsAvailed' => 'BUY',
    'cryptoCurrencyCode' => $cryptoCurrency,
    'fiatCurrency' => 'USD',
    'defaultCryptoCurrency' => $cryptoCurrency,
    'referrerDomain' => trim($referrerDomain),
    'fiatAmount' => $fiatAmount,
    'defaultFiatAmount' => $fiatAmount,
];
if (!empty($walletAddress)) {
    $directParams['walletAddress'] = trim($walletAddress);
    $directParams['disableWalletAddressForm'] = 'true';
}
$directWidgetUrl = 'https://global.transak.com?' . http_build_query($directParams);
$activeWidgetUrl = $sessionWidgetUrl ?: $directWidgetUrl;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transak Production API & SDK Debugger</title>
    <script src="https://cdn.transak.com/js/sdk/v1.1/transak.js"></script>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { background: #0b0f19; color: #cbd5e1; margin: 0; padding: 20px; font-size: 14px; }
        .container { max-width: 1300px; margin: 0 auto; }
        .top-bar { display: flex; align-items: center; justify-content: space-between; padding-bottom: 16px; margin-bottom: 20px; border-bottom: 1px solid #1e293b; }
        h1 { font-size: 20px; margin: 0; color: #38bdf8; display: flex; align-items: center; gap: 10px; }
        .badge { background: #0284c7; color: white; padding: 3px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; text-transform: uppercase; }
        .grid { display: grid; grid-template-columns: 420px 1fr; gap: 20px; }
        @media (max-width: 900px) { .grid { grid-template-columns: 1fr; } }
        .panel { background: #151d30; border: 1px solid #1e293b; border-radius: 10px; padding: 18px; margin-bottom: 16px; }
        .panel-title { font-size: 13px; font-weight: 700; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.05em; margin-top: 0; margin-bottom: 12px; }
        label { display: block; font-size: 12px; font-weight: 600; color: #94a3b8; margin-bottom: 4px; }
        input, select { width: 100%; background: #0b0f19; border: 1px solid #334155; color: white; padding: 8px 12px; border-radius: 6px; margin-bottom: 10px; font-size: 13px; }
        .btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; background: #2563eb; color: white; border: none; padding: 9px 14px; border-radius: 6px; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 13px; }
        .btn:hover { background: #1d4ed8; }
        .btn-secondary { background: #334155; }
        .btn-secondary:hover { background: #475569; }
        .btn-success { background: #16a34a; }
        .btn-success:hover { background: #15803d; }
        pre { background: #070a12; padding: 12px; border-radius: 6px; overflow-x: auto; color: #f1f5f9; font-size: 12px; border: 1px solid #1e293b; max-height: 180px; }
        .status-pill { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 11px; font-weight: 700; }
        .status-200 { background: #14532d; color: #4ade80; }
        .status-err { background: #7f1d1d; color: #fca5a5; }
        iframe { width: 100%; height: 720px; border: none; border-radius: 10px; background: white; }
        .notice-box { background: #1e1b4b; border: 1px solid #4338ca; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 12px; line-height: 1.5; color: #c7d2fe; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h1>Transak Production API & SDK Debugger <span class="badge">PROD MODE</span></h1>
        <form method="POST" style="margin: 0; display: inline;">
            <input type="hidden" name="action" value="clear_cache">
            <button type="submit" class="btn btn-secondary" style="padding: 6px 12px; font-size: 12px;">Clear Token Cache</button>
        </form>
    </div>

    <div class="notice-box">
        💡 <strong>Debugger Tip:</strong> If the iframe shows <em>"refused to connect"</em>, Transak is enforcing iframe domain protection for your API key. Click <strong>"Launch Transak Modal (SDK)"</strong> or <strong>"Open in New Tab ↗"</strong> to open Transak cleanly.
    </div>

    <div class="grid">
        <!-- LEFT COLUMN: DIAGNOSTICS & CONTROLS -->
        <div>
            <div class="panel">
                <div class="panel-title">Test Parameters</div>
                <form method="POST">
                    <label>API Key</label>
                    <input type="text" name="api_key" value="<?php echo htmlspecialchars($apiKey); ?>" required>

                    <label>API Secret</label>
                    <input type="text" name="api_secret" value="<?php echo htmlspecialchars($apiSecret); ?>" required>

                    <label>Referrer Domain</label>
                    <input type="text" name="referrer_domain" value="<?php echo htmlspecialchars($referrerDomain); ?>" required>

                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                        <div>
                            <label>Crypto</label>
                            <select name="crypto_currency">
                                <option value="USDT" <?php echo $cryptoCurrency === 'USDT' ? 'selected' : ''; ?>>USDT</option>
                                <option value="BTC" <?php echo $cryptoCurrency === 'BTC' ? 'selected' : ''; ?>>BTC</option>
                                <option value="ETH" <?php echo $cryptoCurrency === 'ETH' ? 'selected' : ''; ?>>ETH</option>
                            </select>
                        </div>
                        <div>
                            <label>Fiat Amount</label>
                            <input type="number" name="fiat_amount" value="<?php echo htmlspecialchars($fiatAmount); ?>">
                        </div>
                    </div>

                    <label>Optional Wallet Address</label>
                    <input type="text" name="wallet_address" value="<?php echo htmlspecialchars($walletAddress); ?>" placeholder="Leave blank to enter inside widget">

                    <button type="submit" class="btn" style="width: 100%; margin-top: 4px;">Re-run API Diagnostics</button>
                </form>
            </div>

            <!-- STEP 1 DEBUGGER -->
            <div class="panel">
                <div class="panel-title">Step 1: Refresh Token API</div>
                <div style="margin-bottom: 8px;">
                    HTTP Status: 
                    <span class="status-pill <?php echo $step1Status === 200 ? 'status-200' : 'status-err'; ?>">
                        <?php echo $step1Status; ?> <?php echo $step1Cached ? '(From Cache)' : ''; ?>
                    </span>
                </div>
                <label>Raw API Response:</label>
                <pre><?php echo htmlspecialchars($step1Raw ?: 'No response'); ?></pre>
            </div>

            <!-- STEP 2 DEBUGGER -->
            <div class="panel">
                <div class="panel-title">Step 2: Session API Endpoint</div>
                <div style="margin-bottom: 8px;">
                    HTTP Status: 
                    <span class="status-pill <?php echo $step2Status === 200 ? 'status-200' : 'status-err'; ?>">
                        <?php echo $step2Status ? $step2Status : 'Not Executed / Error'; ?>
                    </span>
                </div>
                <label>Raw Session Response:</label>
                <pre><?php echo htmlspecialchars($step2Raw ?: 'Session endpoint returned non-200 or was bypassed'); ?></pre>
            </div>
        </div>

        <!-- RIGHT COLUMN: LAUNCHERS & IFRAME PREVIEW -->
        <div>
            <div class="panel" style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <button type="button" onclick="launchTransakSDK()" class="btn btn-success" style="font-size: 14px; padding: 10px 18px;">
                    🚀 Launch Transak Modal (Official SDK)
                </button>
                <a href="<?php echo htmlspecialchars($activeWidgetUrl); ?>" target="_blank" class="btn btn-secondary">
                    Open Direct URL in New Tab ↗
                </a>
            </div>

            <div class="panel" style="padding: 0; overflow: hidden;">
                <iframe src="<?php echo htmlspecialchars($activeWidgetUrl); ?>" 
                        title="Transak Widget Preview"
                        allow="camera; microphone; payment; clipboard-read; clipboard-write; geolocation"
                        referrerpolicy="strict-origin-when-cross-origin">
                </iframe>
            </div>
        </div>
    </div>
</div>

<script>
function launchTransakSDK() {
    const transak = new TransakSDK({
        apiKey: '<?php echo addslashes($apiKey); ?>',
        environment: 'PRODUCTION',
        productsAvailed: 'BUY',
        cryptoCurrencyCode: '<?php echo addslashes($cryptoCurrency); ?>',
        fiatCurrency: 'USD',
        defaultCryptoCurrency: '<?php echo addslashes($cryptoCurrency); ?>',
        fiatAmount: <?php echo (float)$fiatAmount; ?>,
        referrerDomain: '<?php echo addslashes($referrerDomain); ?>',
        <?php if (!empty($walletAddress)): ?>
        walletAddress: '<?php echo addslashes($walletAddress); ?>',
        disableWalletAddressForm: true,
        <?php endif; ?>
    });

    transak.init();

    transak.on(transak.EVENTS.TRANSAK_ORDER_CREATED, (orderData) => {
        console.log('Transak Order Created:', orderData);
        alert('Order Created: ' + (orderData.status?.id || 'Success'));
    });

    transak.on(transak.EVENTS.TRANSAK_ORDER_SUCCESSFUL, (orderData) => {
        console.log('Transak Order Successful:', orderData);
        alert('Payment Completed Successfully!');
        transak.close();
    });
}
</script>
</body>
</html>

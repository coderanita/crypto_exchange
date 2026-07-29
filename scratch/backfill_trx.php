<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$deposits = \App\Models\Deposite::all();
echo "Total deposits in DB: " . $deposits->count() . "\n";
foreach ($deposits as $d) {
    echo "ID: {$d->id} | UserID: {$d->user_id} | Mode: {$d->pay_mode} | TxID: '{$d->transaction_id}' | Amount: {$d->amount}\n";
    if (empty($d->transaction_id) || trim($d->transaction_id) === '' || $d->transaction_id === null) {
        $d->transaction_id = 'BW' . time() . rand(1000, 9999);
        $d->save();
        echo " -> Updated TxID to: {$d->transaction_id}\n";
    }
}

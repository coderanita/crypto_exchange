<?php

namespace App\Http\Controllers;

use App\Exceptions\BlockonomicsException;
use App\Models\BlockonomicsPayment;
use App\Models\Notification;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use App\Services\BlockonomicsService;
use App\Services\CryptoPriceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class BlockonomicsController extends Controller
{
    public function createAddress(Request $request, BlockonomicsService $blockonomics): JsonResponse
    {
        $user = $request->attributes->get('authenticated_user');

        return $this->createAddressFor($user, $blockonomics);
    }

    public function createAddressForUser(Request $request, BlockonomicsService $blockonomics): JsonResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:users,user_id'],
        ]);

        return $this->createAddressFor(User::where('user_id', $validated['user_id'])->firstOrFail(), $blockonomics);
    }

    public function callback(Request $request, CryptoPriceService $prices): JsonResponse
    {
        $configuredSecret = (string) config('services.blockonomics.callback_secret');
        $providedSecret = (string) $request->query('secret');

        if ($configuredSecret === '' || ! hash_equals($configuredSecret, $providedSecret)) {
            Log::warning('Blockonomics callback secret mismatch.', ['configured' => $configuredSecret, 'provided' => $providedSecret]);
            return response()->json(['message' => 'Invalid callback secret.'], 403);
        }

        $validated = $request->validate([
            'txid' => ['required', 'string', 'max:255'],
            'addr' => ['required', 'string', 'max:155'],
            'value' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'integer', 'in:0,1,2'],
        ]);

        $wallet = Wallet::where('address', $validated['addr'])->where('currency', 'btc')->first();

        if (! $wallet) {
            Log::warning('Blockonomics callback address was not found.', ['address' => $validated['addr']]);

            return response()->json(['message' => 'Wallet not found.'], 404);
        }

        $btcPrice = (int) $validated['status'] === 2 ? $prices->current() : 0;
        $credited = false;

        DB::transaction(function () use ($validated, $wallet, $btcPrice, &$credited) {
            $payment = BlockonomicsPayment::where('txid', $validated['txid'])
                ->where('address', $validated['addr'])
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                $payment = BlockonomicsPayment::create([
                    'txid' => $validated['txid'],
                    'address' => $validated['addr'],
                    'user_id' => $wallet->user_id,
                    'value_satoshi' => $validated['value'],
                    'status' => $validated['status'],
                ]);
            } else {
                $payment->value_satoshi = $validated['value'];
                $payment->status = max($payment->status, (int) $validated['status']);
                $payment->save();
            }

            if ((int) $validated['status'] !== 2 || $payment->credited_at) {
                return;
            }

            if (Transaction::where('tr_id', $validated['txid'])->where('sent_from', $validated['addr'])->exists()) {
                $payment->credited_at = now();
                $payment->status = 2;
                $payment->save();

                return;
            }

            $user = User::where('user_id', $wallet->user_id)->lockForUpdate()->firstOrFail();
            $btcAmount = round(((int) $validated['value']) / 100000000, 8);
            $usdAmount = $btcPrice > 0 ? round($btcAmount * $btcPrice, 2) : 0;

            $transaction = new Transaction();
            $transaction->user_id = $wallet->user_id;
            $transaction->subject = 'Funds Deposit';
            $transaction->status = 'Credit';
            $transaction->amount = $btcAmount;
            $transaction->currency = 'BTC';
            $transaction->tr_id = $validated['txid'];
            $transaction->sent_from = $validated['addr'];
            $transaction->sent_to = '';
            $transaction->save();

            $user->btc_fund = round((float) $user->btc_fund + $btcAmount, 8);
            if ($usdAmount > 0) {
                $user->deposite += (int) round($usdAmount);
            }
            $user->save();

            $notification = new Notification();
            $notification->user_id = $wallet->user_id;
            $notification->message = 'Your BTC deposit of '.number_format($btcAmount, 8).' BTC was confirmed.';
            $notification->save();

            // Send confirmation email to user
            if (!empty($user->email)) {
                $subject = 'Deposit Confirmation: BTC Amount Credited';
                $email = $user->email;
                $formattedAmount = number_format($btcAmount, 8) . ' BTC' . ($usdAmount > 0 ? ' ($' . number_format($usdAmount, 2) . ')' : '');

                try {
                    Mail::send('emails.deposite', [
                        'subject' => $subject,
                        'name' => $user->name ?? 'Valued Customer',
                        'email' => $user->email,
                        'amount' => $formattedAmount,
                        'currency' => 'BTC',
                    ], function ($message) use ($email, $subject) {
                        $message->to($email)->subject($subject);
                    });
                } catch (\Throwable $e) {
                    Log::error('Blockonomics deposit email error: ' . $e->getMessage());
                }
            }

            $payment->credited_at = now();
            $payment->status = 2;
            $payment->save();
            $credited = true;
        });

        return response()->json([
            'success' => true,
            'credited' => $credited,
            'status' => (int) $validated['status'],
        ]);
    }

    private function createAddressFor(?User $user, BlockonomicsService $blockonomics): JsonResponse
    {
        if (! $user) {
            return response()->json(['message' => 'Authenticated user not found.'], 401);
        }

        try {
            $address = $blockonomics->createBtcAddress();
            $qrCodeUrl = $blockonomics->qrCodeUrl($address);
        } catch (BlockonomicsException $exception) {
            report($exception);

            return response()->json(['message' => $exception->getMessage()], $exception->responseStatus());
        }

        $wallet = new Wallet();
        $wallet->user_id = $user->user_id;
        $wallet->currency = 'btc';
        $wallet->address = $address;
        $wallet->qr = $qrCodeUrl;
        $wallet->save();

        return response()->json([
            'success' => true,
            'address' => $address,
            'qrCodeUrl' => $qrCodeUrl,
            'data' => [
                'pay_address' => $address,
                'qr_code_url' => $qrCodeUrl,
            ],
        ]);
    }
}

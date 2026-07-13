<?php

namespace App\Http\Controllers;

use App\Exceptions\TransakException;
use App\Models\TransakOrder;
use App\Models\Wallet;
use App\Services\TransakService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class TransakController extends Controller
{
    public function show(): View
    {
        return view('user.transak_test');
    }

    public function createSession(Request $request, TransakService $transak): JsonResponse
    {
        $validated = $request->validate([
            'crypto_currency' => ['required', Rule::in(['BTC', 'ETH', 'USDT'])],
            'fiat_currency' => ['required', Rule::in(['USD', 'INR', 'EUR'])],
            'fiat_amount' => ['nullable', 'numeric', 'min:10', 'max:10000'],
        ]);

        if (! filter_var($request->ip(), FILTER_VALIDATE_IP)) {
            return response()->json(['message' => 'A valid user IP address is required by Transak.'], 422);
        }

        $user = $request->attributes->get('authenticated_user');
        $email = $user?->email ?? data_get($request->session()->get('s_user'), 'email');

        try {
            $widgetUrl = $transak->createWidgetUrl(
                array_filter($validated, fn ($value) => $value !== null && $value !== ''),
                $request->ip(),
                is_string($email) ? $email : null,
            );
        } catch (TransakException $exception) {
            report($exception);

            return response()->json(['message' => $exception->getMessage()], $exception->responseStatus());
        }

        return response()->json(['widgetUrl' => $widgetUrl]);
    }

    public function createCardSession(Request $request, TransakService $transak): JsonResponse
    {
        $validated = $request->validate([
            'fiat_currency' => ['required', Rule::in(['USD', 'INR', 'EUR'])],
            'fiat_amount' => ['required', 'numeric', 'min:10', 'max:10000', 'decimal:0,2'],
        ]);

        if (! filter_var($request->ip(), FILTER_VALIDATE_IP)) {
            return response()->json(['message' => 'A valid user IP address is required by Transak.'], 422);
        }

        $user = $request->attributes->get('authenticated_user');

        if (! $user) {
            return response()->json(['message' => 'Authenticated user not found.'], 401);
        }

        $wallet = Wallet::where('user_id', $user->user_id)
            ->where('currency', 'btc')
            ->latest('id')
            ->first();

        if (! $wallet) {
            return response()->json(['message' => 'Generate your BTC deposit wallet before paying by card.'], 409);
        }

        $partnerOrderId = 'card_'.Str::lower((string) Str::ulid());
        $order = TransakOrder::create([
            'user_id' => $user->user_id,
            'partner_order_id' => $partnerOrderId,
            'wallet_address' => $wallet->address,
            'fiat_amount' => $validated['fiat_amount'],
            'fiat_currency' => $validated['fiat_currency'],
            'crypto_currency' => 'BTC',
            'network' => 'bitcoin',
            'payment_method' => 'credit_debit_card',
            'status' => 'WIDGET_CREATED',
        ]);

        try {
            $widgetUrl = $transak->createWidgetUrl([
                'crypto_currency' => 'BTC',
                'fiat_currency' => $validated['fiat_currency'],
                'fiat_amount' => $validated['fiat_amount'],
                'lock_fiat_amount' => true,
                'wallet_address' => $wallet->address,
                'network' => 'bitcoin',
                'payment_method' => 'credit_debit_card',
                'hide_exchange_screen' => true,
                'partner_order_id' => $partnerOrderId,
                'partner_customer_id' => (string) $user->user_id,
            ], $request->ip(), $user->email);
        } catch (TransakException $exception) {
            $order->update(['status' => 'SESSION_FAILED']);
            report($exception);

            return response()->json(['message' => $exception->getMessage()], $exception->responseStatus());
        }

        return response()->json([
            'widgetUrl' => $widgetUrl,
            'partnerOrderId' => $partnerOrderId,
            'status' => $order->status,
        ]);
    }

    public function syncCardOrder(
        Request $request,
        TransakService $transak,
        string $partnerOrderId,
    ): JsonResponse {
        $validated = $request->validate([
            'transak_order_id' => ['required', 'string', 'max:120', 'regex:/^[A-Za-z0-9_-]+$/'],
        ]);

        $user = $request->attributes->get('authenticated_user');
        $order = TransakOrder::where('partner_order_id', $partnerOrderId)
            ->where('user_id', $user?->user_id)
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Card purchase was not found.'], 404);
        }

        try {
            $details = $transak->fetchOrder($validated['transak_order_id']);
        } catch (TransakException $exception) {
            report($exception);

            return response()->json(['message' => $exception->getMessage()], $exception->responseStatus());
        }

        $remoteOrderId = (string) ($details['_id'] ?? $details['id'] ?? $details['orderId'] ?? '');
        $remoteWallet = (string) ($details['walletAddress'] ?? '');
        $remotePartnerOrderId = (string) ($details['partnerOrderId'] ?? '');
        $remotePartnerCustomerId = (string) ($details['partnerCustomerId'] ?? '');
        $remoteFiatAmount = $details['fiatAmount'] ?? null;
        $remoteFiatCurrency = strtoupper((string) ($details['fiatCurrency'] ?? ''));
        $remoteCurrency = strtoupper((string) ($details['cryptoCurrency'] ?? ''));
        $remoteNetwork = strtolower((string) ($details['network'] ?? ''));
        $remoteProduct = strtoupper((string) ($details['isBuyOrSell'] ?? ''));

        if ($remoteOrderId === ''
            || ! hash_equals($validated['transak_order_id'], $remoteOrderId)
            || ! hash_equals($order->wallet_address, $remoteWallet)
            || ($remotePartnerOrderId !== '' && ! hash_equals($order->partner_order_id, $remotePartnerOrderId))
            || ($remotePartnerCustomerId !== '' && ! hash_equals((string) $order->user_id, $remotePartnerCustomerId))
            || ! is_numeric($remoteFiatAmount)
            || number_format((float) $remoteFiatAmount, 2, '.', '') !== number_format((float) $order->fiat_amount, 2, '.', '')
            || ! hash_equals(strtoupper($order->fiat_currency), $remoteFiatCurrency)
            || $remoteCurrency !== 'BTC'
            || ! hash_equals(strtolower($order->network), $remoteNetwork)
            || ($remoteProduct !== '' && $remoteProduct !== 'BUY')) {
            return response()->json(['message' => 'Transak order details did not match this card purchase.'], 409);
        }

        $orderIdAlreadyUsed = TransakOrder::where('transak_order_id', $remoteOrderId)
            ->whereKeyNot($order->getKey())
            ->exists();

        if ($orderIdAlreadyUsed) {
            return response()->json(['message' => 'Transak order is already linked to another card purchase.'], 409);
        }

        $status = strtoupper((string) ($details['status'] ?? 'PROCESSING'));
        $status = substr(preg_replace('/[^A-Z0-9_]/', '', $status) ?: 'PROCESSING', 0, 80);

        $order->update([
            'transak_order_id' => $remoteOrderId,
            'fiat_amount' => $remoteFiatAmount,
            'fiat_currency' => $remoteFiatCurrency,
            'crypto_amount' => is_numeric($details['cryptoAmount'] ?? null) ? $details['cryptoAmount'] : $order->crypto_amount,
            'network' => $remoteNetwork,
            'payment_method' => (string) ($details['paymentOptionId'] ?? $details['paymentMethod'] ?? $order->payment_method),
            'status' => $status,
            'event_id' => $status === 'COMPLETED' ? 'ORDER_COMPLETED' : $order->event_id,
            'transaction_hash' => (string) ($details['transactionHash'] ?? $details['txHash'] ?? $order->transaction_hash),
            'completed_at' => $status === 'COMPLETED' ? ($order->completed_at ?? now()) : $order->completed_at,
        ]);

        return response()->json([
            'partnerOrderId' => $order->partner_order_id,
            'transakOrderId' => $order->transak_order_id,
            'status' => $order->status,
            'fiatAmount' => $order->fiat_amount,
            'fiatCurrency' => $order->fiat_currency,
            'cryptoAmount' => $order->crypto_amount,
            'cryptoCurrency' => $order->crypto_currency,
        ]);
    }
}

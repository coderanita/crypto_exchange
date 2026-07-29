<?php

namespace Tests\Feature;

use App\Models\TransakOrder;
use App\Models\User;
use App\Models\Wallet;
use App\Services\TransakService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class TransakCardOrderTest extends TestCase
{
    use DatabaseTransactions;

    private function getTestUser(): User
    {
        $user = User::query()->first();
        if (! $user) {
            $user = new User();
            $user->user_id = '999111';
            $user->name = 'Transak Test User';
            $user->username = 'transaktest';
            $user->email = 'transak@example.com';
            $user->password = bcrypt('secret');
            $user->status = 'Active';
            $user->save();
        }

        if (Schema::hasColumn('users', 'phone')) {
            $user->phone = '+15555555555';
        }
        if (Schema::hasColumn('users', 'country')) {
            $user->country = 'United States';
        }
        $user->save();

        return $user;
    }

    public function test_authenticated_user_can_create_a_wallet_locked_card_session(): void
    {
        $user = $this->getTestUser();
        $wallet = $this->createWallet($user, 'bc1qcardcheckoutwallet0000000000000000000000000');

        $service = Mockery::mock(TransakService::class);
        $service->shouldReceive('createWidgetUrl')
            ->once()
            ->withArgs(function (array $parameters, string $ip, ?string $email) use ($user, $wallet): bool {
                return $parameters['wallet_address'] === $wallet->address
                    && $parameters['partner_customer_id'] === (string) $user->user_id
                    && $parameters['fiat_amount'] === 125
                    && $parameters['fiat_currency'] === 'USD'
                    && $ip === '127.0.0.1'
                    && $email === $user->email;
            })
            ->andReturn('https://global-stg.transak.com?sessionId=test-card-session');
        $this->app->instance(TransakService::class, $service);

        $response = $this->withSession(['s_user' => ['id' => $user->id, 'user_id' => $user->user_id, 'phone' => '+15555555555']])
            ->postJson('/transak/card/session', [
                'fiat_currency' => 'USD',
                'fiat_amount' => 125,
            ]);

        $response->assertOk()
            ->assertJsonPath('status', 'WIDGET_CREATED')
            ->assertJsonPath('widgetUrl', 'https://global-stg.transak.com?sessionId=test-card-session');

        $this->assertDatabaseHas('transak_orders', [
            'user_id' => $user->user_id,
            'wallet_address' => $wallet->address,
            'fiat_amount' => 125,
            'fiat_currency' => 'USD',
            'crypto_currency' => 'BTC',
            'network' => 'bitcoin',
            'status' => 'WIDGET_CREATED',
        ]);
    }

    public function test_user_can_sync_a_matching_transak_order(): void
    {
        $user = $this->getTestUser();
        $order = $this->createOrder($user);

        $service = Mockery::mock(TransakService::class);
        $service->shouldReceive('fetchOrder')
            ->once()
            ->with('transak-order-1')
            ->andReturn($this->remoteOrder($order));
        $this->app->instance(TransakService::class, $service);

        $response = $this->withSession(['s_user' => ['id' => $user->id, 'user_id' => $user->user_id, 'phone' => '+15555555555']])
            ->postJson('/transak/card/orders/'.$order->partner_order_id.'/sync', [
                'transak_order_id' => 'transak-order-1',
            ]);

        $response->assertOk()
            ->assertJsonPath('status', 'COMPLETED')
            ->assertJsonPath('cryptoAmount', '0.00125000');

        $this->assertDatabaseHas('transak_orders', [
            'id' => $order->id,
            'transak_order_id' => 'transak-order-1',
            'status' => 'COMPLETED',
            'event_id' => 'ORDER_COMPLETED',
            'transaction_hash' => 'test-transaction-hash',
        ]);
    }

    public function test_sync_rejects_remote_order_with_different_purchase_details(): void
    {
        $user = $this->getTestUser();
        $order = $this->createOrder($user);

        $mismatchedOrder = array_merge($this->remoteOrder($order), [
            'fiatAmount' => 999,
        ]);

        $service = Mockery::mock(TransakService::class);
        $service->shouldReceive('fetchOrder')
            ->once()
            ->with('transak-order-1')
            ->andReturn($mismatchedOrder);
        $this->app->instance(TransakService::class, $service);

        $response = $this->withSession(['s_user' => ['id' => $user->id, 'user_id' => $user->user_id, 'phone' => '+15555555555']])
            ->postJson('/transak/card/orders/'.$order->partner_order_id.'/sync', [
                'transak_order_id' => 'transak-order-1',
            ]);

        $response->assertConflict()
            ->assertExactJson(['message' => 'Transak order details did not match this card purchase.']);

        $this->assertDatabaseHas('transak_orders', [
            'id' => $order->id,
            'status' => 'WIDGET_CREATED',
        ]);
    }

    private function createWallet(User $user, string $address): Wallet
    {
        $wallet = new Wallet();
        $wallet->user_id = $user->user_id;
        $wallet->currency = 'btc';
        $wallet->address = $address;
        $wallet->qr = 'https://example.test/qr.png';
        $wallet->save();

        return $wallet;
    }

    private function createOrder(User $user): TransakOrder
    {
        return TransakOrder::create([
            'user_id' => $user->user_id,
            'partner_order_id' => 'card_test_'.strtolower((string) str()->ulid()),
            'wallet_address' => 'bc1qsyncwallet000000000000000000000000000000',
            'fiat_amount' => 125,
            'fiat_currency' => 'USD',
            'crypto_currency' => 'BTC',
            'network' => 'bitcoin',
            'payment_method' => 'credit_debit_card',
            'status' => 'WIDGET_CREATED',
        ]);
    }

    private function remoteOrder(TransakOrder $order): array
    {
        return [
            '_id' => 'transak-order-1',
            'partnerOrderId' => $order->partner_order_id,
            'partnerCustomerId' => (string) $order->user_id,
            'walletAddress' => $order->wallet_address,
            'fiatAmount' => 125,
            'fiatCurrency' => 'USD',
            'cryptoAmount' => 0.00125,
            'cryptoCurrency' => 'BTC',
            'network' => 'bitcoin',
            'paymentOptionId' => 'credit_debit_card',
            'status' => 'COMPLETED',
            'statusHistories' => [
                [
                    'status' => 'COMPLETED',
                    'createdAt' => '2026-07-13T12:00:00.000Z',
                    'message' => 'Completed',
                ],
            ],
            'transactionHash' => 'test-transaction-hash',
        ];
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transak_orders', function (Blueprint $table) {
            $table->id();
            $table->string('user_id')->index();
            $table->string('partner_order_id', 120)->unique();
            $table->string('transak_order_id', 120)->nullable()->unique();
            $table->string('wallet_address', 155);
            $table->decimal('fiat_amount', 18, 2);
            $table->string('fiat_currency', 10);
            $table->decimal('crypto_amount', 24, 8)->nullable();
            $table->string('crypto_currency', 20)->default('BTC');
            $table->string('network', 50)->default('bitcoin');
            $table->string('payment_method', 80)->nullable();
            $table->string('status', 80)->default('WIDGET_CREATED')->index();
            $table->string('event_id', 80)->nullable();
            $table->string('transaction_hash', 190)->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transak_orders');
    }
};

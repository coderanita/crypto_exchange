<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blockonomics_payments', function (Blueprint $table) {
            $table->id();
            $table->string('txid', 64);
            $table->string('address', 155);
            $table->string('user_id', 255);
            $table->unsignedBigInteger('value_satoshi');
            $table->tinyInteger('status')->default(0);
            $table->timestamp('credited_at')->nullable();
            $table->timestamps();

            $table->unique(['txid', 'address'], 'blockonomics_tx_address_unique');
            $table->index(['user_id', 'created_at'], 'blockonomics_user_created_idx');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->decimal('btc_fund', 24, 8)->default(0)->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('btc_fund')->default(0)->change();
        });

        Schema::dropIfExists('blockonomics_payments');
    }
};

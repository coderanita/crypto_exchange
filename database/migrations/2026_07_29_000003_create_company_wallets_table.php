<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('company_wallets')) {
            Schema::create('company_wallets', function (Blueprint $table) {
                $table->id();
                $table->string('currency', 20)->default('USDT');
                $table->string('network', 50)->default('TRC20');
                $table->string('address', 190)->nullable();
                $table->text('qr_code')->nullable();
                $table->text('instructions')->nullable();
                $table->integer('status')->default(1);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('company_wallets');
    }
};

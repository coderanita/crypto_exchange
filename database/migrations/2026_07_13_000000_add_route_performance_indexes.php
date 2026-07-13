<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $indexes = [
        'users' => [
            'users_user_id_idx' => ['user_id'],
            'users_email_idx' => ['email'],
            'users_status_created_idx' => ['status', 'created_at'],
            'users_dlt_created_idx' => ['dlt_status', 'created_at'],
        ],
        'transactions' => [
            'transactions_user_created_idx' => ['user_id', 'created_at'],
            'transactions_subject_created_idx' => ['subject', 'created_at'],
        ],
        'deposite' => [
            'deposite_user_created_idx' => ['user_id', 'created_at'],
            'deposite_transaction_idx' => ['transaction_id'],
            'deposite_created_idx' => ['created_at'],
        ],
        'withrawals' => [
            'withrawals_user_created_idx' => ['user_id', 'created_at'],
            'withrawals_created_idx' => ['created_at'],
        ],
        'notifications' => [
            'notifications_user_created_idx' => ['user_id', 'created_at'],
        ],
        'transfers' => [
            'transfers_user_created_idx' => ['user_id', 'created_at'],
            'transfers_created_idx' => ['created_at'],
        ],
        'iplogs' => [
            'iplogs_created_idx' => ['created_at'],
        ],
        'wallets' => [
            'wallets_user_idx' => ['user_id'],
            'wallets_address_idx' => ['address'],
        ],
    ];

    public function up(): void
    {
        foreach ($this->indexes as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $existing = collect(Schema::getIndexes($table))->pluck('name');

            foreach ($indexes as $name => $columns) {
                if ($existing->contains($name) || ! $this->hasColumns($table, $columns)) {
                    continue;
                }

                Schema::table($table, function (Blueprint $blueprint) use ($columns, $name) {
                    $blueprint->index($columns, $name);
                });
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indexes as $table => $indexes) {
            if (! Schema::hasTable($table)) {
                continue;
            }

            $existing = collect(Schema::getIndexes($table))->pluck('name');

            foreach (array_keys($indexes) as $name) {
                if (! $existing->contains($name)) {
                    continue;
                }

                Schema::table($table, function (Blueprint $blueprint) use ($name) {
                    $blueprint->dropIndex($name);
                });
            }
        }
    }

    private function hasColumns(string $table, array $columns): bool
    {
        return collect($columns)->every(fn (string $column) => Schema::hasColumn($table, $column));
    }
};

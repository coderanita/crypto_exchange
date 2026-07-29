<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'photo')) {
                $table->string('photo')->nullable()->after('image');
            }
            if (! Schema::hasColumn('users', 'id_document')) {
                $table->string('id_document')->nullable();
            }
            if (! Schema::hasColumn('users', 'id_type')) {
                $table->string('id_type')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'photo')) {
                $table->dropColumn('photo');
            }
            if (Schema::hasColumn('users', 'id_document')) {
                $table->dropColumn('id_document');
            }
            if (Schema::hasColumn('users', 'id_type')) {
                $table->dropColumn('id_type');
            }
        });
    }
};

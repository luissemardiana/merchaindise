<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            Schema::table('bank_accounts', function (Blueprint $table) {
                if (! Schema::hasColumn('bank_accounts', 'payment_type')) {
                    $table->string('payment_type', 20)->default('bank')->after('id');
                }
                if (! Schema::hasColumn('bank_accounts', 'qris_image_path')) {
                    $table->string('qris_image_path', 500)->nullable()->after('account_number');
                }
                $table->string('account_number', 60)->nullable()->change();
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        try {
            Schema::table('bank_accounts', function (Blueprint $table) {
                foreach (['qris_image_path', 'payment_type'] as $col) {
                    if (Schema::hasColumn('bank_accounts', $col)) {
                        $table->dropColumn($col);
                    }
                }
                $table->string('account_number', 60)->nullable(false)->default('')->change();
            });
        } finally {
            Schema::enableForeignKeyConstraints();
        }
    }
};

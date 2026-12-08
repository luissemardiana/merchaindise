<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            if (! Schema::hasColumn('customers', 'university')) {
                $table->string('university', 160)->nullable()->after('whatsapp');
            }
            if (! Schema::hasColumn('customers', 'faculty')) {
                $table->string('faculty', 160)->nullable()->after('university');
            }
            if (! Schema::hasColumn('customers', 'study_program')) {
                $table->string('study_program', 120)->nullable()->after('faculty');
            }
        });

        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'shipping_option')) {
                $table->string('shipping_option', 40)->default('pickup_mm_ugm')->after('category_key');
            }
            if (! Schema::hasColumn('orders', 'shipping_cost')) {
                $table->decimal('shipping_cost', 14, 2)->default(0)->after('total');
            }
            if (! Schema::hasColumn('orders', 'admin_fee')) {
                $table->decimal('admin_fee', 14, 2)->default(0)->after('shipping_cost');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['admin_fee', 'shipping_cost', 'shipping_option'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('customers', function (Blueprint $table) {
            foreach (['study_program', 'faculty', 'university'] as $col) {
                if (Schema::hasColumn('customers', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

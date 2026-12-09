<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'sort_order')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->unsignedInteger('sort_order')->default(100)->after('is_featured');
            });
        }

        $orderMap = [
            'varsity-triwear-26' => 1,
            'baju-korsa' => 2,
            'batik-akademia' => 3,
            'identity-heavy-tee' => 4,
            'work-jacket-arunika' => 5,
        ];

        foreach ($orderMap as $slug => $sortOrder) {
            DB::table('products')
                ->where('slug', $slug)
                ->update([
                    'sort_order' => $sortOrder,
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'sort_order')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->dropColumn('sort_order');
            });
        }
    }
};

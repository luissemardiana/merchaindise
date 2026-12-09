<?php

use App\Support\ProductCatalogData;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (ProductCatalogData::products() as $spec) {
            if (empty($spec['slug']) || empty($spec['description'])) {
                continue;
            }

            $normalized = str_replace(["\r\n", "\r"], "\n", trim((string) $spec['description']));

            DB::table('products')
                ->where('slug', $spec['slug'])
                ->update([
                    'description' => $normalized,
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve product copy.
    }
};

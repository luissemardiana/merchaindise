<?php

use App\Support\ProductCatalogData;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        foreach (ProductCatalogData::products() as $spec) {
            if (empty($spec['slug']) || ! isset($spec['price'])) {
                continue;
            }

            DB::table('products')
                ->where('slug', $spec['slug'])
                ->update([
                    'price' => $spec['price'],
                    'updated_at' => now(),
                ]);
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve production pricing.
    }
};

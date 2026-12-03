<?php

use App\Support\ProductCatalogData;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('product_size_charts', function (Blueprint $table) {
            if (! Schema::hasColumn('product_size_charts', 'cutting')) {
                $table->string('cutting', 60)->nullable()->after('product_id');
            }
            if (! Schema::hasColumn('product_size_charts', 'shoulder_cm')) {
                $table->decimal('shoulder_cm', 7, 1)->nullable()->after('width_cm');
            }
            if (! Schema::hasColumn('product_size_charts', 'sleeve_cm')) {
                $table->decimal('sleeve_cm', 7, 1)->nullable()->after('shoulder_cm');
            }
        });

        // Clean up dimension-header pseudo-sizes so only real garment sizes remain selectable.
        $invalidSizeIds = DB::table('sizes')
            ->whereIn('code', ['P_LENGTH', 'L_WIDTH'])
            ->pluck('id');

        if ($invalidSizeIds->isNotEmpty()) {
            DB::table('product_sizes')->whereIn('size_id', $invalidSizeIds)->delete();
            DB::table('sizes')->whereIn('id', $invalidSizeIds)->delete();
        }

        $now = now();
        $sizeIds = [];
        foreach (ProductCatalogData::sizes() as $size) {
            $existing = DB::table('sizes')->where('code', $size['code'])->first();
            if ($existing) {
                DB::table('sizes')->where('id', $existing->id)->update([
                    'display_name' => $size['display_name'],
                    'sort_order' => $size['sort_order'],
                    'updated_at' => $now,
                ]);
                $sizeIds[] = $existing->id;
            } else {
                $sizeIds[] = DB::table('sizes')->insertGetId([
                    'code' => $size['code'],
                    'display_name' => $size['display_name'],
                    'sort_order' => $size['sort_order'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        foreach (ProductCatalogData::products() as $pData) {
            $product = DB::table('products')->where('slug', $pData['slug'])->first();
            if (! $product) {
                continue;
            }

            DB::table('products')->where('id', $product->id)->update([
                'name' => $pData['name'],
                'material' => $pData['material'],
                'description' => $pData['description'],
                'updated_at' => $now,
            ]);

            foreach ($sizeIds as $sizeId) {
                $existsPivot = DB::table('product_sizes')
                    ->where('product_id', $product->id)
                    ->where('size_id', $sizeId)
                    ->exists();

                if (! $existsPivot) {
                    DB::table('product_sizes')->insert([
                        'product_id' => $product->id,
                        'size_id' => $sizeId,
                        'stock' => 10,
                    ]);
                }
            }

            DB::table('product_size_charts')->where('product_id', $product->id)->delete();
            foreach ($pData['charts'] as $chart) {
                DB::table('product_size_charts')->insert([
                    'product_id' => $product->id,
                    'cutting' => $chart['cutting'],
                    'label' => $chart['label'],
                    'length_cm' => $chart['length_cm'],
                    'width_cm' => $chart['width_cm'],
                    'shoulder_cm' => $chart['shoulder_cm'],
                    'sleeve_cm' => $chart['sleeve_cm'],
                    'notes' => $chart['notes'],
                    'sort_order' => $chart['sort_order'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            foreach ($pData['variants'] as $variant) {
                $existingVariant = DB::table('product_variants')
                    ->where('product_id', $product->id)
                    ->where('variant_type', $variant['variant_type'])
                    ->where('variant_name', $variant['variant_name'])
                    ->first();

                if (! $existingVariant) {
                    DB::table('product_variants')->insert([
                        'product_id' => $product->id,
                        'variant_type' => $variant['variant_type'],
                        'variant_name' => $variant['variant_name'],
                        'stock' => $variant['stock'],
                        'extra_price' => 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('product_size_charts', function (Blueprint $table) {
            foreach (['cutting', 'shoulder_cm', 'sleeve_cm'] as $col) {
                if (Schema::hasColumn('product_size_charts', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

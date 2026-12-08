<?php

use App\Support\ProductCatalogData;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $disk = Storage::disk('public');

        $sourceImage = public_path('assets/images/baju-korsa-studio.jpg');
        $targetImage = 'products/baju-korsa-studio.jpg';
        if (is_file($sourceImage)) {
            $disk->put($targetImage, file_get_contents($sourceImage));
        }

        $category = DB::table('categories')
            ->whereRaw('LOWER(slug) = ?', ['korsa'])
            ->first();

        if ($category) {
            $categoryId = $category->id;
        } else {
            $categoryId = DB::table('categories')->insertGetId([
                'slug' => 'korsa',
                'name' => 'Korsa',
                'description' => 'Baju korsa dan PDH organisasi berbahan American Drill yang rapi dan tahan lama.',
                'image_url' => $targetImage,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $korsaData = collect(ProductCatalogData::products())
            ->firstWhere('slug', 'baju-korsa');

        if (! $korsaData) {
            return;
        }

        $existingProduct = DB::table('products')->where('slug', 'baju-korsa')->first();
        if ($existingProduct) {
            $productId = $existingProduct->id;
            DB::table('products')->where('id', $productId)->update([
                'category_id' => $categoryId,
                'name' => $korsaData['name'],
                'material' => $korsaData['material'],
                'description' => $korsaData['description'],
                'is_featured' => true,
                'updated_at' => $now,
            ]);
        } else {
            $productId = DB::table('products')->insertGetId([
                'category_id' => $categoryId,
                'name' => $korsaData['name'],
                'slug' => $korsaData['slug'],
                'material' => $korsaData['material'],
                'description' => $korsaData['description'],
                'price' => $korsaData['price'],
                'stock' => $korsaData['stock'],
                'is_featured' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $hasImage = DB::table('product_images')->where('product_id', $productId)->exists();
        if (! $hasImage) {
            foreach ($korsaData['images'] as $img) {
                DB::table('product_images')->insert([
                    'product_id' => $productId,
                    'image_url' => $img['url'],
                    'alt_text' => $img['alt'],
                    'sort_order' => $img['sort'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        $sizeIds = DB::table('sizes')
            ->whereIn('code', array_column(ProductCatalogData::sizes(), 'code'))
            ->pluck('id');

        foreach ($sizeIds as $sizeId) {
            $existsPivot = DB::table('product_sizes')
                ->where('product_id', $productId)
                ->where('size_id', $sizeId)
                ->exists();

            if (! $existsPivot) {
                DB::table('product_sizes')->insert([
                    'product_id' => $productId,
                    'size_id' => $sizeId,
                    'stock' => 10,
                ]);
            }
        }

        DB::table('product_size_charts')->where('product_id', $productId)->delete();
        foreach ($korsaData['charts'] as $chart) {
            DB::table('product_size_charts')->insert([
                'product_id' => $productId,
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

        foreach ($korsaData['variants'] as $variant) {
            $existsVariant = DB::table('product_variants')
                ->where('product_id', $productId)
                ->where('variant_type', $variant['variant_type'])
                ->where('variant_name', $variant['variant_name'])
                ->exists();

            if (! $existsVariant) {
                DB::table('product_variants')->insert([
                    'product_id' => $productId,
                    'variant_type' => $variant['variant_type'],
                    'variant_name' => $variant['variant_name'],
                    'stock' => $variant['stock'],
                    'extra_price' => 0,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        DB::table('order_sequences')->updateOrInsert(
            ['category_key' => 'korsa'],
            ['last_number' => 0]
        );
    }

    public function down(): void
    {
        $product = DB::table('products')->where('slug', 'baju-korsa')->first();
        if ($product && ! DB::table('order_items')->where('product_id', $product->id)->exists()) {
            DB::table('products')->where('id', $product->id)->delete();
        }

        $category = DB::table('categories')->whereRaw('LOWER(slug) = ?', ['korsa'])->first();
        if ($category && ! DB::table('products')->where('category_id', $category->id)->exists()) {
            DB::table('categories')->where('id', $category->id)->delete();
        }
    }
};

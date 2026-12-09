<?php

use App\Support\ProductCatalogData;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $disk = Storage::disk('public');

        $files = [
            'assets/images/baju-korsa-studio.jpg' => 'products/baju-korsa-studio.jpg',
            'assets/images/baju-korsa-back.jpg' => 'products/baju-korsa-back.jpg',
        ];

        foreach ($files as $publicRel => $storageRel) {
            $source = public_path($publicRel);
            if (is_file($source)) {
                $disk->put($storageRel, file_get_contents($source));
            }
        }

        $product = DB::table('products')->where('slug', 'baju-korsa')->first();
        if (! $product) {
            return;
        }

        $spec = collect(ProductCatalogData::products())->firstWhere('slug', 'baju-korsa');
        if ($spec && ! empty($spec['description'])) {
            DB::table('products')
                ->where('id', $product->id)
                ->update([
                    'description' => $spec['description'],
                    'updated_at' => now(),
                ]);
        }

        $frontImage = DB::table('product_images')
            ->where('product_id', $product->id)
            ->orderBy('sort_order')
            ->first();

        if ($frontImage) {
            DB::table('product_images')
                ->where('id', $frontImage->id)
                ->update([
                    'image_url' => 'products/baju-korsa-studio.jpg',
                    'alt_text' => 'Baju Korsa tampak depan',
                    'sort_order' => 1,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('product_images')->insert([
                'product_id' => $product->id,
                'image_url' => 'products/baju-korsa-studio.jpg',
                'alt_text' => 'Baju Korsa tampak depan',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $backImage = DB::table('product_images')
            ->where('product_id', $product->id)
            ->where('image_url', 'products/baju-korsa-back.jpg')
            ->first();

        if ($backImage) {
            DB::table('product_images')
                ->where('id', $backImage->id)
                ->update([
                    'alt_text' => 'Baju Korsa tampak belakang',
                    'sort_order' => 2,
                    'updated_at' => now(),
                ]);
        } else {
            DB::table('product_images')->insert([
                'product_id' => $product->id,
                'image_url' => 'products/baju-korsa-back.jpg',
                'alt_text' => 'Baju Korsa tampak belakang',
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve product media.
    }
};

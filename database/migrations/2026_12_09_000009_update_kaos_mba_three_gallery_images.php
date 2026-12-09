<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $disk = Storage::disk('public');

        $files = [
            'assets/images/kaos-mba-studio.jpg' => 'products/kaos-mba-studio.jpg',
            'assets/images/kaos-mba-white.jpg' => 'products/kaos-mba-white.jpg',
            'assets/images/kaos-mba-varsity.jpg' => 'products/kaos-mba-varsity.jpg',
        ];

        foreach ($files as $publicRel => $storageRel) {
            $source = public_path($publicRel);
            if (is_file($source)) {
                $disk->put($storageRel, file_get_contents($source));
            }
        }

        $product = DB::table('products')->where('slug', 'identity-heavy-tee')->first();
        if (! $product) {
            return;
        }

        $desired = [
            ['url' => 'products/kaos-mba-studio.jpg', 'alt' => 'Kaos MBA Navy Crest', 'sort' => 1],
            ['url' => 'products/kaos-mba-white.jpg', 'alt' => 'Kaos MBA Cream Minimalis', 'sort' => 2],
            ['url' => 'products/kaos-mba-varsity.jpg', 'alt' => 'Kaos MBA Navy Varsity', 'sort' => 3],
        ];

        foreach ($desired as $item) {
            $existing = DB::table('product_images')
                ->where('product_id', $product->id)
                ->where('image_url', $item['url'])
                ->first();

            if ($existing) {
                DB::table('product_images')
                    ->where('id', $existing->id)
                    ->update([
                        'alt_text' => $item['alt'],
                        'sort_order' => $item['sort'],
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('product_images')->insert([
                    'product_id' => $product->id,
                    'image_url' => $item['url'],
                    'alt_text' => $item['alt'],
                    'sort_order' => $item['sort'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve product media.
    }
};

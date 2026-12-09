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
            'assets/images/baju-korsa-overview.jpg' => 'products/baju-korsa-overview.jpg',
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

        $desired = [
            ['url' => 'products/baju-korsa-overview.jpg', 'alt' => 'Baju Korsa tampak depan dan belakang', 'sort' => 1],
            ['url' => 'products/baju-korsa-studio.jpg', 'alt' => 'Baju Korsa tampak depan', 'sort' => 2],
            ['url' => 'products/baju-korsa-back.jpg', 'alt' => 'Baju Korsa tampak belakang', 'sort' => 3],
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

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
            'assets/images/batik-couple.png' => 'products/batik-couple.png',
            'assets/images/batik-pria.png' => 'products/batik-pria.png',
            'assets/images/batik-wanita.png' => 'products/batik-wanita.png',
        ];

        foreach ($files as $publicRel => $storageRel) {
            $source = public_path($publicRel);
            if (is_file($source)) {
                $disk->put($storageRel, file_get_contents($source));
            }
        }

        $product = DB::table('products')->where('slug', 'batik-akademia')->first();
        if (! $product) {
            return;
        }

        $desired = [
            ['url' => 'products/batik-couple.png', 'alt' => 'Batik Angkatan couple pria dan wanita', 'sort' => 1],
            ['url' => 'products/batik-pria.png', 'alt' => 'Batik Angkatan pria', 'sort' => 2],
            ['url' => 'products/batik-wanita.png', 'alt' => 'Batik Angkatan wanita', 'sort' => 3],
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

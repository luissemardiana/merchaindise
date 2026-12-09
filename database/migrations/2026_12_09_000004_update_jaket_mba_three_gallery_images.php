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
            'assets/images/jaket-mba-overview.png' => 'products/jaket-mba-overview.png',
            'assets/images/hmp-ugm-work-jacket.png' => 'products/hmp-ugm-work-jacket.png',
            'assets/images/jaket-mba-back.png' => 'products/jaket-mba-back.png',
        ];

        foreach ($files as $publicRel => $storageRel) {
            $source = public_path($publicRel);
            if (is_file($source)) {
                $disk->put($storageRel, file_get_contents($source));
            }
        }

        $product = DB::table('products')->where('slug', 'varsity-triwear-26')->first();
        if (! $product) {
            return;
        }

        $desired = [
            ['url' => 'products/jaket-mba-overview.png', 'alt' => 'Jaket MBA tampak depan dan belakang', 'sort' => 1],
            ['url' => 'products/hmp-ugm-work-jacket.png', 'alt' => 'Jaket MBA tampak depan', 'sort' => 2],
            ['url' => 'products/jaket-mba-back.png', 'alt' => 'Jaket MBA tampak belakang', 'sort' => 3],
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

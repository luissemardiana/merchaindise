<?php

use App\Support\ProductCatalogData;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        $disk = Storage::disk('public');

        foreach (ProductCatalogData::products() as $product) {
            foreach ($product['images'] ?? [] as $image) {
                $storageRel = ltrim((string) ($image['url'] ?? ''), '/');
                if ($storageRel === '' || $disk->exists($storageRel)) {
                    continue;
                }

                $source = public_path('assets/images/' . basename($storageRel));
                if (is_file($source)) {
                    $disk->put($storageRel, file_get_contents($source));
                }
            }
        }
    }

    public function down(): void
    {
        // Intentionally left empty to preserve product media.
    }
};

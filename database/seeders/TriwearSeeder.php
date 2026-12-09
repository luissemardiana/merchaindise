<?php

namespace Database\Seeders;

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\Motif;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductSizeChart;
use App\Models\ProductVariant;
use App\Models\SiteSetting;
use App\Models\Size;
use App\Models\User;
use App\Support\ProductCatalogData;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TriwearSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@mbauniform.test'],
            [
                'name' => 'MBAUNIFORM Admin',
                'password' => Hash::make('mbauniform123'),
                'email_verified_at' => now(),
            ]
        );

        $categories = [
            [
                'slug' => 'jaket',
                'name' => 'Jaket',
                'description' => 'Outerwear kampus berstruktur dengan material twill, denim, dan canvas.',
                'image_url' => 'https://images.unsplash.com/photo-1591047139829-d91aecb6caea?auto=format&fit=crop&w=900&q=85',
            ],
            [
                'slug' => 'batik',
                'name' => 'Batik',
                'description' => 'Kemeja batik angkatan berbahan katun primisima lapis trikot.',
                'image_url' => 'https://images.unsplash.com/photo-1598032895397-b9472444bf93?auto=format&fit=crop&w=900&q=85',
            ],
            [
                'slug' => 'kaos',
                'name' => 'Kaos',
                'description' => 'Kaos heavyweight cotton combed untuk aktivitas harian.',
                'image_url' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=85',
            ],
            [
                'slug' => 'korsa',
                'name' => 'Korsa',
                'description' => 'Kemeja korsa dan PDH organisasi berbahan American Drill yang rapi dan tahan lama.',
                'image_url' => 'products/baju-korsa-studio.jpg',
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat['slug']] = Category::updateOrCreate(['slug' => $cat['slug']], $cat);
        }

        // Remove legacy axis-label rows if present so size dropdowns stay clean.
        Size::whereIn('code', ['P_LENGTH', 'L_WIDTH'])->delete();

        $sizes = [];
        foreach (ProductCatalogData::sizes() as $s) {
            $sizes[] = Size::updateOrCreate(['code' => $s['code']], $s);
        }

        foreach (ProductCatalogData::products() as $pData) {
            $product = Product::updateOrCreate(
                ['slug' => $pData['slug']],
                [
                    'category_id' => $categoryMap[$pData['category_slug']]->id,
                    'name' => $pData['name'],
                    'description' => $pData['description'],
                    'material' => $pData['material'],
                    'price' => $pData['price'],
                    'stock' => $pData['stock'],
                    'is_featured' => $pData['is_featured'],
                    'sort_order' => $pData['sort_order'] ?? 100,
                ]
            );

            if ($product->images()->count() === 0) {
                foreach ($pData['images'] as $img) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image_url' => $img['url'],
                        'alt_text' => $img['alt'],
                        'sort_order' => $img['sort'],
                    ]);
                }
            }

            $syncData = [];
            foreach ($sizes as $sz) {
                $syncData[$sz->id] = ['stock' => 10];
            }
            $product->sizes()->sync($syncData);

            $product->sizeCharts()->delete();
            foreach ($pData['charts'] as $chart) {
                ProductSizeChart::create([
                    'product_id' => $product->id,
                    ...$chart,
                ]);
            }

            foreach ($pData['variants'] as $variant) {
                ProductVariant::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'variant_type' => $variant['variant_type'],
                        'variant_name' => $variant['variant_name'],
                    ],
                    ['stock' => $variant['stock']]
                );
            }

            if ($product->motifs()->count() === 0) {
                foreach ($pData['motifs'] as $motif) {
                    Motif::create([
                        'product_id' => $product->id,
                        ...$motif,
                    ]);
                }
            }
        }

        foreach (['jaket', 'batik', 'kaos', 'korsa', 'custom'] as $key) {
            DB::table('order_sequences')->updateOrInsert(
                ['category_key' => $key],
                ['last_number' => 0]
            );
        }

        BankAccount::firstOrCreate(
            ['account_number' => '1234567890'],
            [
                'bank_name' => 'BCA',
                'account_name' => 'MBAUNIFORM INDONESIA',
                'is_active' => true,
            ]
        );

        SiteSetting::updateOrCreate(['setting_key' => 'whatsapp_number'], ['setting_value' => '6285600604388']);
        SiteSetting::updateOrCreate(['setting_key' => 'instagram_url'], ['setting_value' => 'https://instagram.com/']);
    }
}

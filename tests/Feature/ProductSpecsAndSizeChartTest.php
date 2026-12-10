<?php

namespace Tests\Feature;

use App\Models\ProductImage;
use Database\Seeders\TriwearSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductSpecsAndSizeChartTest extends TestCase
{
    use RefreshDatabase;

    public function test_storefront_pages_render_real_materials_descriptions_and_size_charts(): void
    {
        $this->seed(TriwearSeeder::class);

        $this->get('/')
            ->assertStatus(200)
            ->assertSeeInOrder([
                'id="btn-tab-varsity-triwear-26"',
                'id="btn-tab-baju-korsa"',
                'id="btn-tab-batik-akademia"',
                'id="btn-tab-identity-heavy-tee"',
            ], false)
            ->assertSee('Superdenim Cotton Twill 12 oz')
            ->assertSee('100% Katun Primisima 40s')
            ->assertSee('100% Cotton Combed 20s Heavyweight')
            ->assertSee('Kemeja Korsa')
            ->assertSee('American Drill Grade A')
            ->assertSee('id="btn-tab-baju-korsa"', false)
            ->assertSee('data-swipe-carousel', false)
            ->assertSee('jaket-mba-overview.png', false)
            ->assertSee('jaket-mba-back.png', false)
            ->assertSee('baju-korsa-overview.jpg', false)
            ->assertSee('Official Merchandise MBA FEB UGM')
            ->assertSee('hero-studio-mobile.jpg', false)
            ->assertSee('hero-studio-rack.jpg', false)
            ->assertDontSee('1-5 November 2026')
            ->assertDontSee('/custom-order', false)
            ->assertDontSee('Spesifikasi & Detail Konstruksi:')
            ->assertDontSee('id="btn-tab-custom"', false);

        $this->get('/shop')
            ->assertStatus(200)
            ->assertSeeInOrder(['Jaket MBA', 'Kemeja Korsa', 'Batik Angkatan', 'Kaos MBA', 'Work Jacket Arunika'])
            ->assertSee('Work Jacket Arunika')
            ->assertSee('100% Cotton Duck Canvas 12 oz')
            ->assertSee('Kemeja Korsa')
            ->assertSee('data-swipe-carousel', false);

        $this->get('/custom-order')
            ->assertStatus(404);

        $this->get('/product/varsity-triwear-26')
            ->assertStatus(200)
            ->assertSee('Jaket MBA')
            ->assertSee('Jaket MBA tampak depan dan belakang')
            ->assertSee('Jaket MBA tampak depan')
            ->assertSee('Jaket MBA tampak belakang')
            ->assertSee('Superdenim Cotton Twill 12 oz (Blue Navy)')
            ->assertSee('Regular Fit')
            ->assertSee('Boxy Fit')
            ->assertSee('Lebar Dada')
            ->assertSee('Bahu')
            ->assertSee('Lengan')
            ->assertSee('mobile-img-preview-btn')
            ->assertSee('mobile-img-lightbox')
            ->assertDontSee('P - Panjang')
            ->assertDontSee('L - Lebar');

        $this->get('/product/batik-akademia')
            ->assertStatus(200)
            ->assertSee('Batik Angkatan')
            ->assertSeeInOrder([
                'Batik Angkatan couple pria dan wanita',
                'Batik Angkatan pria',
                'Batik Angkatan wanita',
            ])
            ->assertSee('100% Katun Primisima 40s (Handprint Cabut Warna)')
            ->assertSee('Regular Formal')
            ->assertSee('Motif Arsitektur');

        $this->get('/product/identity-heavy-tee')
            ->assertStatus(200)
            ->assertSee('Kaos MBA')
            ->assertSeeInOrder([
                'Kaos MBA Navy Crest',
                'Kaos MBA Cream Minimalis',
                'Kaos MBA Navy Varsity',
            ])
            ->assertSee('100% Cotton Combed 20s Heavyweight (225 gsm')
            ->assertSee('Jet Black')
            ->assertSee('Relaxed Fit');

        $this->get('/product/work-jacket-arunika')
            ->assertStatus(200)
            ->assertSee('Work Jacket Arunika')
            ->assertSee('100% Cotton Duck Canvas 12 oz (Olive Khaki')
            ->assertSee('XXXL')
            ->assertSee('Relaxed Work Cut');

        $this->get('/product/baju-korsa')
            ->assertStatus(200)
            ->assertSee('Kemeja Korsa')
            ->assertSee('Kemeja Korsa tampak depan dan belakang')
            ->assertSee('Kemeja Korsa tampak depan')
            ->assertSee('Kemeja Korsa tampak belakang')
            ->assertSee('American Drill Grade A (Blue Navy)')
            ->assertSee('Lengan Panjang')
            ->assertSee('Lengan Pendek');
    }

    public function test_product_image_falls_back_to_public_asset_when_storage_file_is_missing(): void
    {
        $missing = new ProductImage(['image_url' => 'products/missing-dir/baju-korsa-studio.jpg']);
        $resolved = $missing->resolved_url;

        $this->assertNotNull($resolved);
        $this->assertStringContainsString('/assets/images/baju-korsa-studio.jpg?v=', $resolved);
    }
}

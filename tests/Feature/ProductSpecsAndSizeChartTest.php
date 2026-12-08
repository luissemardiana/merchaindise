<?php

namespace Tests\Feature;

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
            ->assertSee('Superdenim Cotton Twill 12 oz')
            ->assertSee('100% Katun Primisima 40s')
            ->assertSee('100% Cotton Combed 20s Heavyweight')
            ->assertSee('Baju Korsa')
            ->assertSee('American Drill Grade A')
            ->assertSee('id="btn-tab-baju-korsa"', false)
            ->assertDontSee('id="btn-tab-custom"', false);

        $this->get('/shop')
            ->assertStatus(200)
            ->assertSee('Work Jacket Arunika')
            ->assertSee('100% Cotton Duck Canvas 12 oz')
            ->assertSee('Baju Korsa');

        $this->get('/custom-order')
            ->assertStatus(200)
            ->assertSee('Custom Baju Korsa');

        $this->get('/product/varsity-triwear-26')
            ->assertStatus(200)
            ->assertSee('Jaket MBA')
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
            ->assertSee('100% Katun Primisima 40s (Handprint Cabut Warna)')
            ->assertSee('Regular Formal')
            ->assertSee('Motif Arsitektur');

        $this->get('/product/identity-heavy-tee')
            ->assertStatus(200)
            ->assertSee('Kaos MBA')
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
            ->assertSee('Baju Korsa')
            ->assertSee('American Drill Grade A (Blue Navy)')
            ->assertSee('Lengan Panjang')
            ->assertSee('Lengan Pendek');
    }
}

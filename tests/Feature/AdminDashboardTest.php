<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Category;
use App\Models\CheckoutTransaction;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\User;
use Database\Seeders\TriwearSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login_and_admin_can_sign_in(): void
    {
        $this->seed(TriwearSeeder::class);

        $this->get('/koleksi')
            ->assertRedirect('/shop');

        foreach (['/admin/orders', '/admin/payments', '/admin/products', '/admin/settings', '/admin'] as $protectedPath) {
            $this->get($protectedPath)
                ->assertRedirect('/admin/login');
        }

        $this->get('/admin/login')
            ->assertStatus(200)
            ->assertSee('Masuk ke Panel Admin');

        $this->post('/admin/login', [
            'email' => 'admin@mbauniform.test',
            'password' => 'mbauniform123',
        ])->assertRedirect('/admin');

        $this->get('/admin')
            ->assertStatus(200)
            ->assertSee('Ringkasan Toko')
            ->assertSee('Menunggu Verifikasi');
    }

    public function test_authenticated_admin_can_access_all_sections_and_verify_payment(): void
    {
        $this->seed(TriwearSeeder::class);
        $admin = User::where('email', 'admin@mbauniform.test')->firstOrFail();
        $product = Product::firstOrFail();
        $bank = BankAccount::firstOrFail();

        $customer = Customer::create([
            'full_name' => 'Budi Santoso',
            'whatsapp' => '081234567890',
            'address' => 'Jl. Kaliurang KM 6, Sleman',
        ]);

        $trx = CheckoutTransaction::create([
            'transaction_code' => 'TRX-TEST0001',
            'customer_id' => $customer->id,
            'total' => 250000,
        ]);

        $order = Order::create([
            'checkout_transaction_id' => $trx->id,
            'order_number' => 'TW-261208-ABCDE',
            'category_key' => 'jaket',
            'customer_id' => $customer->id,
            'total' => 250000,
            'payment_status' => 'waiting_verification',
            'production_status' => 'created',
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'category_name' => 'Jaket',
            'unit_price' => 250000,
            'quantity' => 1,
            'selected_size_code' => 'L',
            'selected_size_name' => 'L',
            'selected_variant' => 'Regular Fit',
        ]);

        $payment = Payment::create([
            'order_id' => $order->id,
            'bank_account_id' => $bank->id,
            'amount' => 250000,
            'proof_path' => 'payment-proofs/sample.png',
            'status' => 'waiting_verification',
        ]);

        $this->actingAs($admin);

        $this->get('/admin')->assertStatus(200)->assertSee('TW-261208-ABCDE');
        $this->get('/admin/orders')->assertStatus(200)->assertSee('Budi Santoso');
        $this->get('/admin/orders/' . $order->id)->assertStatus(200)->assertSee('Regular Fit');
        $this->get('/admin/payments')->assertStatus(200)->assertSee('TW-261208-ABCDE');
        $this->get('/admin/products')->assertStatus(200)->assertSee($product->name);
        $this->get('/admin/products/create')->assertStatus(200)->assertSee('Tambah Produk Baru');
        $this->get('/admin/products/' . $product->id . '/edit')->assertStatus(200)->assertSee('Panduan Ukuran');
        $this->get('/admin/categories')->assertStatus(200)->assertSee('Jaket');
        $this->get('/admin/categories?edit=' . Category::firstOrFail()->id)->assertStatus(200)->assertSee('Edit Kategori:');
        $this->get('/admin/custom-orders')->assertStatus(200)->assertSee('Permintaan Custom Order');
        $this->get('/admin/bank-accounts')->assertStatus(200)->assertSee($bank->account_number);
        $this->get('/admin/bank-accounts?edit=' . $bank->id)->assertStatus(200)->assertSee('Edit Rekening:');
        $this->get('/admin/settings')->assertStatus(200)->assertSee('whatsapp_number');

        $this->post('/admin/payments/' . $payment->id . '/approve')
            ->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'status' => 'approved',
        ]);
        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'payment_status' => 'approved',
            'production_status' => 'processing',
        ]);

        $category = Category::firstOrFail();
        $this->post('/admin/products', [
            'category_id' => $category->id,
            'name' => 'Hoodie Kampus Tes',
            'slug' => 'hoodie-kampus-tes',
            'material' => 'Cotton Fleece 330 gsm',
            'price' => 295000,
            'stock' => 20,
            'description' => 'Hoodie hangat untuk kegiatan kampus.',
            'variants' => [
                ['variant_type' => 'color', 'variant_name' => 'Charcoal', 'stock' => 20, 'extra_price' => 0],
            ],
            'size_charts' => [
                ['cutting' => 'Regular Fit', 'label' => 'L', 'length_cm' => 70, 'width_cm' => 58, 'shoulder_cm' => 50, 'sleeve_cm' => 62, 'notes' => 'TB 170-178 cm'],
            ],
        ])->assertRedirect();

        $this->assertDatabaseHas('products', [
            'slug' => 'hoodie-kampus-tes',
            'material' => 'Cotton Fleece 330 gsm',
        ]);

        $createdProduct = Product::where('slug', 'hoodie-kampus-tes')->firstOrFail();
        $this->delete('/admin/products/' . $createdProduct->id)
            ->assertRedirect('/admin/products');
        $this->assertDatabaseMissing('products', ['id' => $createdProduct->id]);

        $pendingPayment = Payment::create([
            'order_id' => $order->id,
            'bank_account_id' => $bank->id,
            'amount' => 250000,
            'proof_path' => 'payment-proofs/sample2.png',
            'status' => 'waiting_verification',
        ]);
        $this->put('/admin/orders/' . $order->id, [
            'payment_status' => 'rejected',
            'production_status' => 'created',
        ])->assertRedirect();
        $this->assertDatabaseHas('payments', [
            'id' => $pendingPayment->id,
            'status' => 'rejected',
        ]);

        $this->put('/admin/settings', [
            'settings' => [
                'whatsapp_number' => '6281111222333',
            ],
        ])->assertRedirect();

        $this->assertSame('6281111222333', SiteSetting::getValue('whatsapp_number'));
    }
}

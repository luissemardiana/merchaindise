<?php

namespace Tests\Feature;

use App\Models\BankAccount;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\TriwearSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CheckoutWhatsappFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_checkout_pickup_mm_ugm_saves_order_and_redirects_to_whatsapp_with_full_details(): void
    {
        $this->seed(TriwearSeeder::class);
        $product = Product::where('slug', 'baju-korsa')->firstOrFail();

        $this->post('/cart/add', [
            'product_id' => $product->id,
            'size_code' => 'L',
            'size_name' => 'L',
            'variant' => 'Lengan Panjang',
            'quantity' => 2,
        ])->assertRedirect('/cart');

        $this->get('/checkout')
            ->assertStatus(200)
            ->assertSee('tw-summary-thumb', false)
            ->assertSee('baju-korsa-overview.jpg', false)
            ->assertSee('Universitas Gadjah Mada')
            ->assertSee('FEB Universitas Gadjah Mada')
            ->assertSee('Diambil sendiri di MM UGM')
            ->assertSee('Dikirim ke alamat rumah / kantor')
            ->assertSee('Kirim Pesanan ke WhatsApp');

        $response = $this->post('/checkout', [
            'full_name' => 'Raka Pratama',
            'whatsapp' => '081234567899',
            'university' => Order::DEFAULT_UNIVERSITY,
            'faculty' => Order::DEFAULT_FACULTY,
            'study_program' => 'MBA 86',
            'shipping_option' => Order::SHIPPING_PICKUP_MM_UGM,
            'customer_note' => 'Tolong dicek jahitannya ya',
        ]);

        $order = Order::with(['customer', 'items'])->firstOrFail();

        $this->assertSame('Raka Pratama', $order->customer->full_name);
        $this->assertSame('Universitas Gadjah Mada', $order->customer->university);
        $this->assertSame('FEB Universitas Gadjah Mada', $order->customer->faculty);
        $this->assertSame('MBA 86', $order->customer->study_program);
        $this->assertSame('Diambil sendiri di MM UGM', $order->customer->address);
        $this->assertSame(Order::SHIPPING_PICKUP_MM_UGM, $order->shipping_option);
        $this->assertEquals(350000.0, (float) $order->total);

        $location = (string) $response->headers->get('Location');
        $this->assertStringStartsWith('https://wa.me/6285600604388?text=', $location);

        $decoded = rawurldecode(substr($location, strpos($location, '?text=') + 6));
        $this->assertStringContainsString($order->order_number, $decoded);
        $this->assertStringContainsString('Raka Pratama', $decoded);
        $this->assertStringContainsString('Universitas Gadjah Mada', $decoded);
        $this->assertStringContainsString('FEB Universitas Gadjah Mada', $decoded);
        $this->assertStringContainsString('MBA 86', $decoded);
        $this->assertStringContainsString('Diambil sendiri di MM UGM', $decoded);
        $this->assertStringContainsString('Kemeja Korsa', $decoded);
        $this->assertStringContainsString('Lengan Panjang', $decoded);
        $this->assertStringContainsString('Rp 350.000', $decoded);
        $this->assertEmpty(session('cart', []));

        // Cart last-order card points to WhatsApp instead of the removed payment-proof page.
        $this->get('/cart')
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('Lanjutkan ke WhatsApp')
            ->assertDontSee('/payment-proof/');

        // Storefront payment-proof page is removed.
        $this->get('/payment-proof/' . $order->order_number)
            ->assertStatus(404);
    }

    public function test_checkout_delivery_requires_address_and_admin_can_recap_shipping_and_admin_fee(): void
    {
        $this->seed(TriwearSeeder::class);
        $product = Product::where('slug', 'varsity-triwear-26')->firstOrFail();

        $this->post('/cart/add', [
            'product_id' => $product->id,
            'size_code' => 'M',
            'size_name' => 'M',
            'variant' => 'Regular Fit',
            'quantity' => 1,
        ]);

        // Missing address for delivery must fail validation.
        $this->post('/checkout', [
            'full_name' => 'Nadia Putri',
            'whatsapp' => '085611223344',
            'university' => '__other__',
            'university_other' => 'Universitas Indonesia',
            'faculty' => '__other__',
            'faculty_other' => 'FEB UI',
            'study_program' => 'MM 2026',
            'shipping_option' => Order::SHIPPING_DELIVERY,
        ])->assertSessionHasErrors('address');

        $response = $this->post('/checkout', [
            'full_name' => 'Nadia Putri',
            'whatsapp' => '085611223344',
            'university' => '__other__',
            'university_other' => 'Universitas Indonesia',
            'faculty' => '__other__',
            'faculty_other' => 'FEB UI',
            'study_program' => 'MM 2026',
            'shipping_option' => Order::SHIPPING_DELIVERY,
            'address' => 'Jl. Sudirman No. 12, Jakarta Pusat',
        ]);

        $order = Order::with(['customer', 'items'])->firstOrFail();
        $this->assertSame('Universitas Indonesia', $order->customer->university);
        $this->assertSame('FEB UI', $order->customer->faculty);
        $this->assertSame(Order::SHIPPING_DELIVERY, $order->shipping_option);

        $location = (string) $response->headers->get('Location');
        $decoded = rawurldecode(substr($location, strpos($location, '?text=') + 6));
        $this->assertStringContainsString('Jl. Sudirman No. 12, Jakarta Pusat', $decoded);
        $this->assertStringContainsString('- Ongkos Kirim: _Menunggu konfirmasi admin_', $decoded);
        $this->assertStringContainsString('- *Total Sementara: Rp 250.000*', $decoded);

        // Admin recaps shipping cost and admin fee.
        $admin = User::where('email', 'admin@mbauniform.test')->firstOrFail();
        $this->actingAs($admin);

        $this->put('/admin/orders/' . $order->id, [
            'payment_status' => 'approved',
            'production_status' => 'processing',
            'shipping_option' => Order::SHIPPING_DELIVERY,
            'shipping_cost' => 25000,
            'admin_fee' => 5000,
            'shipping_address' => 'Jl. Sudirman No. 12, Jakarta Pusat',
            'customer_note' => 'Kirim via JNE REG',
        ])->assertRedirect();

        $order->refresh();
        $this->assertEquals(25000.0, (float) $order->shipping_cost);
        $this->assertEquals(5000.0, (float) $order->admin_fee);
        $this->assertEquals(280000.0, (float) $order->total);

        $this->get('/admin/orders')
            ->assertStatus(200)
            ->assertSee('adm-order-item-thumb', false)
            ->assertSee('jaket-mba-overview.png', false);

        $this->get('/admin/orders/' . $order->id)
            ->assertStatus(200)
            ->assertSee('adm-thumb--square', false)
            ->assertSee('jaket-mba-overview.png', false)
            ->assertSee('Universitas Indonesia')
            ->assertSee('FEB UI')
            ->assertSee('MM 2026')
            ->assertSee('280.000')
            ->assertSee('Upload Bukti Pembayaran')
            ->assertDontSee('Buka Halaman Pembeli');
    }

    public function test_admin_can_upload_and_delete_payment_proof(): void
    {
        Storage::fake('public');
        $this->seed(TriwearSeeder::class);

        $admin = User::where('email', 'admin@mbauniform.test')->firstOrFail();
        $bank = BankAccount::firstOrFail();
        $product = Product::where('slug', 'baju-korsa')->firstOrFail();

        $this->actingAs($admin);

        $this->post('/admin/orders', [
            'full_name' => 'Siti Rahma',
            'whatsapp' => '081299998888',
            'university' => Order::DEFAULT_UNIVERSITY,
            'faculty' => Order::DEFAULT_FACULTY,
            'study_program' => 'MBA 86',
            'shipping_option' => Order::SHIPPING_PICKUP_MM_UGM,
            'shipping_cost' => 0,
            'admin_fee' => 0,
            'payment_status' => 'waiting_payment',
            'production_status' => 'created',
            'items' => [[
                'product_id' => $product->id,
                'size_code' => 'M',
                'variant' => 'Lengan Panjang',
                'motif' => '',
                'quantity' => 1,
                'unit_price' => 215000,
            ]],
        ])->assertRedirect();

        $order = Order::firstOrFail();

        $this->post('/admin/payments', [
            'order_id' => $order->id,
            'bank_account_id' => $bank->id,
            'amount' => 215000,
            'status' => 'approved',
            'proof' => UploadedFile::fake()->image('bukti-transfer.png'),
        ])->assertRedirect();

        $payment = Payment::firstOrFail();
        Storage::disk('public')->assertExists($payment->proof_path);

        $order->refresh();
        $this->assertSame('approved', $order->payment_status);
        $this->assertSame('processing', $order->production_status);

        $this->get('/admin/payments?bank_account_id=' . $bank->id . '&month=' . now()->format('Y-m'))
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('Total Uang Masuk')
            ->assertSee('Rp 215.000')
            ->assertSee('Simpan Bukti Pembayaran');

        $this->post('/admin/custom-orders', [
            'category_key' => 'korsa',
            'customer_name' => 'HMP UGM',
            'whatsapp' => '081344556677',
            'quantity' => 60,
            'status' => 'consultation',
            'details' => 'Baju korsa pengurus baru',
        ])->assertRedirect();

        $this->get('/admin/custom-orders?q=HMP')
            ->assertStatus(200)
            ->assertSee('HMP UGM')
            ->assertSee('Kemeja Korsa')
            ->assertSee('https://wa.me/6281344556677', false);

        $this->delete('/admin/payments/' . $payment->id)
            ->assertRedirect();

        $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
        Storage::disk('public')->assertMissing($payment->proof_path);
    }

    public function test_admin_can_create_manual_order_with_fees(): void
    {
        $this->seed(TriwearSeeder::class);
        $admin = User::where('email', 'admin@mbauniform.test')->firstOrFail();
        $korsa = Product::where('slug', 'baju-korsa')->firstOrFail();
        $jaket = Product::where('slug', 'varsity-triwear-26')->firstOrFail();

        $this->actingAs($admin);

        $this->get('/admin/orders/create')
            ->assertStatus(200)
            ->assertSee('Tambah Pesanan Manual');

        $response = $this->post('/admin/orders', [
            'full_name' => 'Dimas Wijaya',
            'whatsapp' => '081900001111',
            'university' => Order::DEFAULT_UNIVERSITY,
            'faculty' => Order::DEFAULT_FACULTY,
            'study_program' => 'MBA 86',
            'shipping_option' => Order::SHIPPING_DELIVERY,
            'address' => 'Jl. Kaliurang KM 7, Sleman',
            'shipping_cost' => 18000,
            'admin_fee' => 2000,
            'payment_status' => 'approved',
            'production_status' => 'processing',
            'customer_note' => 'Order masuk langsung via WA admin',
            'items' => [
                [
                    'product_id' => $korsa->id,
                    'size_code' => 'L',
                    'variant' => 'Lengan Panjang',
                    'motif' => '',
                    'quantity' => 1,
                    'unit_price' => 215000,
                ],
                [
                    'product_id' => $jaket->id,
                    'size_code' => 'XL',
                    'variant' => 'Boxy Fit',
                    'motif' => '',
                    'quantity' => 1,
                    'unit_price' => 250000,
                ],
            ],
        ]);

        $order = Order::with(['customer', 'items'])->firstOrFail();
        $response->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame('Dimas Wijaya', $order->customer->full_name);
        $this->assertSame('MBA 86', $order->customer->study_program);
        $this->assertCount(2, $order->items);
        $this->assertEquals(485000.0, (float) $order->total);
        $this->assertEquals(18000.0, (float) $order->shipping_cost);
        $this->assertEquals(2000.0, (float) $order->admin_fee);
        $this->assertSame('approved', $order->payment_status);
    }

    public function test_admin_can_manage_multiple_banks_and_qris_and_send_all_active_methods_in_invoice(): void
    {
        Storage::fake('public');
        $this->seed(TriwearSeeder::class);

        $admin = User::where('email', 'admin@mbauniform.test')->firstOrFail();
        $product = Product::where('slug', 'baju-korsa')->firstOrFail();

        $this->actingAs($admin);

        // Add a second active bank account.
        $this->post('/admin/bank-accounts', [
            'payment_type' => BankAccount::TYPE_BANK,
            'bank_name' => 'Mandiri',
            'account_name' => 'MBAUNIFORM',
            'account_number' => '9876543210',
            'is_active' => '1',
        ])->assertRedirect(route('admin.bank-accounts.index'));

        // Add an inactive bank account (must NOT appear in invoice).
        $this->post('/admin/bank-accounts', [
            'payment_type' => BankAccount::TYPE_BANK,
            'bank_name' => 'BNI Lama',
            'account_name' => 'MBAUNIFORM',
            'account_number' => '111222333',
            'is_active' => '0',
        ])->assertRedirect(route('admin.bank-accounts.index'));

        // Add an active QRIS with image and optional NMID.
        $this->post('/admin/bank-accounts', [
            'payment_type' => BankAccount::TYPE_QRIS,
            'bank_name' => 'QRIS MBAUNIFORM',
            'account_name' => 'MBAUNIFORM OFFICIAL',
            'account_number' => 'ID1020034567890',
            'qris_image' => UploadedFile::fake()->image('qris-toko.png', 400, 400),
            'is_active' => '1',
        ])->assertRedirect(route('admin.bank-accounts.index'));

        $qris = BankAccount::where('payment_type', BankAccount::TYPE_QRIS)->firstOrFail();
        $this->assertTrue($qris->isQris());
        $this->assertNotNull($qris->qris_image_path);
        Storage::disk('public')->assertExists($qris->qris_image_path);

        // Editing QRIS without uploading a new image preserves the existing file.
        $originalPath = $qris->qris_image_path;
        $this->put('/admin/bank-accounts/' . $qris->id, [
            'payment_type' => BankAccount::TYPE_QRIS,
            'bank_name' => 'QRIS MBAUNIFORM',
            'account_name' => 'MBAUNIFORM STUDIO',
            'account_number' => 'ID1020034567890',
            'is_active' => '1',
        ])->assertRedirect(route('admin.bank-accounts.index'));

        $qris->refresh();
        $this->assertSame($originalPath, $qris->qris_image_path);
        $this->assertSame('MBAUNIFORM STUDIO', $qris->account_name);

        // Create an order and verify the WhatsApp invoice includes ALL active banks + QRIS.
        $this->post('/admin/orders', [
            'full_name' => 'Alya Kusuma',
            'whatsapp' => '081277776666',
            'university' => Order::DEFAULT_UNIVERSITY,
            'faculty' => Order::DEFAULT_FACULTY,
            'study_program' => 'MBA 86',
            'shipping_option' => Order::SHIPPING_PICKUP_MM_UGM,
            'shipping_cost' => 0,
            'admin_fee' => 0,
            'payment_status' => 'waiting_payment',
            'production_status' => 'created',
            'items' => [[
                'product_id' => $product->id,
                'size_code' => 'M',
                'variant' => 'Lengan Panjang',
                'motif' => '',
                'quantity' => 1,
                'unit_price' => 215000,
            ]],
        ])->assertRedirect();

        $order = Order::with(['customer', 'items'])->firstOrFail();
        $activeMethods = BankAccount::where('is_active', true)->orderedForDisplay()->get();
        $invoiceMsg = $order->buildInvoiceWhatsappMessage($activeMethods);

        $this->assertStringContainsString('*METODE PEMBAYARAN*', $invoiceMsg);
        $this->assertStringContainsString('BCA', $invoiceMsg);
        $this->assertStringContainsString('Mandiri', $invoiceMsg);
        $this->assertStringContainsString('9876543210', $invoiceMsg);
        $this->assertStringContainsString('QRIS MBAUNIFORM', $invoiceMsg);
        $this->assertStringContainsString('MBAUNIFORM STUDIO', $invoiceMsg);
        $this->assertStringContainsString('ID1020034567890', $invoiceMsg);
        $this->assertStringContainsString('_(Gambar QRIS dikirim langsung di chat ini)_', $invoiceMsg);
        $this->assertStringNotContainsString(route('qris.show', $qris), $invoiceMsg);
        $this->assertStringNotContainsString('BNI Lama', $invoiceMsg);

        // Order detail page renders the invoice link, clipboard copy, mobile share, and download actions.
        $this->get('/admin/orders/' . $order->id)
            ->assertStatus(200)
            ->assertSee('Kirim Tagihan WA')
            ->assertSee('QRIS MBAUNIFORM')
            ->assertSee('Salin Gambar QRIS')
            ->assertSee('Bagikan Tagihan + QRIS')
            ->assertSee('Unduh QRIS')
            ->assertSee($qris->qris_image_url, false);

        // Payment proof can be recorded against the QRIS payment method.
        $this->post('/admin/payments', [
            'order_id' => $order->id,
            'bank_account_id' => $qris->id,
            'amount' => 215000,
            'status' => 'approved',
            'proof' => UploadedFile::fake()->image('bukti-qris.png'),
        ])->assertRedirect();

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'bank_account_id' => $qris->id,
            'status' => 'approved',
        ]);

        // Public QRIS page is accessible by guests for active QRIS, and 404 for regular bank accounts.
        $regularBank = BankAccount::where('payment_type', BankAccount::TYPE_BANK)->firstOrFail();
        auth()->logout();

        $this->get('/qris/' . $qris->id)
            ->assertStatus(200)
            ->assertSee('QRIS MBAUNIFORM')
            ->assertSee('MBAUNIFORM STUDIO')
            ->assertSee('ID1020034567890')
            ->assertSee('Simpan / Unduh Gambar QRIS');

        $this->get('/qris/' . $regularBank->id)
            ->assertStatus(404);

        // Deactivating QRIS hides it from guests; deleting it removes its image file.
        $this->actingAs($admin);
        $this->put('/admin/bank-accounts/' . $qris->id, [
            'payment_type' => BankAccount::TYPE_QRIS,
            'bank_name' => 'QRIS MBAUNIFORM',
            'account_name' => 'MBAUNIFORM STUDIO',
            'account_number' => 'ID1020034567890',
            'is_active' => '0',
        ])->assertRedirect(route('admin.bank-accounts.index'));

        auth()->logout();
        $this->get('/qris/' . $qris->id)->assertStatus(404);

        $this->actingAs($admin);
        $this->delete('/admin/bank-accounts/' . $qris->id)
            ->assertRedirect(route('admin.bank-accounts.index'));

        $this->assertDatabaseMissing('bank_accounts', ['id' => $qris->id]);
        Storage::disk('public')->assertMissing($originalPath);
    }
}

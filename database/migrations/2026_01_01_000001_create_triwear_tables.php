<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 150);
            $table->string('email', 190);
            $table->string('whatsapp', 30);
            $table->text('address');
            $table->timestamps();
        });

        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('name', 80);
            $table->text('description')->nullable();
            $table->string('image_url', 500)->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories');
            $table->string('name', 180);
            $table->string('slug', 190)->unique();
            $table->text('description')->nullable();
            $table->string('material', 160)->nullable();
            $table->decimal('price', 14, 2);
            $table->integer('stock')->default(0);
            $table->boolean('is_featured')->default(false);
            $table->timestamps();
        });

        Schema::create('product_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('image_url', 500);
            $table->string('alt_text', 180)->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('variant_type', 30);
            $table->string('variant_name', 100);
            $table->integer('stock')->default(0);
            $table->decimal('extra_price', 14, 2)->default(0);
            $table->timestamps();
        });

        Schema::create('sizes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('display_name', 80);
            $table->integer('sort_order');
            $table->timestamps();
        });

        Schema::create('product_sizes', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('size_id')->constrained('sizes')->cascadeOnDelete();
            $table->integer('stock')->default(0);
            $table->primary(['product_id', 'size_id']);
        });

        Schema::create('product_size_charts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('label', 80);
            $table->decimal('length_cm', 7, 1)->nullable();
            $table->decimal('width_cm', 7, 1)->nullable();
            $table->string('notes', 180)->nullable();
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('motifs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('name', 100);
            $table->integer('stock')->default(0);
            $table->timestamps();
        });

        Schema::create('carts', function (Blueprint $table) {
            $table->id();
            $table->string('session_token', 128)->unique();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('cart_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cart_id')->constrained('carts')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('selected_size_code', 30);
            $table->string('selected_size_name', 80);
            $table->string('selected_variant', 100)->nullable();
            $table->string('selected_motif', 100)->nullable();
            $table->integer('quantity');
            $table->timestamps();
            $table->unique(
                ['cart_id', 'product_id', 'selected_size_code', 'selected_variant', 'selected_motif'],
                'unique_cart_choice'
            );
        });

        Schema::create('checkout_transactions', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_code', 32)->unique();
            $table->foreignId('customer_id')->constrained('customers');
            $table->decimal('total', 14, 2);
            $table->timestamps();
        });

        Schema::create('order_sequences', function (Blueprint $table) {
            $table->string('category_key', 20)->primary();
            $table->integer('last_number')->default(0);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('checkout_transaction_id')->constrained('checkout_transactions');
            $table->string('order_number', 24)->unique();
            $table->string('category_key', 20);
            $table->foreignId('customer_id')->constrained('customers');
            $table->decimal('total', 14, 2);
            $table->enum('payment_status', ['waiting_payment', 'waiting_verification', 'approved', 'rejected'])
                ->default('waiting_payment');
            $table->enum('production_status', ['created', 'processing', 'completed'])
                ->default('created');
            $table->text('customer_note')->nullable();
            $table->timestamp('admin_confirmed_at')->nullable();
            $table->timestamp('payment_expired_at')->nullable();
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products');
            $table->string('product_name', 180);
            $table->string('category_name', 80);
            $table->decimal('unit_price', 14, 2);
            $table->integer('quantity');
            $table->string('selected_size_code', 30);
            $table->string('selected_size_name', 80);
            $table->string('selected_variant', 100)->nullable();
            $table->string('selected_motif', 100)->nullable();
            $table->timestamps();
        });

        Schema::create('bank_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('bank_name', 80);
            $table->string('account_name', 120);
            $table->string('account_number', 60);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->cascadeOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->decimal('amount', 14, 2);
            $table->string('proof_path', 500);
            $table->enum('status', ['waiting_verification', 'approved', 'rejected'])->default('waiting_verification');
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
        });

        Schema::create('custom_orders', function (Blueprint $table) {
            $table->id();
            $table->string('category_key', 20);
            $table->string('customer_name', 150)->nullable();
            $table->string('whatsapp', 30)->nullable();
            $table->integer('quantity')->nullable();
            $table->text('details')->nullable();
            $table->string('status', 40)->default('consultation');
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->string('setting_key', 80)->primary();
            $table->text('setting_value');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('custom_orders');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('bank_accounts');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('order_sequences');
        Schema::dropIfExists('checkout_transactions');
        Schema::dropIfExists('cart_items');
        Schema::dropIfExists('carts');
        Schema::dropIfExists('motifs');
        Schema::dropIfExists('product_size_charts');
        Schema::dropIfExists('product_sizes');
        Schema::dropIfExists('sizes');
        Schema::dropIfExists('product_variants');
        Schema::dropIfExists('product_images');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('customers');
    }
};

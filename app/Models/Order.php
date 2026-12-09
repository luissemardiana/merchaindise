<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Order extends Model
{
    public const SHIPPING_PICKUP_MM_UGM = 'pickup_mm_ugm';

    public const SHIPPING_DELIVERY = 'delivery';

    public const DEFAULT_UNIVERSITY = 'Universitas Gadjah Mada';

    public const DEFAULT_FACULTY = 'FEB Universitas Gadjah Mada';

    protected $fillable = [
        'checkout_transaction_id',
        'order_number',
        'category_key',
        'shipping_option',
        'customer_id',
        'total',
        'shipping_cost',
        'admin_fee',
        'payment_status',
        'production_status',
        'customer_note',
        'admin_confirmed_at',
        'payment_expired_at',
    ];

    protected function casts(): array
    {
        return [
            'total' => 'decimal:2',
            'shipping_cost' => 'decimal:2',
            'admin_fee' => 'decimal:2',
            'admin_confirmed_at' => 'datetime',
            'payment_expired_at' => 'datetime',
        ];
    }

    public function shippingOptionLabel(): string
    {
        return match ($this->shipping_option) {
            self::SHIPPING_DELIVERY => 'Dikirim ke alamat rumah / kantor',
            default => 'Diambil sendiri di MM UGM',
        };
    }

    public function itemsSubtotal(): float
    {
        if ($this->relationLoaded('items') && $this->items->isNotEmpty()) {
            return (float) $this->items->sum(fn ($item) => (float) $item->unit_price * (int) $item->quantity);
        }

        return max(0.0, (float) $this->total - (float) $this->shipping_cost - (float) $this->admin_fee);
    }

    public function buildWhatsappMessage(): string
    {
        $customer = $this->customer;
        $isDelivery = $this->shipping_option === self::SHIPPING_DELIVERY;
        $subtotal = $this->itemsSubtotal();
        $shippingCost = (float) $this->shipping_cost;
        $adminFee = (float) $this->admin_fee;
        $grandTotal = (float) $this->total;
        $fmt = fn (float $amount): string => 'Rp ' . number_format($amount, 0, ',', '.');
        $inlineText = fn (?string $text): string => trim((string) preg_replace("/\s*\r?\n\s*/", ', ', (string) $text));

        $sep = '──────────────────────';

        $lines = [
            'Halo Admin *MBAUNIFORM*, saya ingin melakukan pemesanan:',
            '',
            "*NO. PESANAN: {$this->order_number}*",
            $sep,
            '',
            '*DATA PEMESAN*',
            '- Nama: ' . ($customer?->full_name ?: '-'),
            '- WhatsApp: ' . ($customer?->whatsapp ?: '-'),
        ];

        if ($customer?->university) {
            $lines[] = '- Universitas: ' . $customer->university;
        }
        if ($customer?->faculty) {
            $lines[] = '- Fakultas: ' . $customer->faculty;
        }
        if ($customer?->study_program) {
            $lines[] = '- Program Studi: ' . $customer->study_program;
        }

        $lines[] = '';
        $lines[] = '*PENGIRIMAN*';
        $lines[] = '- Opsi: ' . $this->shippingOptionLabel();
        if ($isDelivery && $customer?->address) {
            $lines[] = '- Alamat: ' . $inlineText($customer->address);
        }

        $lines[] = '';
        $lines[] = '*RINCIAN PESANAN*';
        foreach ($this->items as $idx => $item) {
            $lineSubtotal = (float) $item->unit_price * (int) $item->quantity;
            $specs = ['Ukuran: ' . $item->selected_size_name];
            if (! empty($item->selected_variant)) {
                $specs[] = 'Varian: ' . $item->selected_variant;
            }
            if (! empty($item->selected_motif)) {
                $specs[] = 'Motif: ' . $item->selected_motif;
            }

            if ($idx > 0) {
                $lines[] = '';
            }
            $lines[] = '*' . ($idx + 1) . '. ' . $item->product_name . '*';
            $lines[] = '- ' . implode(' · ', $specs);
            $lines[] = "- Jumlah: {$item->quantity} x " . $fmt((float) $item->unit_price) . ' = *' . $fmt($lineSubtotal) . '*';
        }

        $lines[] = '';
        $lines[] = '*RINGKASAN BIAYA*';
        $lines[] = '- Subtotal Produk: ' . $fmt($subtotal);
        if ($isDelivery) {
            $lines[] = $shippingCost > 0
                ? '- Ongkos Kirim: ' . $fmt($shippingCost)
                : '- Ongkos Kirim: _Menunggu konfirmasi admin_';
        } else {
            $lines[] = '- Ongkos Kirim: Rp 0 _(Diambil di MM UGM)_';
        }

        if ($adminFee > 0) {
            $lines[] = '- Biaya Admin: ' . $fmt($adminFee);
        }

        $totalLabel = ($isDelivery && $shippingCost <= 0) ? 'Total Sementara' : 'Total';
        $lines[] = "- *{$totalLabel}: " . $fmt($grandTotal) . '*';

        if (! empty($this->customer_note)) {
            $lines[] = '';
            $lines[] = '*CATATAN*';
            foreach (preg_split("/\r?\n/", trim((string) $this->customer_note)) ?: [] as $noteLine) {
                $noteLine = trim($noteLine);
                if ($noteLine !== '') {
                    $lines[] = '- ' . $noteLine;
                }
            }
        }

        $lines[] = $sep;
        $lines[] = '';
        $lines[] = 'Mohon konfirmasi total akhir dan info pembayarannya ya Admin. Terima kasih!';

        return implode("\n", $lines);
    }

    public function whatsappUrl(string $whatsappNumber): string
    {
        $digits = preg_replace('/[^0-9]/', '', $whatsappNumber) ?: $whatsappNumber;
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return 'https://wa.me/' . rawurlencode($digits) . '?text=' . rawurlencode($this->buildWhatsappMessage());
    }

    /**
     * @param  Collection<int, BankAccount>  $paymentMethods
     */
    public function buildInvoiceWhatsappMessage(Collection $paymentMethods, bool $includeQrisLink = false): string
    {
        $itemsSubtotal = $this->itemsSubtotal();
        $shippingCost = (float) $this->shipping_cost;
        $adminFee = (float) $this->admin_fee;
        $fmt = fn (float $amount): string => 'Rp ' . number_format($amount, 0, ',', '.');
        $sep = '──────────────────────';

        $lines = [
            'Halo *' . ($this->customer?->full_name ?: 'Kak') . '*, berikut rekap tagihan pesanan *MBAUNIFORM* kamu:',
            '',
            "*NO. PESANAN: {$this->order_number}*",
            $sep,
            '',
            '*DETAIL PESANAN*',
            '- Pengiriman: ' . $this->shippingOptionLabel(),
            '',
            '*RINCIAN BIAYA*',
            '- Subtotal Produk: ' . $fmt($itemsSubtotal),
            '- Ongkos Kirim: ' . $fmt($shippingCost),
        ];

        if ($adminFee > 0) {
            $lines[] = '- Biaya Admin: ' . $fmt($adminFee);
        }

        $lines[] = '- *Total Akhir: ' . $fmt((float) $this->total) . '*';

        $activeMethods = $paymentMethods->filter(fn (BankAccount $method) => (bool) $method->is_active)->values();
        $bankTransfers = $activeMethods->filter(fn (BankAccount $method) => ! $method->isQris())->values();
        $qrisMethods = $activeMethods->filter(fn (BankAccount $method) => $method->isQris())->values();

        if ($activeMethods->isNotEmpty()) {
            $lines[] = '';
            $lines[] = '*METODE PEMBAYARAN*';

            if ($bankTransfers->isNotEmpty()) {
                if ($qrisMethods->isNotEmpty()) {
                    $lines[] = '_Transfer Bank:_';
                }
                foreach ($bankTransfers as $bank) {
                    $lines[] = "- *{$bank->bank_name}*: *{$bank->account_number}* (a.n. {$bank->account_name})";
                }
            }

            if ($qrisMethods->isNotEmpty()) {
                if ($bankTransfers->isNotEmpty()) {
                    $lines[] = '';
                    $lines[] = '_QRIS:_';
                }
                foreach ($qrisMethods as $qris) {
                    $qrisLine = "- *{$qris->bank_name}* (a.n. {$qris->account_name})";
                    if (filled($qris->account_number)) {
                        $qrisLine .= " · NMID: {$qris->account_number}";
                    }
                    $lines[] = $qrisLine;
                    if ($includeQrisLink) {
                        $qrisLink = $qris->publicQrisUrl();
                        if ($qrisLink) {
                            $lines[] = "  Scan / Unduh QRIS: {$qrisLink}";
                        }
                    } else {
                        $lines[] = '  _(Gambar QRIS dikirim langsung di chat ini)_';
                    }
                }
            }
        }

        $lines[] = $sep;
        $lines[] = '';
        $lines[] = $qrisMethods->isNotEmpty()
            ? 'Silakan kirim bukti pembayaran di chat ini setelah transfer / scan QRIS ya. Terima kasih!'
            : 'Silakan kirim bukti transfer di chat ini setelah pembayaran ya. Terima kasih!';

        return implode("\n", $lines);
    }

    /**
     * @param  Collection<int, BankAccount>  $paymentMethods
     */
    public function invoiceWhatsappUrl(Collection $paymentMethods, bool $includeQrisLink = false): ?string
    {
        if (! $this->customer?->whatsapp) {
            return null;
        }

        $digits = preg_replace('/[^0-9]/', '', (string) $this->customer->whatsapp);
        if (! $digits) {
            return null;
        }
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return 'https://wa.me/' . rawurlencode($digits) . '?text=' . rawurlencode($this->buildInvoiceWhatsappMessage($paymentMethods, $includeQrisLink));
    }

    public function checkoutTransaction(): BelongsTo
    {
        return $this->belongsTo(CheckoutTransaction::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}

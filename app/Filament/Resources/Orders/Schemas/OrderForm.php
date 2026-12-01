<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Pesanan')
                    ->columns(2)
                    ->schema([
                        TextInput::make('order_number')
                            ->label('No. Pesanan')
                            ->disabled(),
                        TextInput::make('category_key')
                            ->label('Kategori')
                            ->disabled(),
                        TextInput::make('total')
                            ->label('Total')
                            ->prefix('Rp')
                            ->numeric()
                            ->disabled(),
                        Select::make('payment_status')
                            ->label('Status Pembayaran')
                            ->options([
                                'waiting_payment' => 'Menunggu Pembayaran',
                                'waiting_verification' => 'Menunggu Verifikasi',
                                'approved' => 'Disetujui',
                                'rejected' => 'Ditolak',
                            ])
                            ->required(),
                        Select::make('production_status')
                            ->label('Status Produksi')
                            ->options([
                                'created' => 'Dibuat',
                                'processing' => 'Diproses',
                                'completed' => 'Selesai',
                            ])
                            ->required(),
                        Textarea::make('customer_note')
                            ->label('Catatan Pembeli')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}

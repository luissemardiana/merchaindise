<?php

namespace App\Filament\Resources\CustomOrders\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class CustomOrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('category_key')
                    ->label('Kategori')
                    ->required()
                    ->maxLength(20),
                TextInput::make('customer_name')
                    ->label('Nama Pemesan')
                    ->maxLength(150),
                TextInput::make('whatsapp')
                    ->label('WhatsApp')
                    ->maxLength(30),
                TextInput::make('quantity')
                    ->label('Jumlah')
                    ->numeric(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'consultation' => 'Konsultasi',
                        'quoted' => 'Penawaran Dikirim',
                        'confirmed' => 'Dikonfirmasi',
                        'completed' => 'Selesai',
                    ])
                    ->default('consultation')
                    ->required(),
                Textarea::make('details')
                    ->label('Detail Pesanan')
                    ->rows(4)
                    ->columnSpanFull(),
            ]);
    }
}

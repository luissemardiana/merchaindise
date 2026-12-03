<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Produk')
                    ->columns(2)
                    ->schema([
                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->required(),
                        TextInput::make('name')
                            ->label('Nama Produk')
                            ->required()
                            ->maxLength(180)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(190),
                        TextInput::make('material')
                            ->label('Bahan')
                            ->placeholder('Contoh: Cotton Combed 20s Heavyweight (225 gsm)')
                            ->maxLength(160),
                        TextInput::make('price')
                            ->label('Harga (Rp)')
                            ->numeric()
                            ->prefix('Rp')
                            ->required(),
                        TextInput::make('stock')
                            ->label('Stok Total')
                            ->numeric()
                            ->default(0)
                            ->required(),
                        Toggle::make('is_featured')
                            ->label('Tampilkan di Beranda (Featured)'),
                        Textarea::make('description')
                            ->label('Deskripsi')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Foto Produk')
                    ->schema([
                        Repeater::make('images')
                            ->relationship()
                            ->label('Daftar Foto')
                            ->columns(3)
                            ->schema([
                                FileUpload::make('image_url')
                                    ->label('Foto Produk')
                                    ->image()
                                    ->disk('public')
                                    ->directory('products')
                                    ->visibility('public')
                                    ->maxSize(5120)
                                    ->required(),
                                TextInput::make('alt_text')
                                    ->label('Alt Text')
                                    ->maxLength(180),
                                TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(1),
                            ])
                            ->defaultItems(0),
                    ]),

                Section::make('Varian & Motif')
                    ->columns(2)
                    ->schema([
                        Repeater::make('variants')
                            ->relationship()
                            ->label('Varian (Fit / Warna)')
                            ->columns(2)
                            ->schema([
                                TextInput::make('variant_type')
                                    ->label('Tipe (Fit / Color)')
                                    ->required()
                                    ->maxLength(30),
                                TextInput::make('variant_name')
                                    ->label('Nama Varian')
                                    ->required()
                                    ->maxLength(100),
                                TextInput::make('stock')
                                    ->label('Stok')
                                    ->numeric()
                                    ->default(0),
                                TextInput::make('extra_price')
                                    ->label('Tambahan Harga')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->defaultItems(0),

                        Repeater::make('motifs')
                            ->relationship()
                            ->label('Motif (Khusus Batik)')
                            ->columns(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nama Motif')
                                    ->required()
                                    ->maxLength(100),
                                TextInput::make('stock')
                                    ->label('Stok')
                                    ->numeric()
                                    ->default(0),
                            ])
                            ->defaultItems(0),
                    ]),

                Section::make('Tabel Ukuran')
                    ->schema([
                        Repeater::make('sizeCharts')
                            ->relationship()
                            ->label('Tabel Ukuran (cm)')
                            ->columns(4)
                            ->schema([
                                TextInput::make('cutting')
                                    ->label('Cutting / Fit')
                                    ->placeholder('Regular Fit / Boxy Fit')
                                    ->maxLength(60),
                                TextInput::make('label')
                                    ->label('Ukuran')
                                    ->required()
                                    ->maxLength(80),
                                TextInput::make('length_cm')
                                    ->label('Panjang (cm)')
                                    ->numeric(),
                                TextInput::make('width_cm')
                                    ->label('Lebar Dada (cm)')
                                    ->numeric(),
                                TextInput::make('shoulder_cm')
                                    ->label('Lebar Bahu (cm)')
                                    ->numeric(),
                                TextInput::make('sleeve_cm')
                                    ->label('Panjang Lengan (cm)')
                                    ->numeric(),
                                TextInput::make('notes')
                                    ->label('Rekomendasi / Catatan')
                                    ->placeholder('TB 165-173 cm · BB 58-68 kg')
                                    ->maxLength(180),
                                TextInput::make('sort_order')
                                    ->label('Urutan')
                                    ->numeric()
                                    ->default(1),
                            ])
                            ->defaultItems(0),
                    ]),
            ]);
    }
}

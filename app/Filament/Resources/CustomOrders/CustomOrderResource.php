<?php

namespace App\Filament\Resources\CustomOrders;

use App\Filament\Resources\CustomOrders\Pages\ManageCustomOrders;
use App\Filament\Resources\CustomOrders\Schemas\CustomOrderForm;
use App\Filament\Resources\CustomOrders\Tables\CustomOrdersTable;
use App\Models\CustomOrder;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CustomOrderResource extends Resource
{
    protected static ?string $model = CustomOrder::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSwatch;

    protected static ?string $navigationLabel = 'Custom Order';

    protected static ?string $modelLabel = 'Custom Order';

    protected static ?string $pluralModelLabel = 'Custom Order';

    public static function form(Schema $schema): Schema
    {
        return CustomOrderForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CustomOrdersTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCustomOrders::route('/'),
        ];
    }
}

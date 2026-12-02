<?php

namespace App\Filament\Resources\CustomOrders\Pages;

use App\Filament\Resources\CustomOrders\CustomOrderResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageCustomOrders extends ManageRecords
{
    protected static string $resource = CustomOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

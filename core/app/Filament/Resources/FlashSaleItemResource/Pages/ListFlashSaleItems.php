<?php

namespace App\Filament\Resources\FlashSaleItemResource\Pages;

use App\Filament\Resources\FlashSaleItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFlashSaleItems extends ListRecords
{
    protected static string $resource = FlashSaleItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

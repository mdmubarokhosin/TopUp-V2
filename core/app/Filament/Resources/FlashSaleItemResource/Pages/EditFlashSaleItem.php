<?php

namespace App\Filament\Resources\FlashSaleItemResource\Pages;

use App\Filament\Resources\FlashSaleItemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFlashSaleItem extends EditRecord
{
    protected static string $resource = FlashSaleItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\SpinItemResource\Pages;

use App\Filament\Resources\SpinItemResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSpinItem extends EditRecord
{
    protected static string $resource = SpinItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

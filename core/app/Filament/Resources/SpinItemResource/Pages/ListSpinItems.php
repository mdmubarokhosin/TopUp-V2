<?php

namespace App\Filament\Resources\SpinItemResource\Pages;

use App\Filament\Resources\SpinItemResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSpinItems extends ListRecords
{
    protected static string $resource = SpinItemResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

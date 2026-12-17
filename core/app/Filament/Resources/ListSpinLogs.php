<?php

namespace App\Filament\Resources\SpinLogResource\Pages;

use App\Filament\Resources\SpinLogResource;
use Filament\Resources\Pages\ListRecords;

class ListSpinLogs extends ListRecords
{
    protected static string $resource = SpinLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
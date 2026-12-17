<?php

namespace App\Filament\Resources\ShellResource\Pages;

use App\Filament\Resources\ShellResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListShells extends ListRecords
{
    protected static string $resource = ShellResource::class;

    protected function getHeaderActions(): array
    {
        return [
           // Actions\CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\ShellResource\Pages;

use App\Filament\Resources\ShellResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditShell extends EditRecord
{
    protected static string $resource = ShellResource::class;

    protected function getHeaderActions(): array
    {
        return [
           // Actions\DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\CoinConversionResource\Pages;

use App\Filament\Resources\CoinConversionResource;
use Filament\Resources\Pages\ListRecords;

class ListCoinConversions extends ListRecords
{
    protected static string $resource = CoinConversionResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}

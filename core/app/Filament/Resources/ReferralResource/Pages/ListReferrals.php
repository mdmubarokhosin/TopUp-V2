<?php

namespace App\Filament\Resources\ReferralResource\Pages;

use App\Filament\Resources\ReferralResource;
use App\Models\Referral;
use Filament\Resources\Components\Tab;
use Filament\Resources\Pages\ListRecords;

class ListReferrals extends ListRecords
{
    protected static string $resource = ReferralResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }

    public function getTabs(): array
    {
        return [
            null => Tab::make('All'),
            'success' => Tab::make()->query(fn ($query) => $query->where('status', Referral::STATUS_SUCCESS)),
            'blocked' => Tab::make()->query(fn ($query) => $query->where('status', Referral::STATUS_BLOCKED)),
            'cancelled' => Tab::make()->query(fn ($query) => $query->where('status', Referral::STATUS_CANCELLED)),
        ];
    }
}

<?php

namespace App\Filament\Resources\AdminRekeningResource\Pages;

use App\Filament\Resources\AdminRekeningResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAdminRekenings extends ListRecords
{
    protected static string $resource = AdminRekeningResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

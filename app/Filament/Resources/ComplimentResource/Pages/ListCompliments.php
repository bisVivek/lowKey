<?php

namespace App\Filament\Resources\ComplimentResource\Pages;

use App\Filament\Resources\ComplimentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCompliments extends ListRecords
{
    protected static string $resource = ComplimentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

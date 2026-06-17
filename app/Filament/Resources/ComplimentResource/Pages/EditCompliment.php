<?php

namespace App\Filament\Resources\ComplimentResource\Pages;

use App\Filament\Resources\ComplimentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCompliment extends EditRecord
{
    protected static string $resource = ComplimentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Admin\Resources\StockMutationResource\Pages;

use App\Filament\Admin\Resources\StockMutationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditStockMutation extends EditRecord
{
    protected static string $resource = StockMutationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

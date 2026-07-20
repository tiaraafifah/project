<?php

namespace App\Filament\Admin\Resources\OrderResource\Pages;

use App\Filament\Admin\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $shippingCosts = [
            'jne_regular' => 15000,
            'sicepat_regular' => 14000,
            'jnt_regular' => 13000,
            'anteraja_regular' => 12000,
            'grab_same_day' => 25000,
        ];

        $data['shipping_cost'] = $shippingCosts[$data['courier']] ?? 0;

        $data['total_price'] = $data['shipping_cost'];

        return $data;
    }

    protected function afterSave(): void
    {
        $this->record->load('items');

        $itemsTotal = $this->record->items->sum('subtotal');

        $this->record->update([
            'total_price' => $itemsTotal + $this->record->shipping_cost,
        ]);
    }
}
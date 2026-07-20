<?php

namespace App\Filament\Admin\Resources\OrderResource\Pages;

use App\Filament\Admin\Resources\OrderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $shippingCosts = [
            'jne_regular' => 15000,
            'sicepat_regular' => 14000,
            'jnt_regular' => 13000,
            'anteraja_regular' => 12000,
            'grab_same_day' => 25000,
        ];

        $data['order_code'] = 'ORD-' . now()->format('YmdHis');
        $data['status'] = 'menunggu_pembayaran';
        $data['shipping_cost'] = $shippingCosts[$data['courier']] ?? 0;

        $data['total_price'] = $data['shipping_cost'];

        return $data;
    }

    protected function afterCreate(): void
    {
        $this->record->load('items');

        $itemsTotal = $this->record->items->sum('subtotal');

        $this->record->update([
            'total_price' => $itemsTotal + $this->record->shipping_cost,
        ]);
    }
}
<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\AnalyticKey;
use App\Enums\ShippingStatus;
use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use App\Services\AnalyticRecorder;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected ?ShippingStatus $previousStatus = null;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function beforeSave(): void
    {
        /** @var Order $order */
        $order = $this->getRecord();
        $this->previousStatus = $order->shipping_status;
    }

    protected function afterSave(): void
    {
        /** @var Order $order */
        $order = $this->getRecord();

        if ($this->previousStatus !== $order->shipping_status) {
            if ($order->shipping_status === ShippingStatus::Shipped && $order->shipped_at === null) {
                $order->update(['shipped_at' => now()]);
            }

            if ($order->shipping_status === ShippingStatus::Delivered && $order->delivered_at === null) {
                $order->update([
                    'shipped_at' => $order->shipped_at ?? now(),
                    'delivered_at' => now(),
                ]);
            }

            app(AnalyticRecorder::class)->record(
                key: AnalyticKey::OrderStatusUpdated,
                order: $order,
                metadata: [
                    'order_number' => $order->order_number,
                    'previous_status' => $this->previousStatus?->value,
                    'new_status' => $order->shipping_status->value,
                ],
            );
        }
    }
}

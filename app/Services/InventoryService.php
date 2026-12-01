<?php

namespace App\Services;

use App\Models\InventoryMovement;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function recordSale(Order $order, ?int $createdBy = null): void
    {
        DB::transaction(function () use ($order, $createdBy) {
            $order->loadMissing('orderItems');

            foreach ($order->orderItems as $item) {
                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                if (!$product) {
                    continue;
                }

                $exists = InventoryMovement::where('order_id', $order->id)
                    ->where('product_id', $product->id)
                    ->where('type', 'sale')
                    ->exists();

                if ($exists) {
                    continue;
                }

                $product->qty = max(0, $product->qty - $item->quantity);
                $product->save();

                InventoryMovement::create([
                    'product_id' => $product->id,
                    'order_id' => $order->id,
                    'quantity' => -$item->quantity,
                    'type' => 'sale',
                    'reason' => 'Completed order ' . $order->order_number,
                    'created_by' => $createdBy,
                ]);
            }
        });
    }

    public function recordRefund(Order $order, ?int $createdBy = null): void
    {
        DB::transaction(function () use ($order, $createdBy) {
            $order->loadMissing('orderItems');

            foreach ($order->orderItems as $item) {
                $exists = InventoryMovement::where('order_id', $order->id)
                    ->where('product_id', $item->product_id)
                    ->where('type', 'refund')
                    ->exists();
                if ($exists) {
                    continue;
                }

                $product = Product::whereKey($item->product_id)->lockForUpdate()->first();
                if (!$product) {
                    continue;
                }

                $product->qty += $item->quantity;
                $product->save();

                InventoryMovement::create([
                    'product_id' => $product->id,
                    'order_id' => $order->id,
                    'quantity' => $item->quantity,
                    'type' => 'refund',
                    'reason' => 'Refunded order ' . $order->order_number,
                    'created_by' => $createdBy,
                ]);
            }
        });
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\CashRegisterSession;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Services\InventoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class POSController extends Controller
{
    public function openRegister(Request $request)
    {
        $request->validate(['opening_float' => 'required|numeric|min:0']);
        $adminId = (int) session('admin_id');

        $open = CashRegisterSession::where('admin_id', $adminId)->whereNull('closed_at')->first();
        if ($open) {
            return back()->with('error', 'A cash register session is already open.');
        }

        $session = CashRegisterSession::create([
            'admin_id' => $adminId,
            'opening_float' => $request->opening_float,
            'opened_at' => now(),
        ]);

        session(['pos_register_session_id' => $session->id]);
        return back()->with('success', 'Cash register opened.');
    }

    public function closeRegister(Request $request)
    {
        $request->validate([
            'closing_cash' => 'required|numeric|min:0',
            'notes' => 'nullable|string|max:2000',
        ]);

        $adminId = (int) session('admin_id');
        $register = CashRegisterSession::where('admin_id', $adminId)
            ->whereNull('closed_at')
            ->latest('opened_at')
            ->firstOrFail();

        $cashSales = Order::where('register_session_id', $register->id)
            ->where('sales_channel', 'pos')
            ->where('status', 'completed')
            ->where('payment_method', 'cash')
            ->whereNull('refunded_at')
            ->sum('total_amount');

        $expected = (float) $register->opening_float + (float) $cashSales;
        $closing = (float) $request->closing_cash;

        $register->update([
            'closing_cash' => $closing,
            'expected_cash' => $expected,
            'cash_difference' => $closing - $expected,
            'closed_at' => now(),
            'notes' => $request->notes,
        ]);

        session()->forget('pos_register_session_id');
        return back()->with('success', 'Cash register closed.');
    }

    public function checkout(Request $request, InventoryService $inventory)
    {
        $request->validate([
            'pos_items' => 'required|json',
            'payment_method' => 'required|in:cash,qr',
            'order_type' => 'required|in:dine_in,takeaway,delivery',
        ]);

        $items = json_decode($request->pos_items, true);
        if (!is_array($items) || empty($items)) {
            return back()->with('error', 'No items in order.');
        }

        try {
            $order = DB::transaction(function () use ($request, $items, $inventory) {
            $total = 0;
            $normalized = [];

            foreach ($items as $item) {
                $product = Product::whereKey((int) ($item['id'] ?? 0))->lockForUpdate()->first();
                $quantity = (int) ($item['qty'] ?? 0);

                if (!$product || $product->status != 1 || $quantity < 1) {
                    throw new \RuntimeException('One or more POS items are invalid.');
                }
                if ($product->qty < $quantity) {
                    throw new \RuntimeException('Insufficient stock for ' . $product->name . '.');
                }

                $price = (float) $product->discounted_price;
                $total += $price * $quantity;
                $normalized[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'price' => $price,
                ];
            }

            $registerId = $request->session()->get('pos_register_session_id');
            if ($request->payment_method === 'cash' && !$registerId) {
                throw new \RuntimeException('Open the cash register before cash sales.');
            }

            $order = Order::create([
                'user_id' => null,
                'order_number' => 'POS-' . date('Ymd') . '-' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT),
                'total_amount' => $total,
                'status' => 'completed',
                'payment_method' => $request->payment_method,
                'payment_status' => 'paid',
                'order_type' => $request->order_type,
                'table_number' => $request->table_number,
                'customer_name' => session('admin_name', 'Staff'),
                'customer_phone' => $request->customer_phone,
                'sales_channel' => 'pos',
                'register_session_id' => $request->payment_method === 'cash' ? $registerId : null,
            ]);

            foreach ($normalized as $item) {
                $product = $item['product'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'original_price' => (float) $product->price,
                    'discount_percent' => (int) $product->discount_percent,
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
            }

            $inventory->recordSale($order, (int) session('admin_id'));
            return $order;
            });
        } catch (\RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $receiptRoute = session('admin_role') === 'admin'
            ? 'admin.orders.receipt'
            : 'staff.orders.receipt';

        return redirect()->route($receiptRoute, $order->id)
            ->with('success', 'POS sale completed.');
    }

    public function sales(Request $request)
    {
        $base = Order::where('sales_channel', 'pos');
        $orders = Order::with(['orderItems.product', 'user'])
            ->where('sales_channel', 'pos')
            ->latest()
            ->paginate(20);

        return view('admin.orders', [
            'orders' => $orders,
            'period' => 'all',
            'stats' => [
                'total' => (clone $base)->count(),
                'revenue' => (clone $base)->where('status', 'completed')->sum('total_amount'),
                'pending' => 0,
                'completed' => (clone $base)->where('status', 'completed')->count(),
            ],
        ]);
    }

    public function refund(Request $request, Order $order, InventoryService $inventory)
    {
        $request->validate([
            'reason' => 'required|string|max:2000',
            'amount' => 'nullable|numeric|min:0',
        ]);

        if ($order->status === 'refunded' || $order->refunded_at) {
            return back()->with('error', 'This order has already been refunded.');
        }

        $amount = $request->filled('amount')
            ? (float) $request->amount
            : (float) $order->total_amount;

        if ($amount > (float) $order->total_amount) {
            return back()->with('error', 'Refund amount cannot exceed the order total.');
        }

        DB::transaction(function () use ($order, $request, $amount, $inventory) {
            $order->update([
                'status' => 'refunded',
                'payment_status' => 'refunded',
                'refund_status' => 'refunded',
                'refund_amount' => $amount,
                'refund_reason' => $request->reason,
                'refunded_at' => now(),
            ]);
            $inventory->recordRefund($order, (int) session('admin_id'));
        });

        return back()->with('success', 'Refund completed and inventory restored.');
    }

    public function report(Request $request)
    {
        $channel = $request->validate([
            'channel' => 'nullable|in:online,pos',
        ])['channel'] ?? null;

        $query = Order::with(['orderItems.product', 'user'])->latest();
        if ($channel) {
            $query->where('sales_channel', $channel);
        }

        return view('admin.orders-report', [
            'orders' => $query->get(),
            'periodLabel' => $channel ? ucfirst($channel) . ' Sales' : 'Online and POS Sales',
            'period' => 'all',
            'dateFrom' => null,
            'dateTo' => null,
        ]);
    }
}

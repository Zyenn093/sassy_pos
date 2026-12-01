<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\Registered;
use App\Services\InventoryService;

class UserController extends Controller
{
    /**
     * Update user profile
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:30',
            'avatar'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user = Auth::user();

        if ($request->hasFile('avatar')) {
            if ($user->avatar && \Storage::disk('public')->exists($user->avatar)) {
                \Storage::disk('public')->delete($user->avatar);
            }
            $user->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $user->name  = $request->name;
        $user->phone = $request->phone;

        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('profile_success', 'Profile updated successfully!');
    }

    /**
     * Show login form
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Show registration form
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    /**
     * Handle user registration
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                'unique:users'
            ],
            'password' => 'required|string|min:6|confirmed',
            'terms' => 'required',
        ], [
            'name.required' => 'Please enter your name',
            'email.required' => 'Please enter your email',
            'email.email' => 'Please enter a valid email address with a real domain',
            'email.unique' => 'This email is already registered',
            'password.required' => 'Please enter a password',
            'password.min' => 'Password must be at least 6 characters',
            'password.confirmed' => 'Passwords do not match',
            'terms.required' => 'You must accept the terms and conditions',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended('/')->with('success', 'Account created! Welcome to Sassy Latte.');
    }

    /**
     * Handle user login
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email:rfc,dns',
            'password' => 'required',
        ], [
            'email.required' => 'Please enter your email',
            'email.email' => 'Please enter a valid email address',
            'password.required' => 'Please enter your password',
        ]);

        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $intended = (string) $request->session()->get('url.intended', '');
            if ($intended !== '' && (preg_match('#^https?://#i', $intended) === 1
                || preg_match('#^/(admin|staff|pos)(/|$)#i', $intended) === 1)) {
                $request->session()->forget('url.intended');
            }

            return redirect()->intended('/')->with('success', 'Welcome back!');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->except('password'));
    }

    /**
     * Handle user logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'You have been logged out successfully.');
    }

    /**
     * Get authenticated user
     */
    public function user()
    {
        return Auth::user();
    }

    /**
     * Check if user is authenticated
     */
    public function checkAuth()
    {
        return Auth::check();
    }

    /**
     * Show cart page
     */
    public function showCart(Request $request)
    {
        $cart = json_decode($request->session()->get('cart', '[]'), true) ?? [];
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('cart', [
            'cart' => $cart,
            'total' => $total
        ]);
    }

    /**
     * Handle checkout
     */
    public function checkout(Request $request)
        {
            // Check if user is authenticated
            if (!Auth::check()) {
                return redirect()->route('user.login')->with('error', 'Please login to checkout.');
            }

            $cart = json_decode($request->session()->get('cart', '[]'), true);

            if (empty($cart)) {
                return back()->with('error', 'Your cart is empty.');
            }

            // Calculate total
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            $orderType   = $request->input('order_type', 'dine_in');
            $tableNumber = null;
            $phone       = null;
            $address     = null;

            if ($orderType === 'dine_in') {
                $tableNumber = $request->input('table_number');
            } elseif ($orderType === 'takeaway') {
                $phone = $request->input('phone_takeaway');
            } elseif ($orderType === 'delivery') {
                $phone   = $request->input('phone_delivery');
                $address = $request->input('address');
            }

            // Generate unique order number
            $orderNumber   = 'ORD-' . date('Ymd') . '-' . str_pad(Order::count() + 1, 4, '0', STR_PAD_LEFT);
            $paymentMethod = $request->input('payment_method', 'cash');

            // Create order
            $order = Order::create([
                'user_id'          => Auth::id(),
                'order_number'     => $orderNumber,
                'total_amount'     => $total,
                'status'           => ($paymentMethod === 'cash' || $paymentMethod === 'qr') ? 'completed' : 'pending',
                'payment_method'   => $paymentMethod,
                'payment_status'   => ($paymentMethod === 'cash' || $paymentMethod === 'qr') ? 'paid' : 'unpaid',
                'order_type'       => $orderType,
                'table_number'     => $tableNumber,
                'customer_name'    => Auth::user()->name,
                'customer_email'   => Auth::user()->email,
                'customer_phone'   => $phone,
                'customer_address' => $address,
                'sales_channel'    => 'online',
            ]);

            // Create order items
            foreach ($cart as $item) {
                OrderItem::create([
                    'order_id'         => $order->id,
                    'product_id'       => $item['id'],
                    'quantity'         => $item['quantity'],
                    'unit_price'       => $item['price'],
                    'original_price'   => $item['original_price'] ?? $item['price'],
                    'discount_percent' => $item['discount_percent'] ?? 0,
                    'subtotal'         => $item['price'] * $item['quantity'],
                ]);

            }
            if ($order->status === 'completed') {
                app(InventoryService::class)->recordSale($order, Auth::id());
            }

            // Clear cart
            $request->session()->forget('cart');

            // Store order data in session for receipt popup
            $order->loadMissing(['orderItems.product']);
            $request->session()->flash('receipt_order_id', $order->id);

            return redirect('/');
        }

    /**
     * Add item to cart (AJAX)
     */
    public function addToCart(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Please login or register first to add items to cart.',
            ], 401);
        }

        $request->validate([
            'product_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = json_decode($request->session()->get('cart', '[]'), true) ?? [];
        $product = Product::find($request->product_id);

        if (!$product || $product->qty <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Product is out of stock.',
            ], 422);
        }
        
        // Check if product already in cart
        $found = false;
        foreach ($cart as &$item) {
            if ($item['id'] == $request->product_id) {
                if ($item['quantity'] + $request->quantity > $product->qty) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot add more than available stock.',
                    ], 422);
                }

                $item['quantity'] += $request->quantity;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $cart[] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->discounted_price, // use discounted price if active
                'original_price' => (float) $product->price,
                'discount_percent' => (int) $product->discount_percent,
                'has_discount' => $product->has_active_discount,
                'quantity' => min($request->quantity, $product->qty),
                'img' => $product->img,
            ];
        }

        $request->session()->put('cart', json_encode($cart));
        $cartCount = collect($cart)->sum('quantity');

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart',
            'cart_count' => $cartCount,
        ]);
    }

    public function updateCart(Request $request)
    {
        $request->validate([
            'index' => 'required|integer|min:0',
            'action' => 'required|in:increment,decrement',
        ]);

        $cart = json_decode($request->session()->get('cart', '[]'), true) ?? [];
        $index = (int) $request->index;

        if (!isset($cart[$index])) {
            return back()->with('error', 'Cart item not found.');
        }

        if ($request->action === 'increment') {
            $product = Product::find($cart[$index]['id']);
            if ($product && $cart[$index]['quantity'] >= $product->qty) {
                return back()->with('error', 'Reached available stock limit for this item.');
            }
            $cart[$index]['quantity'] += 1;
        } else {
            $cart[$index]['quantity'] -= 1;
            if ($cart[$index]['quantity'] <= 0) {
                unset($cart[$index]);
            }
        }

        $request->session()->put('cart', json_encode(array_values($cart)));

        return back()->with('success', 'Cart updated successfully.');
    }

    public function myOrders()
    {
        $orders = Order::with('orderItems.product')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('user.orders', compact('orders'));
    }

    public function trackOrder($id)
    {
        $order = Order::with('orderItems.product')
            ->where('user_id', Auth::id())
            ->findOrFail($id);
        return view('user.track-order', compact('order'));
    }

    public function orderReceipt($id)
    {
        $order = Order::with(['orderItems.product', 'user'])
            ->where('user_id', Auth::id())
            ->findOrFail($id);
        return view('user.receipt', compact('order'));
    }

    public function removeFromCart(Request $request)
    {
        $request->validate([
            'index' => 'required|integer|min:0',
        ]);

        $cart = json_decode($request->session()->get('cart', '[]'), true) ?? [];
        $index = (int) $request->index;

        if (!isset($cart[$index])) {
            return back()->with('error', 'Cart item not found.');
        }

        unset($cart[$index]);
        $request->session()->put('cart', json_encode(array_values($cart)));

        return back()->with('success', 'Item removed from cart.');
    }

    private function buildReceiptPayload(Order $order): array
    {
        $order->loadMissing(['orderItems.product']);

        return [
            'order_id'         => $order->id,
            'order_number'     => $order->order_number,
            'created_at'       => optional($order->created_at)->timezone(config('app.timezone'))->format('Y-m-d H:i'),
            'order_type'       => $order->order_type,
            'table_number'     => $order->table_number,
            'customer_name'    => $order->customer_name,
            'customer_phone'   => $order->customer_phone,
            'customer_address' => $order->customer_address,
            'total'            => number_format((float) $order->total_amount, 2),
            'items'            => $order->orderItems->map(function ($item) {
                return [
                    'name'     => $item->product->name ?? 'Item',
                    'qty'      => (int) $item->quantity,
                    'price'    => number_format((float) $item->unit_price, 2),
                    'original_price'   => number_format((float) ($item->original_price ?? $item->unit_price), 2),
                    'discount_percent' => (int) ($item->discount_percent ?? 0),
                    'subtotal' => number_format((float) $item->subtotal, 2),
                ];
            })->values()->all(),
        ];
    }
}


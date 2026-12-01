<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\User;
use App\Models\Category;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'nullable|string|max:30',
            'avatar'   => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $admin = Admin::findOrFail(session('admin_id'));

        if ($request->hasFile('avatar')) {
            // Delete old avatar
            if ($admin->avatar && \Storage::disk('public')->exists($admin->avatar)) {
                \Storage::disk('public')->delete($admin->avatar);
            }
            $admin->avatar = $request->file('avatar')->store('avatars', 'public');
        }

        $admin->name  = $request->name;
        $admin->phone = $request->phone;

        if ($request->filled('password')) {
            $admin->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $admin->save();

        // Update both legacy keys and the role-specific session so middleware doesn't overwrite them
        $sessionKey = $admin->role === 'staff' ? 'staff_session' : 'admin_session';
        $sessionData = session($sessionKey, []);
        $sessionData['name']   = $admin->name;
        $sessionData['avatar'] = $admin->avatar;
        session([
            $sessionKey    => $sessionData,
            'admin_name'   => $admin->name,
            'admin_avatar' => $admin->avatar,
        ]);

        return back()->with('profile_success', 'Profile updated successfully!');
    }

    public function dashboard()
    {
        // Get statistics for dashboard
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        $totalProducts = Product::count();
        $totalCustomers = User::count();
        
        // Get low stock products (less than 5 items)
        $lowStockProducts = Product::where('qty', '<', 5)->get();
        
        // Get recent orders
        $recentOrders = Order::with('user')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
        
        // Get top selling products (based on order items)
        $topProducts = DB::table('order_items')
            ->join('tbl_product', 'order_items.product_id', '=', 'tbl_product.id')
            ->select('tbl_product.id', 'tbl_product.name', 'tbl_product.img', 
                DB::raw('SUM(order_items.quantity) as total_sold'),
                DB::raw('SUM(order_items.subtotal) as total_revenue'))
            ->groupBy('tbl_product.id', 'tbl_product.name', 'tbl_product.img')
            ->orderByDesc('total_sold')
            ->take(3)
            ->get();
        
        // Get orders count by status
        $orderStats = [
            'completed' => Order::where('status', 'completed')->count(),
            'processing' => Order::where('status', 'processing')->count(),
            'pending' => Order::where('status', 'pending')->count(),
            'cancelled' => Order::where('status', 'cancelled')->count(),
        ];
        
        $now = now();

        // Weekly revenue (last 7 days)
        $weeklyStart = $now->copy()->subDays(6)->startOfDay();
        $weeklyEnd = $now->copy()->endOfDay();
        $weeklyRows = Order::where('status', 'completed')
            ->whereBetween('created_at', [$weeklyStart, $weeklyEnd])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('SUM(total_amount) as total'))
            ->groupBy('date')
            ->pluck('total', 'date');

        $weeklyLabels = [];
        $weeklySeries = [];
        for ($i = 0; $i < 7; $i++) {
            $date = $weeklyStart->copy()->addDays($i);
            $key = $date->toDateString();
            $weeklyLabels[] = $date->format('M d');
            $weeklySeries[] = (float) ($weeklyRows[$key] ?? 0);
        }
        $weeklyTotal = array_sum($weeklySeries);

        // Daily revenue (last 24 hours)
        $dailyStart = $now->copy()->subHours(23)->startOfHour();
        $dailyEnd = $now->copy()->endOfHour();
        $dailyRows = Order::where('status', 'completed')
            ->whereBetween('created_at', [$dailyStart, $dailyEnd])
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m-%d %H:00:00') as hour"), DB::raw('SUM(total_amount) as total'))
            ->groupBy('hour')
            ->pluck('total', 'hour');

        $dailyLabels = [];
        $dailySeries = [];
        for ($i = 0; $i < 24; $i++) {
            $hour = $dailyStart->copy()->addHours($i);
            $key = $hour->format('Y-m-d H:00:00');
            $dailyLabels[] = $hour->format('H:00');
            $dailySeries[] = (float) ($dailyRows[$key] ?? 0);
        }
        $dailyTotal = array_sum($dailySeries);

        // Monthly revenue (last 12 months)
        $monthlyStart = $now->copy()->subMonths(11)->startOfMonth();
        $monthlyEnd = $now->copy()->endOfMonth();
        $monthlyRows = Order::where('status', 'completed')
            ->whereBetween('created_at', [$monthlyStart, $monthlyEnd])
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"), DB::raw('SUM(total_amount) as total'))
            ->groupBy('month')
            ->pluck('total', 'month');

        $monthlyLabels = [];
        $monthlySeries = [];
        for ($i = 0; $i < 12; $i++) {
            $month = $monthlyStart->copy()->addMonths($i);
            $key = $month->format('Y-m');
            $monthlyLabels[] = $month->format('M Y');
            $monthlySeries[] = (float) ($monthlyRows[$key] ?? 0);
        }
        $monthlyTotal = array_sum($monthlySeries);

        return view('admin', compact(
            'totalOrders',
            'totalRevenue', 
            'totalProducts',
            'totalCustomers',
            'lowStockProducts',
            'recentOrders',
            'topProducts',
            'orderStats',
            'weeklyLabels',
            'weeklySeries',
            'weeklyTotal',
            'dailyLabels',
            'dailySeries',
            'dailyTotal',
            'monthlyLabels',
            'monthlySeries',
            'monthlyTotal'
        ));
    }

    // Products management
    public function products(Request $request)
    {
        $query = Product::with('category')->where('status', 1);
        
        // Search functionality
        if ($request->has('search') && $request->search) {
            $searchTerm = $request->search;
            $query->where('name', 'like', '%' . $searchTerm . '%');
        }
        
        $products = $query->paginate(10)->appends(['search' => $request->search]);
        $categories = Category::withCount('products')->get();
        
        return view('admin.products', compact('products', 'categories'));
    }

    public function createProduct(Request $request)
    {
        if (session('admin_role') !== 'admin') {
            abort(403, 'Access denied.');
        }

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'status' => 'nullable|in:0,1',
        ]);

        // Handle image upload
        $img = null;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $img = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('img')) {
            // Use URL if provided
            $img = $request->img;
        }

        Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'qty' => $request->qty,
            'description' => $request->description,
            'cat_id' => $request->cat_id,
            'img' => $img,
            'status' => $request->status ?? 1,
            'discount_percent' => $request->discount_percent ?? 0,
            'discount_expires_at' => $request->discount_expires_at ?: null,
        ]);
        
        return redirect()->route('admin.products')->with('success', 'Product created successfully!');
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        $categories = Category::all();
        return view('admin.product-edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, $id)
    {
        if (session('admin_role') !== 'admin') {
            abort(403, 'Access denied.');
        }

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric|min:0',
            'qty' => 'required|integer|min:0',
            'status' => 'required|in:0,1',
        ]);

        $product = Product::findOrFail($id);
        
        // Handle image upload
        $img = $product->img;
        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            // Delete old image if it's a stored path (not a full URL)
            if ($product->img && strpos($product->img, 'http') === false) {
                if (\Storage::disk('public')->exists($product->img)) {
                    \Storage::disk('public')->delete($product->img);
                }
            }
            $img = $request->file('image')->store('products', 'public');
        } elseif ($request->filled('img')) {
            $img = $request->img;
        } elseif ($request->filled('existing_img')) {
            // Preserve existing image path sent from modal
            $img = $request->existing_img;
        }

        $product->update([
            'name' => $request->name,
            'price' => $request->price,
            'qty' => $request->qty,
            'description' => $request->description,
            'cat_id' => $request->cat_id,
            'img' => $img,
            'status' => $request->status,
            'discount_percent' => $request->discount_percent ?? 0,
            'discount_expires_at' => $request->discount_expires_at ?: null,
        ]);

        return redirect()->route('admin.products')->with('success', 'Product updated successfully!');
    }

    public function deleteProduct($id)
    {
        if (session('admin_role') !== 'admin') {
            abort(403, 'Access denied.');
        }

        Product::findOrFail($id)->update(['status' => 0]);

        return redirect()->route('admin.products')->with('success', 'Product removed successfully!');
    }

    // Orders management
    public function menu()
    {
        $products   = Product::where('status', 1)->where('qty', '>', 0)->with('category')->orderBy('name')->get();
        $categories = Category::where('status', 1)->get();
        return view('admin.menu', compact('products', 'categories'));
    }

    public function orders(Request $request)
    {
        $period = $request->input('period', 'all');

        $query = Order::with(['user', 'orderItems'])->orderBy('created_at', 'desc');

        if ($period === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($period === 'week') {
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period === 'month') {
            $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
        }

        // Stats for the selected period
        $stats = [
            'total'     => (clone $query)->count(),
            'revenue'   => (clone $query)->where('status', 'completed')->sum('total_amount'),
            'pending'   => (clone $query)->where('status', 'pending')->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
        ];

        $orders = $query->paginate(10)->appends(['period' => $period]);
        return view('admin.orders', compact('orders', 'period', 'stats'));
    }

    public function reportOrders(Request $request)
    {
        $period   = $request->input('period', 'month');
        $dateFrom = $request->input('date_from');
        $dateTo   = $request->input('date_to');

        $query = Order::with(['user', 'orderItems.product'])->orderBy('created_at', 'desc');

        $periodLabels = [
            'today' => 'Today — ' . now()->format('M d, Y'),
            'week'  => 'This Week — ' . now()->startOfWeek()->format('M d') . ' to ' . now()->endOfWeek()->format('M d, Y'),
            'month' => 'This Month — ' . now()->format('F Y'),
            'year'  => 'This Year — ' . now()->format('Y'),
            'all'   => 'All Time',
        ];

        if ($dateFrom && $dateTo) {
            $query->whereBetween('created_at', [
                \Carbon\Carbon::parse($dateFrom)->startOfDay(),
                \Carbon\Carbon::parse($dateTo)->endOfDay(),
            ]);
            $periodLabel = 'Custom: ' . \Carbon\Carbon::parse($dateFrom)->format('M d, Y') . ' – ' . \Carbon\Carbon::parse($dateTo)->format('M d, Y');
        } elseif ($period === 'today') {
            $query->whereDate('created_at', today());
            $periodLabel = $periodLabels['today'];
        } elseif ($period === 'week') {
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
            $periodLabel = $periodLabels['week'];
        } elseif ($period === 'month') {
            $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
            $periodLabel = $periodLabels['month'];
        } elseif ($period === 'year') {
            $query->whereYear('created_at', now()->year);
            $periodLabel = $periodLabels['year'];
        } else {
            $periodLabel = $periodLabels['all'];
        }

        $orders = $query->get();
        return view('admin.orders-report', compact('orders', 'periodLabel', 'period', 'dateFrom', 'dateTo'));
    }

    public function exportOrders(Request $request)
    {
        $period   = $request->input('period', 'all');
        $dateFrom = $request->input('date_from');
        $dateTo   = $request->input('date_to');

        $query = Order::with(['user', 'orderItems.product'])->orderBy('created_at', 'desc');

        if ($dateFrom && $dateTo) {
            $query->whereBetween('created_at', [
                \Carbon\Carbon::parse($dateFrom)->startOfDay(),
                \Carbon\Carbon::parse($dateTo)->endOfDay(),
            ]);
        } elseif ($period === 'today') {
            $query->whereDate('created_at', today());
        } elseif ($period === 'week') {
            $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
        } elseif ($period === 'month') {
            $query->whereMonth('created_at', now()->month)->whereYear('created_at', now()->year);
        } elseif ($period === 'year') {
            $query->whereYear('created_at', now()->year);
        }

        $orders = $query->get();

        $filename = 'orders-report-' . ($period !== 'all' ? $period : 'all') . '-' . now()->format('Ymd_His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma'              => 'no-cache',
            'Cache-Control'       => 'must-revalidate, post-check=0, pre-check=0',
            'Expires'             => '0',
        ];

        $callback = function () use ($orders) {
            $handle = fopen('php://output', 'w');

            // Summary header
            fputcsv($handle, ['Sassy Latte — Order Report', '', '', '', '', '', '', '']);
            fputcsv($handle, ['Generated:', now()->format('M d, Y H:i'), '', '', '', '', '', '']);
            fputcsv($handle, ['Total Orders:', $orders->count(), '', '', '', '', '', '']);
            fputcsv($handle, ['Total Revenue:', '$' . number_format($orders->where('status', 'completed')->sum('total_amount'), 2), '', '', '', '', '', '']);
            fputcsv($handle, []);

            // Column headers
            fputcsv($handle, [
                'Order #', 'Date', 'Customer', 'Type', 'Table',
                'Items', 'Amount', 'Payment Method', 'Payment Status', 'Order Status',
            ]);

            foreach ($orders as $order) {
                $items = $order->orderItems->map(fn($i) => ($i->product->name ?? 'Item') . ' x' . $i->quantity)->implode('; ');
                fputcsv($handle, [
                    $order->order_number,
                    $order->created_at->format('M d, Y H:i'),
                    $order->customer_name ?? ($order->user->name ?? 'Guest'),
                    ucfirst(str_replace('_', ' ', $order->order_type ?? 'dine_in')),
                    $order->table_number ?? '-',
                    $items,
                    '$' . number_format($order->total_amount, 2),
                    ucfirst($order->payment_method ?? 'cash'),
                    $order->status === 'completed' || $order->payment_status === 'paid' ? 'Paid' : 'Unpaid',
                    ucfirst($order->status),
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $newStatus = $request->status;
        $order->update([
            'status'         => $newStatus,
            'payment_status' => $newStatus === 'completed' ? 'paid' : $order->payment_status,
        ]);
        return redirect()->back()->with('success', 'Order status updated');
    }

    // Customers/Users management
    public function customers()
    {
        $users = User::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.customers', compact('users'));
    }

    public function showCustomer($id)
    {
        $user = User::with(['orders' => function ($q) {
            $q->with('orderItems.product')->orderBy('created_at', 'desc');
        }])->findOrFail($id);
        return view('admin.customer-view', compact('user'));
    }

    public function customerModal($id)
    {
        $user = User::with(['orders' => function ($q) {
            $q->orderBy('created_at', 'desc');
        }])->findOrFail($id);
        return view('admin.customer-modal', compact('user'));
    }

    // Categories management
    public function categories()
    {
        $categories = Category::withCount('products')->get();
        return view('admin.categories', compact('categories'));
    }

    public function createCategory(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        Category::create([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'status' => $request->status ?? 1,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Category created successfully!');
    }

    public function editCategory($id)
    {
        $category = Category::findOrFail($id);
        return response()->json($category);
    }

    public function updateCategory(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $category = Category::findOrFail($id);

        $imagePath = $category->image;
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($category->image && \Storage::disk('public')->exists($category->image)) {
                \Storage::disk('public')->delete($category->image);
            }
            $imagePath = $request->file('image')->store('categories', 'public');
        }

        $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'status' => $request->status ?? $category->status,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Category updated successfully!');
    }

    public function deleteCategory($id)
    {
        $category = Category::findOrFail($id);
        
        // Delete image if exists
        if ($category->image && \Storage::disk('public')->exists($category->image)) {
            \Storage::disk('public')->delete($category->image);
        }
        
        $category->delete();
        return redirect()->route('admin.categories')->with('success', 'Category deleted successfully!');
    }

    public function bulkDeleteProducts(Request $request)
    {
        if (session('admin_role') !== 'admin') abort(403);
        $ids = $request->input('ids', []);
        Product::whereIn('id', $ids)->update(['status' => 0]);
        return response()->json(['success' => true, 'deleted' => count($ids)]);
    }

    public function bulkStatusProducts(Request $request)
    {
        if (session('admin_role') !== 'admin') abort(403);
        $ids    = $request->input('ids', []);
        $status = (int) $request->input('status', 1);
        Product::whereIn('id', $ids)->update(['status' => $status]);
        return response()->json(['success' => true]);
    }

    // Toggle Product Status
    public function toggleProductStatus($id)
    {
        if (session('admin_role') !== 'admin') {
            abort(403, 'Access denied.');
        }

        $product = Product::findOrFail($id);
        $product->status = $product->status == 1 ? 0 : 1;
        $product->save();
        return redirect()->back()->with('success', 'Product status updated successfully!');
    }

    // Toggle Category Status
    public function toggleCategoryStatus($id)
    {
        $category = Category::findOrFail($id);
        $category->status = $category->status == 1 ? 0 : 1;
        $category->save();
        return redirect()->back()->with('success', 'Category status updated successfully!');
    }

    // Admin Authentication
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,staff'
        ]);

        // Find admin by email
        $admin = Admin::where('email', $request->email)->where('status', 1)->first();

        // Check if admin exists and password matches
        if ($admin && Hash::check($request->password, $admin->password)) {
            // Check if role matches
            if ($admin->role === $request->role) {
                // Store in role-specific session key so admin and staff can coexist
                $key = $admin->role === 'staff' ? 'staff_session' : 'admin_session';
                session([
                    $key => [
                        'id'     => $admin->id,
                        'name'   => $admin->name,
                        'email'  => $admin->email,
                        'role'   => $admin->role,
                        'avatar' => $admin->avatar,
                    ],
                    // Keep legacy keys for the current "active" context
                    'admin_id'     => $admin->id,
                    'admin_name'   => $admin->name,
                    'admin_email'  => $admin->email,
                    'admin_role'   => $admin->role,
                    'admin_avatar' => $admin->avatar,
                    'is_admin'     => $admin->role === 'admin',
                ]);

                return redirect()->route($admin->role === 'staff' ? 'staff.dashboard' : 'admin.dashboard')->with('success', 'Welcome back, ' . $admin->name . '!');
            } else {
                return back()->with('error', 'Invalid role selected.')->withInput($request->only('email'));
            }
        }

        return back()->with('error', 'Invalid email or password.')->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        $wasStaff = session('admin_role') === 'staff';

        if ($wasStaff) {
            session()->forget('staff_session');
        } else {
            session()->forget('admin_session');
        }

        // Clear legacy keys
        session()->forget(['admin_id', 'admin_name', 'admin_email', 'admin_role', 'is_admin', 'admin_avatar']);

        $route = $wasStaff ? 'staff.login' : 'admin.login';
        return redirect()->route($route)->with('success', 'You have been logged out successfully.');
    }

    public function switchLogin(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->where('status', 1)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            $key = $admin->role === 'staff' ? 'staff_session' : 'admin_session';
            session([
                $key => [
                    'id'     => $admin->id,
                    'name'   => $admin->name,
                    'email'  => $admin->email,
                    'role'   => $admin->role,
                    'avatar' => $admin->avatar,
                ],
                'admin_id'     => $admin->id,
                'admin_name'   => $admin->name,
                'admin_email'  => $admin->email,
                'admin_role'   => $admin->role,
                'admin_avatar' => $admin->avatar,
                'is_admin'     => $admin->role === 'admin',
            ]);

            return response()->json([
                'success'  => true,
                'redirect' => route($admin->role === 'staff' ? 'staff.dashboard' : 'admin.dashboard'),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Invalid email or password.',
        ], 401);
    }

    public function storeStaff(Request $request)
        {
            if (session('admin_role') !== 'admin') {
                return redirect()->back()->with('staff_error', 'Unauthorized action.');
            }

            $request->validate([
                'name'     => 'required|string|max:255',
                'email'    => 'required|email|unique:admins,email',
                'password' => 'required|string|min:8',
            ]);

            Admin::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'password' => Hash::make($request->password),
                'role'     => 'staff',
                'status'   => 1,
            ]);

            return redirect()->back()->with('staff_success', 'Staff "' . $request->name . '" added successfully!');
        }

    public function showReceipt($id)
    {
        $order = Order::with(['orderItems.product', 'user'])->findOrFail($id);
        return view('admin.receipt', compact('order'));
    }

    public function staffList()
    {
        if (session('admin_role') !== 'admin') {
            return redirect()->route('admin.dashboard');
        }
        $staff = Admin::where('status', 1)->orderBy('role')->orderBy('name')->get();
        return view('admin.staff', compact('staff'));
    }

    public function updateStaff(Request $request, $id)
    {
        if (session('admin_role') !== 'admin') {
            return redirect()->back()->with('error', 'Unauthorized.');
        }
        $request->validate([
            'name'   => 'required|string|max:255',
            'status' => 'required|in:0,1',
        ]);
        $member = Admin::findOrFail($id);
        $member->update([
            'name'   => $request->name,
            'phone'  => $request->phone,
            'status' => $request->status,
        ]);
        return redirect()->back()->with('success', 'Staff updated successfully.');
    }

    public function deleteStaff($id)
    {
        if (session('admin_role') !== 'admin') {
            return redirect()->back()->with('error', 'Unauthorized.');
        }
        if ($id == session('admin_id')) {
            return redirect()->back()->with('error', 'You cannot deactivate your own account.');
        }
        Admin::findOrFail($id)->update(['status' => 0]);
        return redirect()->back()->with('success', 'Staff member removed.');
    }
}

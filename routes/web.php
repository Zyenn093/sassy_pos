<?php

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function (Request $request) {
    $salesToday = Order::whereDate('created_at', today())->count();
    $revenue = Order::whereDate('created_at', today())->sum('total_amount');

    $query = Product::where('qty', '>', 0)
        ->where('status', 1)
        ->with('category');

    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }
    if ($request->filled('category')) {
        $query->where('cat_id', $request->category);
    }

    return view('home', [
        'salesToday' => $salesToday,
        'revenue' => $revenue,
        'products' => $query->paginate(20),
        'categories' => Category::where('status', 1)->get(),
    ]);
})->name('root');

Route::get('/home', fn () => redirect('/'))->name('home');

Route::view('/about', 'about')->name('about');
Route::get('/contact', fn () => view('contact'))->name('contact');

Route::post('/contact', function (Request $request) {
    if (!auth()->check()) {
        return redirect()->route('user.login')->with('error', 'Please login to send a message.');
    }

    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|max:150',
        'subject' => 'required|string|max:100',
        'message' => 'required|string|min:10|max:2000',
    ]);

    \App\Models\ContactMessage::create($validated);
    return back()->with('contact_success', 'Your message has been sent!');
})->middleware('auth')->name('contact.send');

Route::get('/api/products', function (Request $request) {
    $query = Product::where('status', 1)->where('qty', '>', 0)->with('category');
    if ($request->filled('search')) {
        $query->where('name', 'like', $request->search . '%');
    }
    if ($request->filled('category')) {
        $query->where('cat_id', $request->category);
    }
    return response()->json(['products' => $query->get()]);
});

Route::middleware('admin.only')->get('/api/admin/products', function (Request $request) {
    $query = Product::with('category');
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }
    if ($request->filled('cat_id')) {
        $query->where('cat_id', $request->cat_id);
    }
    return response()->json(['products' => $query->get()]);
});

Route::middleware('admin.only')->get('/api/admin/products/{id}', function ($id) {
    return response()->json(['product' => Product::with('category')->findOrFail($id)]);
});

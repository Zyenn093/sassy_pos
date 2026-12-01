<?php

use App\Http\Controllers\UserController;
use App\Models\Product;
use App\Models\ProductRating;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::post('/user/profile/update', [UserController::class, 'updateProfile'])->name('user.profile.update');
    Route::get('/my-orders', [UserController::class, 'myOrders'])->name('user.orders');
    Route::get('/my-orders/{id}', [UserController::class, 'trackOrder'])->name('user.orders.track');
    Route::get('/my-orders/{id}/receipt', [UserController::class, 'orderReceipt'])->name('user.orders.receipt');
});

Route::get('/cart', [UserController::class, 'showCart'])->name('cart.index');
Route::post('/cart/add', [UserController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [UserController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/remove', [UserController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/checkout', [UserController::class, 'checkout'])->middleware('auth')->name('cart.checkout');

Route::post('/cart/khqr/generate', function (Request $request) {
    try {
        $response = \Illuminate\Support\Facades\Http::withOptions(['verify' => false, 'timeout' => 15])
            ->post('http://127.0.0.1:5000/generate', $request->all());
        return response()->json($response->json(), $response->status());
    } catch (\Exception $exception) {
        return response()->json(['success' => false, 'message' => 'KHQR service unavailable'], 503);
    }
})->middleware('auth')->name('khqr.generate');

Route::post('/cart/khqr/check-by-id', function (Request $request) {
    try {
        $response = \Illuminate\Support\Facades\Http::withOptions(['verify' => false, 'timeout' => 15])
            ->post('http://127.0.0.1:5000/check-by-id', $request->all());
        return response()->json($response->json(), $response->status());
    } catch (\Exception $exception) {
        return response()->json(['success' => false, 'message' => 'KHQR service unavailable'], 503);
    }
})->middleware('auth')->name('khqr.check-by-id');

Route::post('/products/{id}/rate', function (Request $request, $id) {
    $stars = (int) $request->input('stars');
    if ($stars < 1 || $stars > 5) {
        return response()->json(['success' => false, 'message' => 'Invalid rating'], 422);
    }
    $product = Product::findOrFail($id);
    ProductRating::updateOrCreate(
        ['product_id' => $id, 'user_id' => auth()->id()],
        ['stars' => $stars]
    );
    $average = ProductRating::where('product_id', $id)->avg('stars');
    $count = ProductRating::where('product_id', $id)->count();
    $product->update(['rating' => round($average, 2), 'rating_count' => $count]);
    return response()->json(['success' => true, 'rating' => round($average, 2), 'rating_count' => $count]);
})->middleware('auth')->name('product.rate');

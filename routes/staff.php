<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::middleware('staff')->prefix('staff')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('staff.dashboard');
    Route::post('/profile/update', [AdminController::class, 'updateProfile'])->name('staff.profile.update');
    Route::get('/menu', [AdminController::class, 'menu'])->name('staff.menu');
    Route::get('/products', [AdminController::class, 'products'])->name('staff.products');
    Route::post('/products', [AdminController::class, 'createProduct'])->name('staff.products.store');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('staff.products.create');
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('staff.products.edit');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('staff.products.update');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('staff.products.destroy');
    Route::put('/products/{id}/toggle-status', [AdminController::class, 'toggleProductStatus'])->name('staff.products.toggle-status');
    Route::post('/products/bulk-delete', [AdminController::class, 'bulkDeleteProducts'])->name('staff.products.bulk-delete');
    Route::post('/products/bulk-status', [AdminController::class, 'bulkStatusProducts'])->name('staff.products.bulk-status');
    Route::get('/orders', [AdminController::class, 'orders'])->name('staff.orders');
    Route::get('/orders/export', [AdminController::class, 'exportOrders'])->name('staff.orders.export');
    Route::get('/orders/report', [AdminController::class, 'reportOrders'])->name('staff.orders.report');
    Route::get('/orders/{id}/receipt', [AdminController::class, 'showReceipt'])->name('staff.orders.receipt');
    Route::put('/orders/{id}', [AdminController::class, 'updateOrderStatus'])->name('staff.orders.update');
    Route::get('/customers', [AdminController::class, 'customers'])->name('staff.customers');
    Route::get('/customers/{id}', [AdminController::class, 'showCustomer'])->name('staff.customers.show');
    Route::get('/customers/{id}/modal', [AdminController::class, 'customerModal'])->name('staff.customers.modal');
    Route::post('/messages/mark-read', function () {
        \App\Models\ContactMessage::where('is_read', false)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    })->name('staff.messages.mark-read');
    Route::get('/categories', [AdminController::class, 'categories'])->name('staff.categories');
    Route::post('/categories', [AdminController::class, 'createCategory'])->name('staff.categories.store');
    Route::get('/categories/{id}/edit', [AdminController::class, 'editCategory'])->name('staff.categories.edit');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('staff.categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('staff.categories.destroy');
    Route::put('/categories/{id}/toggle-status', [AdminController::class, 'toggleCategoryStatus'])->name('staff.categories.toggle-status');
    Route::post('/logout', [AdminController::class, 'logout'])->name('staff.logout');
    Route::get('/logout', [AdminController::class, 'logout'])->name('staff.logout.get');
});

<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\POSController;
use Illuminate\Support\Facades\Route;

Route::middleware('admin.only')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/menu', [AdminController::class, 'menu'])->name('admin.menu');
    Route::post('/profile/update', [AdminController::class, 'updateProfile'])->name('admin.profile.update');

    Route::get('/products', [AdminController::class, 'products'])->name('admin.products');
    Route::post('/products', [AdminController::class, 'createProduct'])->name('admin.products.store');
    Route::get('/products/create', [AdminController::class, 'createProduct'])->name('admin.products.create');
    Route::get('/products/{id}/edit', [AdminController::class, 'editProduct'])->name('admin.products.edit');
    Route::put('/products/{id}', [AdminController::class, 'updateProduct'])->name('admin.products.update');
    Route::delete('/products/{id}', [AdminController::class, 'deleteProduct'])->name('admin.products.destroy');

    Route::put('/products/{id}/toggle-status', [AdminController::class, 'toggleProductStatus'])->name('admin.products.toggle-status');
    Route::post('/products/bulk-delete', [AdminController::class, 'bulkDeleteProducts'])->name('admin.products.bulk-delete');
    Route::post('/products/bulk-status', [AdminController::class, 'bulkStatusProducts'])->name('admin.products.bulk-status');

    Route::get('/categories', [AdminController::class, 'categories'])->name('admin.categories');
    Route::post('/categories', [AdminController::class, 'createCategory'])->name('admin.categories.store');
    Route::get('/categories/{id}/edit', [AdminController::class, 'editCategory'])->name('admin.categories.edit');
    Route::put('/categories/{id}', [AdminController::class, 'updateCategory'])->name('admin.categories.update');
    Route::delete('/categories/{id}', [AdminController::class, 'deleteCategory'])->name('admin.categories.destroy');
    Route::put('/categories/{id}/toggle-status', [AdminController::class, 'toggleCategoryStatus'])->name('admin.categories.toggle-status');

    Route::get('/orders', [AdminController::class, 'orders'])->name('admin.orders');
    Route::get('/orders/export', [AdminController::class, 'exportOrders'])->name('admin.orders.export');
    Route::get('/orders/report', [AdminController::class, 'reportOrders'])->name('admin.orders.report');
    Route::get('/orders/{id}/receipt', [AdminController::class, 'showReceipt'])->name('admin.orders.receipt');
    Route::put('/orders/{id}', [AdminController::class, 'updateOrderStatus'])->name('admin.orders.update');
    Route::post('/orders/{order}/refund', [POSController::class, 'refund'])->name('admin.orders.refund');

    Route::get('/customers', [AdminController::class, 'customers'])->name('admin.customers');
    Route::get('/customers/{id}', [AdminController::class, 'showCustomer'])->name('admin.customers.show');
    Route::get('/customers/{id}/modal', [AdminController::class, 'customerModal'])->name('admin.customers.modal');

    Route::get('/staff', [AdminController::class, 'staffList'])->name('admin.staff');
    Route::post('/staff', [AdminController::class, 'storeStaff'])->name('admin.staff.store');
    Route::put('/staff/{id}', [AdminController::class, 'updateStaff'])->name('admin.staff.update');
    Route::delete('/staff/{id}', [AdminController::class, 'deleteStaff'])->name('admin.staff.destroy');

    Route::post('/messages/mark-read', function () {
        \App\Models\ContactMessage::where('is_read', false)->update(['is_read' => true]);
        return response()->json(['success' => true]);
    })->name('admin.messages.mark-read');

    Route::get('/reports/sales', [POSController::class, 'report'])->name('admin.reports.sales');
});

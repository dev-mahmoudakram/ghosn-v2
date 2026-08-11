<?php

use App\Http\Controllers\CrmController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EntryController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\NurseryController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\SalesController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Dummy front-end routes
|--------------------------------------------------------------------------
| These wire up every screen from the export purely so the Blade/SCSS/JS
| structure can be clicked through end-to-end. Swap the controller bodies
| for real Eloquent-backed logic once the backend is ready — the view
| contracts (prop names) are documented at the top of each controller
| method / dummy data array.
*/

Route::get('/', DashboardController::class)->name('dashboard');

Route::prefix('nurseries')->name('nurseries.')->group(function () {
    Route::get('/', [NurseryController::class, 'index'])->name('index');
});

Route::prefix('inventory')->name('inventory.')->group(function () {
    Route::get('/', [InventoryController::class, 'index'])->name('index');
    Route::get('/create', [EntryController::class, 'createProduct'])->name('create'); // alias -> product entry form
});

Route::prefix('crm')->name('crm.')->group(function () {
    Route::get('/', [CrmController::class, 'index'])->name('index');
    Route::get('/{customer}', [CrmController::class, 'profile'])->name('profile');
});

Route::prefix('sales')->name('sales.')->group(function () {
    Route::get('/', [SalesController::class, 'index'])->name('index');
});

Route::prefix('procurement')->name('procurement.')->group(function () {
    Route::get('/', [ProcurementController::class, 'index'])->name('index');
});

// Every "Entry_*" screen from the export: create + store, grouped under /entries/{slug}
Route::prefix('entries')->name('entries.')->group(function () {
    Route::get('/product', [EntryController::class, 'createProduct'])->name('product.create');
    Route::post('/product', [EntryController::class, 'storeProduct'])->name('product.store');

    foreach (['nursery', 'supplier', 'purchase', 'purchase-invoice', 'delivery', 'sales-order', 'storefront'] as $slug) {
        Route::get("/{$slug}", fn () => app(EntryController::class)->createGeneric($slug))->name("{$slug}.create");
        Route::post("/{$slug}", fn (\Illuminate\Http\Request $request) => app(EntryController::class)->storeGeneric($slug, $request))->name("{$slug}.store");
    }
});

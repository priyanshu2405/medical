<?php

/*
|--------------------------------------------------------------------------
| Medical store website — Laravel
|--------------------------------------------------------------------------
| Public storefront (`/`) reads live data from the database when migrated
| (managed via `/admin`), or falls back automatically to App\Support\StoreDefaults
| on read-only hosts like Vercel.
|
| Default admin login after `php artisan migrate --seed`:
|   URL:      /admin
|   Email:    admin@arogyasevamedical.in
|   Password: Admin@12345  (change immediately in /admin/settings)
*/

use App\Http\Controllers\AdminController;
use App\Support\StoreResolver;
use Illuminate\Support\Facades\Route;

// Public storefront (no login required — UP FSDA compliant)
Route::get('/', function () {
    $store = StoreResolver::resolve();

    $categories = collect($store['medicines'])
        ->map(fn ($m) => $m[8] ?? 'General')
        ->unique()
        ->values()
        ->all();

    $inStockCount = collect($store['medicines'])->where(7, true)->count();

    return view('store', array_merge($store, [
        'categories'   => $categories,
        'inStockCount' => $inStockCount,
        'totalCount'   => count($store['medicines']),
    ]));
});

// Public downloadable stock report CSV (live from DB when configured)
Route::get('/stock-report.csv', [AdminController::class, 'exportCsv'])->name('stock.export');

// Store owner admin authentication
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Protected admin panel for store owner
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

    Route::get('/medicines', [AdminController::class, 'medicines'])->name('medicines');
    Route::post('/medicines', [AdminController::class, 'storeMedicine'])->name('medicines.store');
    Route::put('/medicines/{medicine}', [AdminController::class, 'updateMedicine'])->name('medicines.update');
    Route::patch('/medicines/{medicine}/toggle', [AdminController::class, 'toggleMedicine'])->name('medicines.toggle');
    Route::delete('/medicines/{medicine}', [AdminController::class, 'destroyMedicine'])->name('medicines.destroy');
    Route::post('/medicines/import', [AdminController::class, 'importCsv'])->name('medicines.import');

    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
});

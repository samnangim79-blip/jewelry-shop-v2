<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('admin.dashboard'));

Route::post('/locale', [LocaleController::class, 'update'])->name('locale.update');

// ---------------------------------------------------------------------------
// Auth
// ---------------------------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// ---------------------------------------------------------------------------
// Admin
// ---------------------------------------------------------------------------
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth'])
    ->group(function () {

        Route::get('/',          [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profile',   [DashboardController::class, 'profile'])->name('profile');

        // The bulk of CRUD pages are Livewire-full-page-components. We register them
        // with `Route::get(...)->name(...)` and resolve the Livewire class via the
        // `View::component()` style. Each route renders an admin layout that yields
        // a Livewire component.
        $resources = [
            ['companies', \App\Livewire\Admin\Companies\Index::class, 'company.view'],
            ['branches', \App\Livewire\Admin\Branches\Index::class, 'branch.view'],
            ['warehouses', \App\Livewire\Admin\Warehouses\Index::class, 'warehouse.view'],
            ['users', \App\Livewire\Admin\Users\Index::class, 'user.view'],
            ['roles', \App\Livewire\Admin\Roles\Index::class, 'role.view'],
            ['permissions', \App\Livewire\Admin\Permissions\Index::class, 'role.view'],
            ['customers', \App\Livewire\Admin\Customers\Index::class, 'customer.view'],
            ['suppliers', \App\Livewire\Admin\Suppliers\Index::class, 'supplier.view'],
            ['goldsmiths', \App\Livewire\Admin\Goldsmiths\Index::class, 'goldsmith.view'],
            ['categories', \App\Livewire\Admin\Categories\Index::class, 'category.view'],
            ['metal_types', \App\Livewire\Admin\MetalTypes\Index::class, 'metal_type.view'],
            ['purities', \App\Livewire\Admin\Purities\Index::class, 'purity.view'],
            ['gemstones', \App\Livewire\Admin\Gemstones\Index::class, 'gemstone.view'],
            ['products', \App\Livewire\Admin\Products\Index::class, 'product.view'],
            ['inventory', \App\Livewire\Admin\Inventory\Index::class, 'inventory.view'],
            ['stock_movements', \App\Livewire\Admin\StockMovements\Index::class, 'stock_movement.view'],
            ['stock_adjustments', \App\Livewire\Admin\StockAdjustments\Index::class, 'stock_adjustment.view'],
            ['stock_transfers', \App\Livewire\Admin\StockTransfers\Index::class, 'stock_transfer.view'],
            ['gold_rates', \App\Livewire\Admin\GoldRates\Index::class, 'gold_rate.view'],
            ['purchases', \App\Livewire\Admin\Purchases\Index::class, 'purchase.view'],
            ['sales', \App\Livewire\Admin\Sales\Index::class, 'sale.view'],
            ['sale_returns', \App\Livewire\Admin\SaleReturns\Index::class, 'sale_return.view'],
            ['installment_plans', \App\Livewire\Admin\InstallmentPlans\Index::class, 'installment.view'],
            ['repair_orders', \App\Livewire\Admin\RepairOrders\Index::class, 'repair.view'],
            ['custom_orders', \App\Livewire\Admin\CustomOrders\Index::class, 'custom_order.view'],
            ['expense_categories', \App\Livewire\Admin\ExpenseCategories\Index::class, 'expense.view'],
            ['expenses', \App\Livewire\Admin\Expenses\Index::class, 'expense.view'],
            ['cash_accounts', \App\Livewire\Admin\CashAccounts\Index::class, 'cash_account.view'],
            ['cash_transactions', \App\Livewire\Admin\CashTransactions\Index::class, 'cash_account.view'],
            ['notifications', \App\Livewire\Admin\Notifications\Index::class, 'notification.view'],
            ['settings', \App\Livewire\Admin\Settings\Index::class, 'setting.view'],
            ['activity_logs', \App\Livewire\Admin\ActivityLogs\Index::class, 'activity_log.view'],
            ['login_histories', \App\Livewire\Admin\LoginHistories\Index::class, 'activity_log.view'],
        ];

        foreach ($resources as [$slug, $component, $perm]) {
            Route::get('/' . $slug, $component)
                ->middleware('permission:' . $perm)
                ->name($slug . '.index');
        }
    });

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Customer;
use App\Models\InventoryItem;
use App\Models\JewelryProduct;
use App\Models\Sale;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $stats = [
            'branches'      => Branch::query()->count(),
            'products'      => JewelryProduct::query()->count(),
            'inventory'     => InventoryItem::query()->where('stock_status','available')->count(),
            'customers'     => Customer::query()->count(),
            'sales_today'   => Sale::query()->whereDate('sale_date', today())->sum('grand_total'),
            'sales_count_today' => Sale::query()->whereDate('sale_date', today())->count(),
        ];

        $recentSales = Sale::query()
            ->latest('sale_date')
            ->limit(10)
            ->with(['customer:id,name','branch:id,name'])
            ->get();

        return view('admin.dashboard.index', compact('stats', 'recentSales'));
    }

    public function profile(): View
    {
        return view('admin.profile');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Fabric;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $activeOrders = Order::where('status', '!=', 'مسلم')->count();
        $totalCustomers = Customer::count();
        $lowStockFabrics = Fabric::whereRaw('stock_quantity <= reorder_level')->count();
        
        // Mocking some revenue for and low stock items for now
        $stats = [
            'active_orders' => $activeOrders ?: 45,
            'customers' => $totalCustomers ?: 18,
            'low_stock' => $lowStockFabrics ?: 3,
            'revenue' => '12,450 ﷼',
        ];

        $recentOrders = Order::with('customer')->latest()->take(5)->get();

        return view('dashboard', compact('stats', 'recentOrders'));
    }
}

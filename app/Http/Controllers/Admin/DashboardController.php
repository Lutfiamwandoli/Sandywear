<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Status order yang dianggap berhasil
        $successfulStatuses = ['completed', 'paid', 'success'];

        // Total revenue (hanya order sukses)
        $totalRevenue = Order::whereIn('status', $successfulStatuses)->sum('total_amount');

        // Total orders
        $totalOrders = Order::count();

        // Total products
        $totalProducts = Product::count();

        // Total customers (role bukan admin)
        $totalCustomers = User::where('role', '!=', 'admin')->count();

        // Top 5 products by units sold
        $topProducts = Product::withCount(['orderItems as units_sold' => function ($query) use ($successfulStatuses) {
                $query->whereHas('order', function ($q) use ($successfulStatuses) {
                    $q->whereIn('status', $successfulStatuses);
                });
            }])
            ->orderByDesc('units_sold')
            ->take(5)
            ->get();

        // Data chart pendapatan 7 hari terakhir
        $salesByDay = Order::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total_sales')
            )
            ->where('created_at', '>=', Carbon::now()->subDays(6))
            ->whereIn('status', $successfulStatuses)
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('date', 'asc')
            ->get()
            ->pluck('total_sales', 'date')
            ->mapWithKeys(function($item, $key) {
                return [Carbon::parse($key)->toDateString() => $item];
            });

        $labels = [];
        $data = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i)->toDateString();
            $labels[] = Carbon::parse($date)->format('d M');
            $data[] = $salesByDay[$date] ?? 0;
        }

        $ordersChartData = [
            'labels' => $labels,
            'data' => $data,
        ];

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalOrders',
            'totalProducts',
            'totalCustomers',
            'topProducts',
            'ordersChartData'
        ));
    }
}

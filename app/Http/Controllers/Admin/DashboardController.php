<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalOrders = Order::count();
        $activeOrders = Order::whereNotIn('status', ['selesai'])->count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_price');
        $totalCustomers = User::where('role', 'pelanggan')->count();
        $pendingPayments = Order::where('payment_status', 'pending')->count();

        $statusCounts = Order::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $monthlyRows = Order::query()
            ->selectRaw("MONTH(created_at) as month_number, COUNT(*) as total_orders, SUM(CASE WHEN payment_status = 'paid' THEN total_price ELSE 0 END) as revenue")
            ->whereYear('created_at', now()->year)
            ->groupBy('month_number')
            ->orderBy('month_number')
            ->get()
            ->keyBy('month_number');

        $chart = [
            'labels' => collect(range(1, 12))->map(fn ($month) => \Carbon\Carbon::create(now()->year, $month, 1)->format('M'))->values(),
            'orders' => collect(range(1, 12))->map(fn ($month) => (int) ($monthlyRows[$month]->total_orders ?? 0))->values(),
            'revenue' => collect(range(1, 12))->map(fn ($month) => (float) ($monthlyRows[$month]->revenue ?? 0))->values(),
            'status' => collect(Order::STATUS_FLOW)->keys()->map(fn ($status) => (int) ($statusCounts[$status] ?? 0))->values(),
            'statusLabels' => collect(Order::STATUS_FLOW)->values(),
        ];

        $latestOrders = Order::with(['user', 'service', 'items.service'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'activeOrders',
            'totalRevenue',
            'totalCustomers',
            'pendingPayments',
            'latestOrders',
            'chart',
        ));
    }
}

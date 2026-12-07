<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        $totalOrders = $user->orders()->count();
        $activeOrders = $user->orders()->whereNotIn('status', ['selesai'])->count();
        $totalSpent = $user->orders()->where('payment_status', 'paid')->sum('total_price');
        $latestOrders = $user->orders()->with(['service', 'items.service'])->latest()->take(6)->get();
        $notifications = $user->orderNotifications()
            ->with('order.service')
            ->latest()
            ->take(6)
            ->get();
        $unreadNotifications = $user->orderNotifications()->unread()->count();

        $statusSummary = collect(Order::STATUS_FLOW)
            ->keys()
            ->mapWithKeys(fn ($status) => [$status => $user->orders()->where('status', $status)->count()]);

        return view('customer.dashboard', compact(
            'totalOrders',
            'activeOrders',
            'totalSpent',
            'latestOrders',
            'notifications',
            'unreadNotifications',
            'statusSummary',
        ));
    }
}

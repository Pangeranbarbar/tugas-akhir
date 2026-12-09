<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        if ($user->isPelanggan()) {
            $customer = $user->customer;
            $ordersQuery = Order::with(['items.service', 'statusLogs'])
                ->when($customer, fn ($q) => $q->where('customer_id', $customer->id))
                ->when(! $customer, fn ($q) => $q->whereRaw('1 = 0'));

            $totalOrders = (clone $ordersQuery)->count();
            $activeOrders = (clone $ordersQuery)->whereNotIn('status', ['selesai', 'dibatalkan'])->count();
            $readyOrders = (clone $ordersQuery)->where('status', 'siap_diambil')->count();
            $unpaidOrders = (clone $ordersQuery)->where('payment_status', 'belum_bayar')
                ->where('status', '!=', 'dibatalkan')->count();

            $recentOrders = (clone $ordersQuery)->latest()->take(10)->get();

            return view('dashboard.pelanggan', compact(
                'user',
                'customer',
                'totalOrders',
                'activeOrders',
                'readyOrders',
                'unpaidOrders',
                'recentOrders'
            ));
        }

        $today = now()->toDateString();
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();

        $ordersToday = Order::whereDate('order_date', $today)->count();
        $inProgressCount = Order::whereIn('status', ['antrian', 'dicuci', 'disetrika'])->count();
        $readyCount = Order::where('status', 'siap_diambil')->count();
        $revenueToday = Order::whereDate('order_date', $today)
            ->where('payment_status', 'lunas')
            ->where('status', '!=', 'dibatalkan')
            ->sum('total_amount');
        $revenueMonth = Order::whereBetween('order_date', [$monthStart, $monthEnd])
            ->where('payment_status', 'lunas')
            ->where('status', '!=', 'dibatalkan')
            ->sum('total_amount');
        $unpaidTotal = Order::where('payment_status', 'belum_bayar')
            ->where('status', '!=', 'dibatalkan')
            ->sum('total_amount');
        $totalCustomers = Customer::count();
        $activeServices = Service::where('is_active', true)->count();

        $statusCounts = Order::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $recentOrders = Order::with(['customer', 'cashier'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboard.staff', compact(
            'ordersToday',
            'inProgressCount',
            'readyCount',
            'revenueToday',
            'revenueMonth',
            'unpaidTotal',
            'totalCustomers',
            'activeServices',
            'statusCounts',
            'recentOrders'
        ));
    }
}

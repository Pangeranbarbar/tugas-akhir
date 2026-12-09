<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        [$startDate, $endDate, $paymentStatus, $paymentMethod, $orders, $summary] = $this->buildReportData($request);

        return view('reports.index', compact(
            'startDate',
            'endDate',
            'paymentStatus',
            'paymentMethod',
            'orders',
            'summary'
        ));
    }

    public function exportPdf(Request $request)
    {
        [$startDate, $endDate, $paymentStatus, $paymentMethod, $orders, $summary] = $this->buildReportData($request);

        $pdf = Pdf::loadView('reports.pdf', compact(
            'startDate',
            'endDate',
            'paymentStatus',
            'paymentMethod',
            'orders',
            'summary'
        ))->setPaper('a4', 'landscape');

        return $pdf->download("Laporan-Pendapatan-{$startDate}-sd-{$endDate}.pdf");
    }

    protected function buildReportData(Request $request): array
    {
        $startDate = $request->query('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', now()->toDateString());
        $paymentStatus = $request->query('payment_status', '');
        $paymentMethod = $request->query('payment_method', '');

        $query = Order::with(['customer', 'cashier', 'items.service'])
            ->whereBetween('order_date', [$startDate, $endDate])
            ->where('status', '!=', 'dibatalkan')
            ->when($paymentStatus !== '', fn ($q) => $q->where('payment_status', $paymentStatus))
            ->when($paymentMethod !== '', fn ($q) => $q->where('payment_method', $paymentMethod))
            ->orderBy('order_date')
            ->orderBy('id');

        $orders = $query->get();

        $summary = [
            'total_orders' => $orders->count(),
            'paid_orders' => $orders->where('payment_status', 'lunas')->count(),
            'unpaid_orders' => $orders->where('payment_status', 'belum_bayar')->count(),
            'total_revenue' => $orders->where('payment_status', 'lunas')->sum('total_amount'),
            'pending_revenue' => $orders->where('payment_status', 'belum_bayar')->sum('total_amount'),
            'total_discount' => $orders->sum('discount'),
        ];

        return [$startDate, $endDate, $paymentStatus, $paymentMethod, $orders, $summary];
    }
}

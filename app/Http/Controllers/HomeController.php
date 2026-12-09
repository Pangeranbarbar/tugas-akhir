<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Service;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $services = Service::where('is_active', true)->orderBy('name')->get();
        $trackedOrder = null;
        $invoiceCode = trim((string) $request->query('invoice', ''));

        if ($invoiceCode !== '') {
            $trackedOrder = Order::with(['customer', 'items.service', 'statusLogs'])
                ->where('invoice_code', $invoiceCode)
                ->first();
        }

        return view('home', compact('services', 'trackedOrder', 'invoiceCode'));
    }
}

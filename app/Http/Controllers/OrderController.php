<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use App\Models\Service;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');
        $paymentStatus = $request->query('payment_status', '');

        $orders = Order::with(['customer', 'cashier'])
            ->when($user->isPelanggan(), function ($query) use ($user) {
                $customerId = $user->customer?->id;
                if ($customerId) {
                    $query->where('customer_id', $customerId);
                } else {
                    $query->whereRaw('1 = 0');
                }
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_code', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%"));
                });
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($paymentStatus !== '', fn ($q) => $q->where('payment_status', $paymentStatus))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('orders.index', compact('orders', 'search', 'status', 'paymentStatus'));
    }

    public function create()
    {
        $customers = Customer::orderBy('name')->get();
        $services = Service::where('is_active', true)->orderBy('name')->get();

        return view('orders.create', compact('customers', 'services'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_mode' => ['required', 'in:existing,new'],
            'customer_id' => ['required_if:customer_mode,existing', 'nullable', 'exists:customers,id'],
            'new_customer_name' => ['required_if:customer_mode,new', 'nullable', 'string', 'max:255'],
            'new_customer_phone' => ['required_if:customer_mode,new', 'nullable', 'string', 'max:20'],
            'new_customer_address' => ['nullable', 'string', 'max:500'],
            'order_date' => ['required', 'date'],
            'payment_method' => ['required', 'in:tunai,transfer,qris'],
            'payment_status' => ['required', 'in:belum_bayar,lunas'],
            'discount' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.service_id' => ['required', 'exists:services,id'],
            'items.*.quantity' => ['required', 'numeric', 'min:0.1'],
        ], [
            'items.required' => 'Minimal harus ada 1 layanan cucian.',
            'items.*.service_id.required' => 'Pilih layanan pada setiap baris item.',
            'items.*.quantity.min' => 'Jumlah/berat minimal 0.1.',
            'customer_id.required_if' => 'Pilih pelanggan yang sudah terdaftar.',
            'new_customer_name.required_if' => 'Nama pelanggan baru wajib diisi.',
            'new_customer_phone.required_if' => 'Nomor HP pelanggan baru wajib diisi.',
        ]);

        $order = DB::transaction(function () use ($validated) {
            if ($validated['customer_mode'] === 'new') {
                $customer = Customer::create([
                    'name' => $validated['new_customer_name'],
                    'phone' => $validated['new_customer_phone'],
                    'address' => $validated['new_customer_address'] ?? null,
                ]);
            } else {
                $customer = Customer::findOrFail($validated['customer_id']);
            }

            $servicesMap = Service::whereIn('id', collect($validated['items'])->pluck('service_id'))
                ->get()
                ->keyBy('id');

            $subtotalSum = 0;
            $maxEstimatedDays = 1;
            $preparedItems = [];

            foreach ($validated['items'] as $row) {
                $service = $servicesMap->get($row['service_id']);
                $qty = (float) $row['quantity'];
                $subtotal = (int) round($service->price * $qty);
                $subtotalSum += $subtotal;
                $maxEstimatedDays = max($maxEstimatedDays, (int) $service->estimated_days);

                $preparedItems[] = [
                    'service_id' => $service->id,
                    'quantity' => $qty,
                    'price' => $service->price,
                    'subtotal' => $subtotal,
                ];
            }

            $discount = (int) ($validated['discount'] ?? 0);
            $totalAmount = max(0, $subtotalSum - $discount);
            $orderDate = \Carbon\Carbon::parse($validated['order_date']);

            $order = Order::create([
                'invoice_code' => Order::generateInvoiceCode(),
                'customer_id' => $customer->id,
                'cashier_id' => Auth::id(),
                'order_date' => $orderDate->toDateString(),
                'estimated_done_date' => $orderDate->copy()->addDays($maxEstimatedDays)->toDateString(),
                'status' => 'antrian',
                'payment_status' => $validated['payment_status'],
                'payment_method' => $validated['payment_method'],
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'paid_amount' => $validated['payment_status'] === 'lunas' ? $totalAmount : 0,
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($preparedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'service_id' => $item['service_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => 'antrian',
                'note' => 'Order dibuat oleh ' . Auth::user()->name,
                'updated_by' => Auth::id(),
            ]);

            return $order;
        });

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order cucian berhasil dibuat dengan kode nota ' . $order->invoice_code . '.');
    }

    public function show(Order $order)
    {
        $this->authorizeOrderAccess($order);
        $order->load(['customer', 'cashier', 'items.service', 'statusLogs.updater']);

        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => ['required', 'in:antrian,dicuci,disetrika,siap_diambil,selesai,dibatalkan'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $order->update(['status' => $validated['status']]);

            OrderStatusLog::create([
                'order_id' => $order->id,
                'status' => $validated['status'],
                'note' => $validated['note'] ?: ('Status diperbarui menjadi ' . (Order::STATUS_LABELS[$validated['status']] ?? $validated['status'])),
                'updated_by' => Auth::id(),
            ]);
        });

        return back()->with('success', 'Status proses cucian berhasil diperbarui.');
    }

    public function updatePayment(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'in:belum_bayar,lunas'],
            'payment_method' => ['required', 'in:tunai,transfer,qris'],
        ]);

        $order->update([
            'payment_status' => $validated['payment_status'],
            'payment_method' => $validated['payment_method'],
            'paid_amount' => $validated['payment_status'] === 'lunas' ? $order->total_amount : 0,
        ]);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    public function destroy(Order $order)
    {
        $invoice = $order->invoice_code;
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', "Order {$invoice} berhasil dihapus.");
    }

    public function printReceipt(Order $order)
    {
        $this->authorizeOrderAccess($order);
        $order->load(['customer', 'cashier', 'items.service']);

        return view('orders.receipt', compact('order'));
    }

    public function downloadReceiptPdf(Order $order)
    {
        $this->authorizeOrderAccess($order);
        $order->load(['customer', 'cashier', 'items.service']);

        $pdf = Pdf::loadView('orders.receipt-pdf', compact('order'))
            ->setPaper('a5', 'portrait');

        return $pdf->download('Nota-' . $order->invoice_code . '.pdf');
    }

    protected function authorizeOrderAccess(Order $order): void
    {
        $user = Auth::user();
        if ($user->isPelanggan()) {
            $customerId = $user->customer?->id;
            if (! $customerId || $order->customer_id !== $customerId) {
                abort(403, 'Anda tidak memiliki akses ke nota order ini.');
            }
        }
    }
}

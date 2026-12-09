<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $services = Service::when($search !== '', function ($query) use ($search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        })->orderBy('name')->paginate(10)->withQueryString();

        return view('services.index', compact('services', 'search'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'in:kg,pcs,meter'],
            'price' => ['required', 'integer', 'min:500'],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:30'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama layanan wajib diisi.',
            'unit.required' => 'Satuan wajib dipilih.',
            'price.required' => 'Harga layanan wajib diisi.',
            'price.min' => 'Harga minimal Rp 500.',
            'estimated_days.required' => 'Estimasi hari selesai wajib diisi.',
        ]);

        $validated['is_active'] = $request->boolean('is_active', true);

        Service::create($validated);

        return redirect()->route('services.index')
            ->with('success', 'Layanan laundry berhasil ditambahkan.');
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'in:kg,pcs,meter'],
            'price' => ['required', 'integer', 'min:500'],
            'estimated_days' => ['required', 'integer', 'min:1', 'max:30'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $service->update($validated);

        return redirect()->route('services.index')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }

    public function destroy(Service $service)
    {
        if ($service->orderItems()->exists()) {
            return back()->with('error', 'Layanan tidak dapat dihapus karena sudah digunakan pada transaksi order.');
        }

        $service->delete();

        return redirect()->route('services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }
}

@extends('layouts.app')

@section('title', 'Buat Order Baru')
@section('page_title', 'Buat Order Cucian Baru')

@section('content')
<form action="{{ route('orders.store') }}" method="POST" id="orderForm">
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card p-4 mb-4">
                <h6 class="fw-bold mb-3">1. Data Pelanggan</h6>
                <div class="btn-group mb-3" role="group">
                    <input type="radio" class="btn-check" name="customer_mode" id="modeExisting" value="existing" {{ old('customer_mode', 'existing') === 'existing' ? 'checked' : '' }}>
                    <label class="btn btn-outline-primary btn-sm" for="modeExisting">Pilih Pelanggan Terdaftar</label>

                    <input type="radio" class="btn-check" name="customer_mode" id="modeNew" value="new" {{ old('customer_mode') === 'new' ? 'checked' : '' }}>
                    <label class="btn btn-outline-primary btn-sm" for="modeNew">Pelanggan Baru (Walk-in)</label>
                </div>

                <div id="existingCustomerBox">
                    <label class="form-label small fw-semibold">Pelanggan</label>
                    <select name="customer_id" class="form-select">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }} ({{ $customer->phone }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div id="newCustomerBox" class="d-none">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nama Pelanggan</label>
                            <input type="text" name="new_customer_name" class="form-control" value="{{ old('new_customer_name') }}" placeholder="Nama lengkap">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Nomor HP</label>
                            <input type="text" name="new_customer_phone" class="form-control" value="{{ old('new_customer_phone') }}" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Alamat (Opsional)</label>
                            <input type="text" name="new_customer_address" class="form-control" value="{{ old('new_customer_address') }}" placeholder="Alamat pelanggan">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">2. Item Layanan Cucian</h6>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="addItemBtn">
                        <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered align-middle small" id="itemsTable">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 45%;">Layanan</th>
                                <th style="width: 20%;">Harga</th>
                                <th style="width: 15%;">Qty / Berat</th>
                                <th style="width: 15%;">Subtotal</th>
                                <th style="width: 5%;"></th>
                            </tr>
                        </thead>
                        <tbody id="itemsBody">
                            <!-- Baris item diisi via JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card p-4">
                <h6 class="fw-bold mb-3">3. Detail &amp; Pembayaran</h6>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Tanggal Order</label>
                    <input type="date" name="order_date" class="form-control" value="{{ old('order_date', now()->toDateString()) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Metode Pembayaran</label>
                    <select name="payment_method" class="form-select" required>
                        @foreach(\App\Models\Order::PAYMENT_METHOD_LABELS as $key => $label)
                            <option value="{{ $key }}" {{ old('payment_method', 'tunai') === $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Status Pembayaran</label>
                    <select name="payment_status" class="form-select" required>
                        <option value="belum_bayar" {{ old('payment_status') === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="lunas" {{ old('payment_status', 'lunas') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Diskon (Rp)</label>
                    <input type="number" name="discount" id="discountInput" class="form-control" min="0" value="{{ old('discount', 0) }}">
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Catatan</label>
                    <textarea name="notes" class="form-control" rows="2" placeholder="Catatan khusus cucian...">{{ old('notes') }}</textarea>
                </div>

                <hr>
                <div class="d-flex justify-content-between small mb-1">
                    <span class="text-muted">Subtotal</span>
                    <strong id="displaySubtotal">Rp 0</strong>
                </div>
                <div class="d-flex justify-content-between small mb-2">
                    <span class="text-muted">Diskon</span>
                    <strong class="text-danger" id="displayDiscount">- Rp 0</strong>
                </div>
                <div class="d-flex justify-content-between fs-5 fw-bold text-primary mb-3">
                    <span>Total Bayar</span>
                    <span id="displayTotal">Rp 0</span>
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan Order &amp; Buat Nota
                </button>
                <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary w-100 mt-2">Batal</a>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    const services = @json($services);
    let itemIndex = 0;

    function formatRupiah(num) {
        return 'Rp ' + Math.max(0, Math.round(num)).toLocaleString('id-ID');
    }

    function toggleCustomerMode() {
        const isNew = document.getElementById('modeNew').checked;
        document.getElementById('existingCustomerBox').classList.toggle('d-none', isNew);
        document.getElementById('newCustomerBox').classList.toggle('d-none', !isNew);
    }

    document.getElementById('modeExisting').addEventListener('change', toggleCustomerMode);
    document.getElementById('modeNew').addEventListener('change', toggleCustomerMode);
    toggleCustomerMode();

    function addItemRow(selectedServiceId = '', qty = 1) {
        const tbody = document.getElementById('itemsBody');
        const tr = document.createElement('tr');
        const idx = itemIndex++;

        let optionsHtml = '<option value="">-- Pilih Layanan --</option>';
        services.forEach(s => {
            const sel = String(s.id) === String(selectedServiceId) ? 'selected' : '';
            optionsHtml += `<option value="${s.id}" data-price="${s.price}" data-unit="${s.unit}" ${sel}>${s.name} (${s.unit})</option>`;
        });

        tr.innerHTML = `
            <td>
                <select name="items[${idx}][service_id]" class="form-select form-select-sm service-select" required>
                    ${optionsHtml}
                </select>
            </td>
            <td class="price-cell text-muted">Rp 0</td>
            <td>
                <input type="number" name="items[${idx}][quantity]" class="form-control form-control-sm qty-input" step="0.1" min="0.1" value="${qty}" required>
            </td>
            <td class="subtotal-cell fw-semibold">Rp 0</td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger remove-row"><i class="bi bi-trash"></i></button>
            </td>
        `;

        tbody.appendChild(tr);

        tr.querySelector('.service-select').addEventListener('change', recalculate);
        tr.querySelector('.qty-input').addEventListener('input', recalculate);
        tr.querySelector('.remove-row').addEventListener('click', function () {
            if (tbody.children.length > 1) {
                tr.remove();
                recalculate();
            }
        });

        recalculate();
    }

    function recalculate() {
        let subtotalSum = 0;
        document.querySelectorAll('#itemsBody tr').forEach(tr => {
            const select = tr.querySelector('.service-select');
            const selectedOption = select.options[select.selectedIndex];
            const price = selectedOption ? Number(selectedOption.dataset.price || 0) : 0;
            const unit = selectedOption ? (selectedOption.dataset.unit || '') : '';
            const qty = Number(tr.querySelector('.qty-input').value || 0);
            const rowSubtotal = Math.round(price * qty);

            tr.querySelector('.price-cell').textContent = price > 0 ? `${formatRupiah(price)} / ${unit}` : 'Rp 0';
            tr.querySelector('.subtotal-cell').textContent = formatRupiah(rowSubtotal);
            subtotalSum += rowSubtotal;
        });

        const discount = Number(document.getElementById('discountInput').value || 0);
        const total = Math.max(0, subtotalSum - discount);

        document.getElementById('displaySubtotal').textContent = formatRupiah(subtotalSum);
        document.getElementById('displayDiscount').textContent = '- ' + formatRupiah(discount);
        document.getElementById('displayTotal').textContent = formatRupiah(total);
    }

    document.getElementById('addItemBtn').addEventListener('click', () => addItemRow());
    document.getElementById('discountInput').addEventListener('input', recalculate);

    // Tambah 1 baris awal secara otomatis
    addItemRow();
</script>
@endpush

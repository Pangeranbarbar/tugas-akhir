<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusLog;
use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Administrator Laundry',
            'email' => 'admin@laundry.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'address' => 'Jl. Surya Kencana No. 10, Pamulang',
        ]);

        $kasir = User::create([
            'name' => 'Siti Rahmawati (Kasir)',
            'email' => 'kasir@laundry.test',
            'password' => Hash::make('password123'),
            'role' => 'kasir',
            'phone' => '081298765432',
            'address' => 'Jl. Pajajaran No. 25, Pamulang',
        ]);

        $pelangganUser1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'pelanggan@laundry.test',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
            'phone' => '085611223344',
            'address' => 'Perumahan Pamulang Permai Blok A2 No. 5',
        ]);

        $pelangganUser2 = User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@laundry.test',
            'password' => Hash::make('password123'),
            'role' => 'pelanggan',
            'phone' => '085744556677',
            'address' => 'Jl. Siliwangi No. 88, Tangerang Selatan',
        ]);

        $customer1 = Customer::create([
            'user_id' => $pelangganUser1->id,
            'name' => $pelangganUser1->name,
            'phone' => $pelangganUser1->phone,
            'address' => $pelangganUser1->address,
            'notes' => 'Pelanggan tetap, minta pewangi lavender.',
        ]);

        $customer2 = Customer::create([
            'user_id' => $pelangganUser2->id,
            'name' => $pelangganUser2->name,
            'phone' => $pelangganUser2->phone,
            'address' => $pelangganUser2->address,
            'notes' => 'Pisahkan pakaian putih.',
        ]);

        $customer3 = Customer::create([
            'name' => 'Andi Wijaya',
            'phone' => '081355667788',
            'address' => 'Jl. Raya Puspitek No. 14',
            'notes' => 'Pelanggan walk-in.',
        ]);

        $customer4 = Customer::create([
            'name' => 'Rina Kartika',
            'phone' => '087899001122',
            'address' => 'Komplek Villa Dago Tol Blok C3',
        ]);

        $services = [
            [
                'name' => 'Cuci Komplit Reguler',
                'unit' => 'kg',
                'price' => 7000,
                'estimated_days' => 2,
                'description' => 'Cuci bersih, pengeringan, setrika uap, dan lipat rapi.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Komplit Express (1 Hari)',
                'unit' => 'kg',
                'price' => 12000,
                'estimated_days' => 1,
                'description' => 'Layanan kilat selesai dalam 24 jam termasuk setrika & parfum.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Kering Lipat',
                'unit' => 'kg',
                'price' => 5000,
                'estimated_days' => 2,
                'description' => 'Cuci bersih dan pengeringan tanpa setrika, langsung lipat rapi.',
                'is_active' => true,
            ],
            [
                'name' => 'Setrika Uap Saja',
                'unit' => 'kg',
                'price' => 4500,
                'estimated_days' => 1,
                'description' => 'Setrika uap anti kusut dengan pewangi pilihan.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Bed Cover / Selimut Tebal',
                'unit' => 'pcs',
                'price' => 25000,
                'estimated_days' => 3,
                'description' => 'Pencucian khusus bed cover ukuran queen/king dengan pengeringan higienis.',
                'is_active' => true,
            ],
            [
                'name' => 'Cuci Sepatu / Sneakers',
                'unit' => 'pcs',
                'price' => 30000,
                'estimated_days' => 3,
                'description' => 'Deep clean sepatu kanvas/kulit sintetis.',
                'is_active' => true,
            ],
        ];

        $serviceModels = [];
        foreach ($services as $svc) {
            $serviceModels[] = Service::create($svc);
        }

        $sampleOrders = [
            [
                'invoice_code' => 'LND-' . now()->subDays(4)->format('Ymd') . '-001',
                'customer' => $customer1,
                'order_date' => now()->subDays(4)->toDateString(),
                'estimated_done_date' => now()->subDays(2)->toDateString(),
                'status' => 'selesai',
                'payment_status' => 'lunas',
                'payment_method' => 'tunai',
                'discount' => 0,
                'notes' => 'Sudah diambil pelanggan.',
                'items' => [
                    ['service' => $serviceModels[0], 'quantity' => 4.5],
                    ['service' => $serviceModels[4], 'quantity' => 1],
                ],
                'logs' => [
                    ['status' => 'antrian', 'note' => 'Order diterima oleh kasir'],
                    ['status' => 'dicuci', 'note' => 'Proses pencucian dimulai'],
                    ['status' => 'disetrika', 'note' => 'Sedang disetrika uap'],
                    ['status' => 'siap_diambil', 'note' => 'Sudah rapi dan siap diambil'],
                    ['status' => 'selesai', 'note' => 'Cucian telah diambil pelanggan'],
                ],
            ],
            [
                'invoice_code' => 'LND-' . now()->subDays(2)->format('Ymd') . '-001',
                'customer' => $customer2,
                'order_date' => now()->subDays(2)->toDateString(),
                'estimated_done_date' => now()->toDateString(),
                'status' => 'siap_diambil',
                'payment_status' => 'lunas',
                'payment_method' => 'qris',
                'discount' => 2000,
                'notes' => 'Diskon pelanggan member.',
                'items' => [
                    ['service' => $serviceModels[1], 'quantity' => 3],
                ],
                'logs' => [
                    ['status' => 'antrian', 'note' => 'Order diterima oleh kasir'],
                    ['status' => 'dicuci', 'note' => 'Sedang dicuci terpisah'],
                    ['status' => 'disetrika', 'note' => 'Proses setrika & packing'],
                    ['status' => 'siap_diambil', 'note' => 'Cucian siap diambil di konter'],
                ],
            ],
            [
                'invoice_code' => 'LND-' . now()->subDay()->format('Ymd') . '-001',
                'customer' => $customer3,
                'order_date' => now()->subDay()->toDateString(),
                'estimated_done_date' => now()->addDay()->toDateString(),
                'status' => 'disetrika',
                'payment_status' => 'belum_bayar',
                'payment_method' => 'tunai',
                'discount' => 0,
                'notes' => 'Bayar saat pengambilan.',
                'items' => [
                    ['service' => $serviceModels[0], 'quantity' => 5],
                    ['service' => $serviceModels[5], 'quantity' => 1],
                ],
                'logs' => [
                    ['status' => 'antrian', 'note' => 'Order masuk antrian'],
                    ['status' => 'dicuci', 'note' => 'Sedang dalam proses pencucian'],
                    ['status' => 'disetrika', 'note' => 'Selesai dikeringkan, lanjut setrika'],
                ],
            ],
            [
                'invoice_code' => 'LND-' . now()->format('Ymd') . '-001',
                'customer' => $customer1,
                'order_date' => now()->toDateString(),
                'estimated_done_date' => now()->addDays(2)->toDateString(),
                'status' => 'dicuci',
                'payment_status' => 'lunas',
                'payment_method' => 'transfer',
                'discount' => 0,
                'notes' => 'Jangan pakai pemutih.',
                'items' => [
                    ['service' => $serviceModels[2], 'quantity' => 6],
                ],
                'logs' => [
                    ['status' => 'antrian', 'note' => 'Order diterima kasir'],
                    ['status' => 'dicuci', 'note' => 'Sedang dicuci mesin 2'],
                ],
            ],
            [
                'invoice_code' => 'LND-' . now()->format('Ymd') . '-002',
                'customer' => $customer4,
                'order_date' => now()->toDateString(),
                'estimated_done_date' => now()->addDay()->toDateString(),
                'status' => 'antrian',
                'payment_status' => 'belum_bayar',
                'payment_method' => 'tunai',
                'discount' => 0,
                'notes' => null,
                'items' => [
                    ['service' => $serviceModels[3], 'quantity' => 4],
                ],
                'logs' => [
                    ['status' => 'antrian', 'note' => 'Menunggu giliran setrika'],
                ],
            ],
        ];

        foreach ($sampleOrders as $data) {
            $subtotalSum = 0;
            foreach ($data['items'] as $item) {
                $subtotalSum += (int) round($item['service']->price * $item['quantity']);
            }
            $totalAmount = max(0, $subtotalSum - $data['discount']);

            $order = Order::create([
                'invoice_code' => $data['invoice_code'],
                'customer_id' => $data['customer']->id,
                'cashier_id' => $kasir->id,
                'order_date' => $data['order_date'],
                'estimated_done_date' => $data['estimated_done_date'],
                'status' => $data['status'],
                'payment_status' => $data['payment_status'],
                'payment_method' => $data['payment_method'],
                'discount' => $data['discount'],
                'total_amount' => $totalAmount,
                'paid_amount' => $data['payment_status'] === 'lunas' ? $totalAmount : 0,
                'notes' => $data['notes'],
            ]);

            foreach ($data['items'] as $item) {
                $subtotal = (int) round($item['service']->price * $item['quantity']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'service_id' => $item['service']->id,
                    'quantity' => $item['quantity'],
                    'price' => $item['service']->price,
                    'subtotal' => $subtotal,
                ]);
            }

            foreach ($data['logs'] as $log) {
                OrderStatusLog::create([
                    'order_id' => $order->id,
                    'status' => $log['status'],
                    'note' => $log['note'],
                    'updated_by' => $kasir->id,
                ]);
            }
        }
    }
}

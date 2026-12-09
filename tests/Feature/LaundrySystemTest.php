<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundrySystemTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_home_and_invoice_tracking(): void
    {
        $order = Order::first();

        $response = $this->get('/?invoice=' . $order->invoice_code);
        $response->assertStatus(200);
        $response->assertSee($order->invoice_code);
        $response->assertSee($order->customer->name);
    }

    public function test_customer_registration_creates_user_and_customer_profile(): void
    {
        $response = $this->post('/register', [
            'name' => 'Pelanggan Baru Test',
            'email' => 'baru@laundry.test',
            'phone' => '081234560000',
            'address' => 'Jl. Test No. 1',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'baru@laundry.test',
            'role' => 'pelanggan',
        ]);
        $this->assertDatabaseHas('customers', [
            'name' => 'Pelanggan Baru Test',
            'phone' => '081234560000',
        ]);
    }

    public function test_role_based_access_control(): void
    {
        $admin = User::where('role', 'admin')->first();
        $kasir = User::where('role', 'kasir')->first();
        $pelanggan = User::where('role', 'pelanggan')->first();

        $this->actingAs($pelanggan)->get('/services')->assertStatus(403);
        $this->actingAs($pelanggan)->get('/customers')->assertStatus(403);
        $this->actingAs($pelanggan)->get('/reports')->assertStatus(403);

        $this->actingAs($kasir)->get('/services')->assertStatus(403);
        $this->actingAs($kasir)->get('/users')->assertStatus(403);
        $this->actingAs($kasir)->get('/customers')->assertStatus(200);
        $this->actingAs($kasir)->get('/reports')->assertStatus(200);

        $this->actingAs($admin)->get('/services')->assertStatus(200);
        $this->actingAs($admin)->get('/users')->assertStatus(200);
    }

    public function test_kasir_can_create_order_update_status_and_download_pdf(): void
    {
        $kasir = User::where('role', 'kasir')->first();
        $customer = Customer::first();
        $service = Service::first();

        $createResponse = $this->actingAs($kasir)->post('/orders', [
            'customer_mode' => 'existing',
            'customer_id' => $customer->id,
            'order_date' => now()->toDateString(),
            'payment_method' => 'qris',
            'payment_status' => 'lunas',
            'discount' => 1000,
            'notes' => 'Test order',
            'items' => [
                [
                    'service_id' => $service->id,
                    'quantity' => 3,
                ],
            ],
        ]);

        $order = Order::latest('id')->first();
        $createResponse->assertRedirect(route('orders.show', $order));
        $this->assertEquals(($service->price * 3) - 1000, $order->total_amount);

        $this->actingAs($kasir)->patch(route('orders.update-status', $order), [
            'status' => 'dicuci',
            'note' => 'Masuk mesin cuci 1',
        ])->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'status' => 'dicuci',
        ]);
        $this->assertDatabaseHas('order_status_logs', [
            'order_id' => $order->id,
            'status' => 'dicuci',
            'note' => 'Masuk mesin cuci 1',
        ]);

        $this->actingAs($kasir)->get(route('orders.receipt', $order))->assertStatus(200);
        $pdfResponse = $this->actingAs($kasir)->get(route('orders.receipt-pdf', $order));
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertHeader('content-type', 'application/pdf');
    }

    public function test_report_page_and_pdf_export(): void
    {
        $admin = User::where('role', 'admin')->first();

        $this->actingAs($admin)->get('/reports')->assertStatus(200);
        $pdfResponse = $this->actingAs($admin)->get('/reports/pdf');
        $pdfResponse->assertStatus(200);
        $pdfResponse->assertHeader('content-type', 'application/pdf');
    }
}

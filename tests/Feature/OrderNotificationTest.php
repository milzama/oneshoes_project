<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\OrderNotification;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_gets_notification_when_admin_changes_order_status(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $service = Service::create([
            'name' => 'Deep Clean Sneakers',
            'description' => 'Cuci sepatu menyeluruh.',
            'price' => 45000,
        ]);
        $order = Order::create([
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'order_code' => 'OSC-TEST-0001',
            'status' => 'diterima',
            'total_price' => 45000,
            'payment_status' => 'paid',
        ]);

        $this->actingAs($admin)
            ->put(route('admin.orders.update', $order), [
                'status' => 'cuci',
                'payment_status' => 'paid',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('order_notifications', [
            'user_id' => $customer->id,
            'order_id' => $order->id,
            'status' => 'cuci',
            'title' => 'Sepatu sedang dicuci',
        ]);

        $this->actingAs($customer)
            ->get(route('customer.dashboard'))
            ->assertOk()
            ->assertSee('Sepatu sedang dicuci')
            ->assertSee('1 baru');
    }

    public function test_customer_can_mark_notification_as_read(): void
    {
        $customer = User::factory()->create(['role' => 'pelanggan']);
        $service = Service::create([
            'name' => 'Express Clean',
            'description' => 'Cuci cepat.',
            'price' => 35000,
        ]);
        $order = Order::create([
            'user_id' => $customer->id,
            'service_id' => $service->id,
            'order_code' => 'OSC-TEST-0002',
            'status' => 'pengeringan',
            'total_price' => 35000,
            'payment_status' => 'paid',
        ]);
        $notification = OrderNotification::create([
            'user_id' => $customer->id,
            'order_id' => $order->id,
            'status' => 'pengeringan',
            'title' => 'Masuk tahap pengeringan',
            'message' => 'Pesanan sedang dikeringkan.',
        ]);

        $this->actingAs($customer)
            ->post(route('customer.notifications.read', $notification))
            ->assertRedirect(route('customer.orders.show', $order));

        $this->assertNotNull($notification->refresh()->read_at);
    }
}

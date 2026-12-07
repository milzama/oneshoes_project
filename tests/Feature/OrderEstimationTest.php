<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class OrderEstimationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_service_estimated_days(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $service = Service::create([
            'name' => 'Deep Clean Sneakers',
            'description' => 'Cuci sepatu menyeluruh.',
            'price' => 45000,
            'estimated_days' => 3,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.services.update', $service), [
                'name' => 'Deep Clean Sneakers',
                'description' => 'Cuci sepatu menyeluruh.',
                'price' => 45000,
                'estimated_days' => 4,
            ])
            ->assertRedirect();

        $this->assertSame(4, $service->refresh()->estimated_days);
    }

    public function test_customer_order_stores_estimated_completion_date_from_service(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-05-09 10:00:00'));

        $customer = User::factory()->create(['role' => 'pelanggan']);
        $service = Service::create([
            'name' => 'Express Clean',
            'description' => 'Cuci cepat.',
            'price' => 35000,
            'estimated_days' => 1,
        ]);

        $this->actingAs($customer)
            ->post(route('customer.orders.store'), [
                'service_id' => $service->id,
                'quantity' => 2,
                'shoe_description' => 'Sepatu sneakers harian.',
                'delivery_method' => 'drop_point',
            ])
            ->assertRedirect();

        $order = Order::firstOrFail();

        $this->assertTrue($order->estimated_completion_at->isSameDay(Carbon::parse('2026-05-10')));

        Carbon::setTestNow();
    }
}

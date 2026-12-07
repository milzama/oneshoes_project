<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->restrictOnDelete();
            $table->string('service_name');
            $table->unsignedInteger('quantity')->default(1);
            $table->decimal('unit_price', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->unsignedSmallInteger('estimated_days')->default(3);
            $table->timestamps();
        });

        $orders = DB::table('orders')
            ->join('services', 'orders.service_id', '=', 'services.id')
            ->select([
                'orders.id as order_id',
                'orders.service_id',
                'orders.quantity',
                'orders.created_at',
                'orders.updated_at',
                'services.name as service_name',
                'services.price',
                'services.estimated_days',
            ])
            ->orderBy('orders.id')
            ->get();

        foreach ($orders as $order) {
            DB::table('order_items')->insert([
                'order_id' => $order->order_id,
                'service_id' => $order->service_id,
                'service_name' => $order->service_name,
                'quantity' => $order->quantity,
                'unit_price' => $order->price,
                'subtotal' => (float) $order->price * (int) $order->quantity,
                'estimated_days' => $order->estimated_days ?? 3,
                'created_at' => $order->created_at,
                'updated_at' => $order->updated_at,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};

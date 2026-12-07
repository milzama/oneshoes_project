<?php

use App\Models\Order;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->enum('delivery_method', ['pickup', 'drop_point'])->default('drop_point')->after('shoe_photo');
            $table->text('pickup_address')->nullable()->after('delivery_method');
            $table->string('pickup_location_url')->nullable()->after('pickup_address');
            $table->string('drop_point_name')->nullable()->after('pickup_location_url');
            $table->text('drop_point_address')->nullable()->after('drop_point_name');
        });

        DB::table('orders')->whereNull('drop_point_name')->update([
            'drop_point_name' => Order::DROP_POINT_NAME,
            'drop_point_address' => Order::DROP_POINT_ADDRESS,
        ]);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'delivery_method',
                'pickup_address',
                'pickup_location_url',
                'drop_point_name',
                'drop_point_address',
            ]);
        });
    }
};

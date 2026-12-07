<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->unsignedSmallInteger('estimated_days')->default(3)->after('price');
        });

        DB::table('services')->where('name', 'like', '%Express%')->update(['estimated_days' => 1]);
        DB::table('services')->where('name', 'like', '%Fast%')->update(['estimated_days' => 1]);
        DB::table('services')->where('name', 'like', '%Premium%')->update(['estimated_days' => 2]);
        DB::table('services')->where('name', 'like', '%Whitening%')->update(['estimated_days' => 2]);
        DB::table('services')->where('name', 'like', '%Deep%')->update(['estimated_days' => 3]);

        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('estimated_completion_at')->nullable()->after('payment_status');
        });

        $estimatedDays = DB::table('services')->pluck('estimated_days', 'id');

        DB::table('orders')
            ->select(['id', 'service_id', 'created_at'])
            ->orderBy('id')
            ->get()
            ->each(function (object $order) use ($estimatedDays): void {
                $days = (int) ($estimatedDays[$order->service_id] ?? 3);
                $baseDate = $order->created_at ? Carbon::parse($order->created_at) : now();

                DB::table('orders')
                    ->where('id', $order->id)
                    ->update(['estimated_completion_at' => $baseDate->copy()->addDays(max(1, $days))]);
            });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('estimated_completion_at');
        });

        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn('estimated_days');
        });
    }
};

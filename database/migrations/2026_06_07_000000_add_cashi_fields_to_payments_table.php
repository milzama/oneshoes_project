<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->decimal('amount', 12, 2)->nullable()->after('transaction_id');
            $table->text('qr_url')->nullable()->after('status');
            $table->string('checkout_url')->nullable()->after('qr_url');
            $table->timestamp('expires_at')->nullable()->after('checkout_url');
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'amount',
                'qr_url',
                'checkout_url',
                'expires_at',
            ]);
        });
    }
};

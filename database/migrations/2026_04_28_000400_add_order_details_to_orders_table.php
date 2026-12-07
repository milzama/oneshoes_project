<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->unsignedInteger('quantity')->default(1)->after('service_id');
            $table->text('shoe_description')->nullable()->after('quantity');
            $table->string('shoe_photo')->nullable()->after('shoe_description');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['quantity', 'shoe_description', 'shoe_photo']);
        });
    }
};

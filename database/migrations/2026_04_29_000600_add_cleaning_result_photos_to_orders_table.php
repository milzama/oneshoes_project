<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('before_clean_photo')->nullable()->after('shoe_photo');
            $table->string('after_clean_photo')->nullable()->after('before_clean_photo');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['before_clean_photo', 'after_clean_photo']);
        });
    }
};

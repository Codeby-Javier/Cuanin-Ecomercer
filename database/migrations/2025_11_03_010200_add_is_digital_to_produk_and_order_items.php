<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('produk', function (Blueprint $table) {
            $table->boolean('is_digital')->default(false)->after('stok');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('digital_platform')->nullable()->after('ekspedisi');
            $table->string('digital_account')->nullable()->after('digital_platform');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['digital_platform','digital_account']);
        });

        Schema::table('produk', function (Blueprint $table) {
            $table->dropColumn('is_digital');
        });
    }
};



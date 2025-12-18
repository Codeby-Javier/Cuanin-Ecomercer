<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('full_name')->nullable();
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            // seller settings
            $table->string('seller_expedition')->nullable();
            $table->string('seller_bank')->nullable();
            $table->string('seller_store_address')->nullable();
            $table->string('seller_ewallet')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['full_name','phone','address','seller_expedition','seller_bank','seller_store_address','seller_ewallet']);
        });
    }
};



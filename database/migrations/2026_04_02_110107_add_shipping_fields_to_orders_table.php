<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('city')->nullable()->after('shipping_address');
            $table->string('province')->nullable()->after('city');
            $table->decimal('shipping_cost', 10, 2)->nullable()->after('total_amount');
            $table->decimal('total_with_shipping', 10, 2)->nullable()->after('shipping_cost');
            $table->string('shipping_service')->nullable()->after('total_with_shipping'); // misal: JNT Regular
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['city', 'province', 'shipping_cost', 'total_with_shipping', 'shipping_service']);
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->string('order_number')->nullable()->after('type');
            $table->string('customer_name')->nullable()->after('order_number');
            $table->string('customer_phone')->nullable()->after('customer_name');
            $table->integer('items_count')->default(1)->after('customer_phone');
            $table->decimal('amount', 10, 2)->default(0.00)->after('items_count');
            $table->string('payment_method')->nullable()->default('COD')->after('amount');
        });
    }

    public function down(): void
    {
        Schema::table('notifications', function (Blueprint $table) {
            $table->dropColumn(['order_number', 'customer_name', 'customer_phone', 'items_count', 'amount', 'payment_method']);
        });
    }
};

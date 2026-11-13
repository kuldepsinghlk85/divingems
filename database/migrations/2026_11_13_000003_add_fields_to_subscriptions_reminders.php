<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subscriptions_reminders', function (Blueprint $table) {
            $table->string('customer_name_hindi')->nullable()->after('customer_name');
            $table->string('location')->nullable()->after('phone');
            $table->string('plan_name')->nullable()->after('reminder_type');
            $table->decimal('amount', 10, 2)->default(0.00)->after('frequency');
        });
    }

    public function down(): void
    {
        Schema::table('subscriptions_reminders', function (Blueprint $table) {
            $table->dropColumn(['customer_name_hindi', 'location', 'plan_name', 'amount']);
        });
    }
};

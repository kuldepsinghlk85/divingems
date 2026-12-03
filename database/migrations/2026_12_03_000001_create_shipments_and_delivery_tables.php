<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->string('type', 20)->default('forward'); // forward, return
            $table->string('provider', 30)->default('shiprocket'); // shiprocket, manual
            $table->string('shiprocket_order_id', 64)->nullable()->index();
            $table->string('shiprocket_shipment_id', 64)->nullable()->index();
            $table->string('channel_id', 64)->nullable();
            $table->string('pickup_location', 120)->nullable();
            $table->string('awb_code', 100)->nullable()->index();
            $table->unsignedInteger('courier_company_id')->nullable();
            $table->string('courier_name', 120)->nullable();
            $table->string('shipment_status', 60)->default('NEW');
            $table->integer('shipment_status_id')->nullable();
            $table->dateTime('pickup_scheduled_date')->nullable();
            $table->string('pickup_token_number', 150)->nullable();
            $table->string('etd', 100)->nullable();
            $table->dateTime('delivered_at')->nullable();
            $table->decimal('weight', 8, 3)->default(0.500);
            $table->decimal('length', 8, 2)->default(15.00);
            $table->decimal('breadth', 8, 2)->default(12.00);
            $table->decimal('height', 8, 2)->default(8.00);
            $table->decimal('shipping_charges', 10, 2)->default(0);
            $table->decimal('cod_charges', 10, 2)->default(0);
            $table->text('label_url')->nullable();
            $table->text('manifest_url')->nullable();
            $table->text('invoice_url')->nullable();
            $table->text('track_url')->nullable();
            $table->string('routing_code', 100)->nullable();
            $table->json('tracking_scans')->nullable();
            $table->json('last_api_payload')->nullable();
            $table->dateTime('last_synced_at')->nullable();
            $table->timestamps();
        });

        Schema::create('delivery_webhook_logs', function (Blueprint $table) {
            $table->id();
            $table->string('event_type', 100)->nullable();
            $table->string('awb_code', 100)->nullable()->index();
            $table->string('shiprocket_order_id', 64)->nullable();
            $table->string('status', 80)->nullable();
            $table->json('payload')->nullable();
            $table->boolean('processed')->default(false);
            $table->text('error_message')->nullable();
            $table->timestamps();
        });

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'courier_name')) {
                $table->string('courier_name', 120)->nullable()->after('tracking_reference');
            }
            if (!Schema::hasColumn('orders', 'awb_code')) {
                $table->string('awb_code', 100)->nullable()->after('courier_name');
            }
            if (!Schema::hasColumn('orders', 'shiprocket_order_id')) {
                $table->string('shiprocket_order_id', 64)->nullable()->after('awb_code');
            }
            if (!Schema::hasColumn('orders', 'shiprocket_shipment_id')) {
                $table->string('shiprocket_shipment_id', 64)->nullable()->after('shiprocket_order_id');
            }
            if (!Schema::hasColumn('orders', 'estimated_delivery')) {
                $table->string('estimated_delivery', 100)->nullable()->after('shiprocket_shipment_id');
            }
            if (!Schema::hasColumn('orders', 'delivery_status')) {
                $table->string('delivery_status', 60)->nullable()->after('estimated_delivery');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $cols = ['courier_name', 'awb_code', 'shiprocket_order_id', 'shiprocket_shipment_id', 'estimated_delivery', 'delivery_status'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::dropIfExists('delivery_webhook_logs');
        Schema::dropIfExists('shipments');
    }
};

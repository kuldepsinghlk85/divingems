<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            if (!Schema::hasColumn('users', 'alt_phone')) {
                $table->string('alt_phone', 30)->nullable()->after('phone');
            }
            if (!Schema::hasColumn('users', 'gender')) {
                $table->string('gender', 20)->nullable()->after('alt_phone');
            }
            if (!Schema::hasColumn('users', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('users', 'birth_time')) {
                $table->string('birth_time', 30)->nullable()->after('date_of_birth');
            }
            if (!Schema::hasColumn('users', 'birth_place')) {
                $table->string('birth_place', 120)->nullable()->after('birth_time');
            }
            if (!Schema::hasColumn('users', 'zodiac_sign')) {
                $table->string('zodiac_sign', 50)->nullable()->after('birth_place');
            }
            if (!Schema::hasColumn('users', 'notes')) {
                $table->text('notes')->nullable()->after('zodiac_sign');
            }
            $table->index('phone');
        });

        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('label', 50)->default('Home');
            $table->string('recipient_name', 120);
            $table->string('phone', 30);
            $table->string('address_line1', 300);
            $table->string('address_line2', 200)->nullable();
            $table->string('landmark', 150)->nullable();
            $table->string('city', 80);
            $table->string('state', 80);
            $table->string('postal_code', 20);
            $table->string('country', 80)->default('India');
            $table->boolean('is_default')->default(false);
            $table->timestamps();
        });

        Schema::create('order_queries', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 30)->unique();
            $table->foreignId('order_id')->constrained('orders')->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_name', 120);
            $table->string('customer_email', 150)->nullable();
            $table->string('customer_phone', 30)->nullable();
            $table->string('category', 50)->default('tracking_issue');
            $table->string('subject', 200);
            $table->text('message');
            $table->string('status', 30)->default('open')->index(); // open, in_progress, resolved, closed
            $table->text('admin_reply')->nullable();
            $table->timestamp('replied_at')->nullable();
            $table->string('replied_by', 120)->nullable();
            $table->timestamps();
        });

        Schema::create('order_query_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_query_id')->constrained('order_queries')->onDelete('cascade');
            $table->string('sender_type', 20); // customer, admin
            $table->string('sender_name', 120);
            $table->text('message');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_query_messages');
        Schema::dropIfExists('order_queries');
        Schema::dropIfExists('user_addresses');

        Schema::table('users', function (Blueprint $table) {
            $cols = ['alt_phone', 'gender', 'date_of_birth', 'birth_time', 'birth_place', 'zodiac_sign', 'notes'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};

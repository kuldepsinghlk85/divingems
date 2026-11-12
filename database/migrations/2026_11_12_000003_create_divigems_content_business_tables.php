<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('article_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('article_categories')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('subtitle')->nullable();
            $table->string('type_badge')->default('ARTICLE'); // ARTICLE, GUIDE, JOURNAL
            $table->string('read_time')->default('5 min read');
            $table->string('featured_image')->nullable();
            $table->longText('content');
            $table->json('in_this_story')->nullable(); // [{"title":"Section 1", "anchor":"sec-1"}]
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->dateTime('published_at')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('homepage_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('button_text')->default('SHOP COLLECTION');
            $table->string('button_link')->default('/collections');
            $table->string('background_image')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('display_order')->default(0);
            $table->timestamps();
        });

        Schema::create('homepage_sections', function (Blueprint $table) {
            $table->id();
            $table->string('section_key')->unique();
            $table->string('title');
            $table->string('subtitle')->nullable();
            $table->boolean('is_visible')->default(true);
            $table->integer('display_order')->default(0);
            $table->json('content_data')->nullable();
            $table->timestamps();
        });

        Schema::create('social_links', function (Blueprint $table) {
            $table->id();
            $table->string('platform'); // instagram, youtube, facebook
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('button_text');
            $table->string('url')->nullable();
            $table->string('image')->nullable();
            $table->string('video_url')->nullable();
            $table->integer('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('media_items', function (Blueprint $table) {
            $table->id();
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type')->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->string('alt_text')->nullable();
            $table->string('title')->nullable();
            $table->timestamps();
        });

        Schema::create('newsletter_signups', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('source')->default('footer');
            $table->boolean('is_active')->default(true);
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });

        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('group_name'); // general, contact, shipping, payments, email, invoice
            $table->string('setting_key')->unique();
            $table->longText('setting_value')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('message');
            $table->string('type')->default('info'); // info, order, enquiry, alert
            $table->boolean('is_read')->default(false);
            $table->string('link')->nullable();
            $table->timestamps();
        });

        Schema::create('message_templates', function (Blueprint $table) {
            $table->id();
            $table->string('template_key')->unique(); // order_placed, enquiry_received, order_shipped
            $table->string('name');
            $table->string('subject')->nullable();
            $table->longText('body');
            $table->string('type')->default('email'); // email, sms
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('subscriptions_reminders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('reminder_type'); // astrology_renewal, festival_puja, care_routine
            $table->string('frequency')->default('monthly'); // one_time, monthly, yearly
            $table->dateTime('next_reminder_at')->nullable();
            $table->boolean('is_active')->default(false); // keep disabled until rules configured
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('admin_name')->nullable();
            $table->string('action'); // created_product, updated_slider, etc.
            $table->string('entity_type')->nullable();
            $table->unsignedBigInteger('entity_id')->nullable();
            $table->json('details')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('subscriptions_reminders');
        Schema::dropIfExists('message_templates');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('store_settings');
        Schema::dropIfExists('newsletter_signups');
        Schema::dropIfExists('media_items');
        Schema::dropIfExists('social_links');
        Schema::dropIfExists('homepage_sections');
        Schema::dropIfExists('homepage_slides');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('article_categories');
    }
};

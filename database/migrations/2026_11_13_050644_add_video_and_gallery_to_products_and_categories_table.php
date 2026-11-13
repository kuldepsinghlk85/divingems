<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('products') && !Schema::hasColumn('products', 'video_url')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('video_url', 500)->nullable()->after('meta_description');
            });
        }

        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                if (!Schema::hasColumn('categories', 'video_url')) {
                    $table->string('video_url', 500)->nullable()->after('icon');
                }
                if (!Schema::hasColumn('categories', 'gallery_images')) {
                    $table->json('gallery_images')->nullable()->after('video_url');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('products') && Schema::hasColumn('products', 'video_url')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('video_url');
            });
        }

        if (Schema::hasTable('categories')) {
            Schema::table('categories', function (Blueprint $table) {
                if (Schema::hasColumn('categories', 'video_url')) {
                    $table->dropColumn('video_url');
                }
                if (Schema::hasColumn('categories', 'gallery_images')) {
                    $table->dropColumn('gallery_images');
                }
            });
        }
    }
};

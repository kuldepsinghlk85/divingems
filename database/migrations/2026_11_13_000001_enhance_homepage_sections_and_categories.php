<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('homepage_sections', function (Blueprint $table) {
            if (!Schema::hasColumn('homepage_sections', 'type')) {
                $table->string('type')->default('product_grid_4')->after('section_key');
            }
            if (!Schema::hasColumn('homepage_sections', 'category_id')) {
                $table->foreignId('category_id')->nullable()->after('subtitle')->constrained('categories')->nullOnDelete();
            }
            if (!Schema::hasColumn('homepage_sections', 'badge_text')) {
                $table->string('badge_text')->nullable()->after('subtitle');
            }
            if (!Schema::hasColumn('homepage_sections', 'button_text')) {
                $table->string('button_text')->nullable()->after('badge_text');
            }
            if (!Schema::hasColumn('homepage_sections', 'button_link')) {
                $table->string('button_link')->nullable()->after('button_text');
            }
            if (!Schema::hasColumn('homepage_sections', 'columns')) {
                $table->integer('columns')->default(4)->after('button_link');
            }
        });

        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'icon')) {
                $table->string('icon')->nullable()->after('image');
            }
            if (!Schema::hasColumn('categories', 'is_featured_home')) {
                $table->boolean('is_featured_home')->default(false)->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('homepage_sections', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropColumn(['type', 'category_id', 'badge_text', 'button_text', 'button_link', 'columns']);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['icon', 'is_featured_home']);
        });
    }
};

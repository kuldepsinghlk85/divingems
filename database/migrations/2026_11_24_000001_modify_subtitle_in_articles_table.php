<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->text('subtitle')->nullable()->change();
            $table->string('title', 500)->change();
            $table->text('featured_image')->nullable()->change();
        });

        Schema::table('homepage_sections', function (Blueprint $table) {
            $table->text('subtitle')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('subtitle', 255)->nullable()->change();
            $table->string('title', 255)->change();
            $table->string('featured_image', 255)->nullable()->change();
        });

        Schema::table('homepage_sections', function (Blueprint $table) {
            $table->string('subtitle', 255)->nullable()->change();
        });
    }
};

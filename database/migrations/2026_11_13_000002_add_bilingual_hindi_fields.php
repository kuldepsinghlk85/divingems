<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            if (!Schema::hasColumn('categories', 'name_hindi')) {
                $table->string('name_hindi')->nullable()->after('name');
            }
        });

        Schema::table('products', function (Blueprint $table) {
            if (!Schema::hasColumn('products', 'name_hindi')) {
                $table->string('name_hindi')->nullable()->after('name');
            }
        });
    }

    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('name_hindi');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('name_hindi');
        });
    }
};

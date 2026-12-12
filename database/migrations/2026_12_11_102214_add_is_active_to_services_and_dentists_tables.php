<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (!Schema::hasColumn('services', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });

        Schema::table('dentists', function (Blueprint $table) {
            if (!Schema::hasColumn('dentists', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            if (Schema::hasColumn('services', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });

        Schema::table('dentists', function (Blueprint $table) {
            if (Schema::hasColumn('dentists', 'is_active')) {
                $table->dropColumn('is_active');
            }
        });
    }
};
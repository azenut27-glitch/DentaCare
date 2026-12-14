<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('dentists')) {
            Schema::table('dentists', function (Blueprint $table) {
                if (!Schema::hasColumn('dentists', 'available_days')) {
                    $table->string('available_days')->nullable();
                }
                if (!Schema::hasColumn('dentists', 'available_time')) {
                    $table->string('available_time')->nullable();
                }
            });
        }

        if (Schema::hasTable('appointments')) {
            Schema::table('appointments', function (Blueprint $table) {
                if (!Schema::hasColumn('appointments', 'follow_up_date')) {
                    $table->date('follow_up_date')->nullable();
                }
                if (!Schema::hasColumn('appointments', 'discount_amount')) {
                    $table->decimal('discount_amount', 10, 2)->default(0);
                }
                if (!Schema::hasColumn('appointments', 'discount_label')) {
                    $table->string('discount_label')->nullable();
                }
                if (!Schema::hasColumn('appointments', 'cancel_reason')) {
                    $table->text('cancel_reason')->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('dentists')) {
            Schema::table('dentists', function (Blueprint $table) {
                foreach (['available_days', 'available_time'] as $col) {
                    if (Schema::hasColumn('dentists', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }

        if (Schema::hasTable('appointments')) {
            Schema::table('appointments', function (Blueprint $table) {
                foreach (['follow_up_date', 'discount_amount', 'discount_label', 'cancel_reason'] as $col) {
                    if (Schema::hasColumn('appointments', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
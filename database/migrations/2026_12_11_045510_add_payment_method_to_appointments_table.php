<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Nagdadagdag ng `payment_method` column para sa napiling mode of payment ng client
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('status');
        });
    }

    // Tinatanggal ang `payment_method` column kapag ni-rollback
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('payment_method');
        });
    }
};
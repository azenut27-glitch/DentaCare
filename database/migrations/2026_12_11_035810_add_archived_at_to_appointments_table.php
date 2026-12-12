<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Nagdadagdag ng `archived_at` column sa `appointments` table
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->timestamp('archived_at')->nullable()->after('status');
        });
    }

    // Tinatanggal ang `archived_at` column kapag ni-rollback
    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropColumn('archived_at');
        });
    }
};
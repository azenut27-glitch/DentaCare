<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Gumagawa ng `dentists` table para sa mga dentista/doctor na idinadagdag ng admin.
     */
    public function up(): void
    {
        Schema::create('dentists', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Pangalan ng doctor/dentist
            $table->string('specialization'); // Espesyalisasyon (hal. Orthodontist, General Dentist)
            $table->timestamps();
        });
    }

    /**
     * Binubura ang `dentists` table kapag nag-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('dentists');
    }
};
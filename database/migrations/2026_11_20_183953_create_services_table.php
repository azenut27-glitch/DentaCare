<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Gumagawa ng `services` table para sa mga dental services na idinadagdag ng admin.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Pangalan ng service (hal. Teeth Whitening, Cleaning)
            $table->decimal('price', 10, 2)->default(0); // Presyo ng service
            $table->text('description')->nullable(); // Maikling deskripsyon
            $table->timestamps();
        });
    }

    /**
     * Binubura ang `services` table kapag nag-rollback.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
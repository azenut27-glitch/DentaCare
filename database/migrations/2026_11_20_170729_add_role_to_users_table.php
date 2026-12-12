<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tumatakbo kapag nag-run ng `php artisan migrate`.
     * Dinadagdagan nito ng `role` column ang existing `users` table.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Nagdadagdag ng 'role' string column pagkatapos ng 'email', default ay 'user'
            $table->string('role')->default('user')->after('email');
        });
    }

    /**
     * Tumatakbo kapag nag-rollback ng migration (`php artisan migrate:rollback`).
     * Binubura nito ang `role` column para maibalik sa dating structure ang table.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Tinatanggal ang 'role' column mula sa `users` table
            $table->dropColumn('role');
        });
    }
};
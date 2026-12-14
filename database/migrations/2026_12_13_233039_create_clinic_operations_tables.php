<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patient_discounts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('appointment_id')->nullable();
            $table->string('patient_name');
            $table->string('patient_email')->nullable();
            $table->decimal('base_amount', 10, 2);
            $table->enum('discount_type', ['percent', 'fixed'])->default('percent');
            $table->decimal('discount_value', 10, 2);
            $table->decimal('discount_amount', 10, 2);
            $table->decimal('final_amount', 10, 2);
            $table->string('reason')->nullable();
            $table->timestamps();
        });

        Schema::create('follow_up_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('appointment_id')->nullable();
            $table->string('patient_name');
            $table->string('patient_email')->nullable();
            $table->string('service_name');
            $table->string('follow_up_type')->default('Next Session / Adjustment');
            $table->date('next_session_date');
            $table->string('status')->default('Scheduled');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('appointment_reminder_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('appointment_id');
            $table->tinyInteger('days_before'); // 1 or 2
            $table->date('reminder_date');
            $table->string('recipient_email')->nullable();
            $table->string('channel')->default('system');
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->unique(['appointment_id', 'days_before', 'reminder_date'], 'appt_reminder_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointment_reminder_logs');
        Schema::dropIfExists('follow_up_sessions');
        Schema::dropIfExists('patient_discounts');
    }
};
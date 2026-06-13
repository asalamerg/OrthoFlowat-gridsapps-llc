<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('booking_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('resource_type')->nullable()->comment('doctor or consultant');
            $table->unsignedBigInteger('resource_id')->nullable()->index();
            $table->unsignedBigInteger('service_id')->nullable()->index();
            $table->unsignedBigInteger('branch_id')->nullable()->index();
            $table->date('requested_date')->nullable();
            $table->string('requested_start_time')->nullable();
            $table->string('requested_end_time')->nullable();
            $table->string('patient_name')->nullable();
            $table->string('patient_phone')->nullable();
            $table->string('patient_email')->nullable();
            $table->string('failure_reason')->nullable()->comment('no_slots, slot_taken, error');
            $table->text('notes')->nullable();
            $table->string('source')->nullable()->default('orthoflow');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_attempts');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFollowUpsTable extends Migration
{
    public function up()
    {
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();

            // The patient this follow-up is for
            $table->foreignId('patient_id')
                  ->constrained('patients')
                  ->onDelete('cascade');

            // The appointment that triggered this follow-up (optional)
            $table->foreignId('appointment_id')
                  ->nullable()
                  ->constrained('appointments')
                  ->onDelete('set null');

            // Which staff member is responsible?
            $table->foreignId('assigned_to')
                  ->nullable()
                  ->constrained('admins')
                  ->onDelete('set null');

            // What triggered this follow-up?
            $table->enum('type', [
                'post_visit',        // Auto-created X days after completed appointment
                'missed_appointment', // Auto-created when appointment marked no_show
                'pre_appointment',   // Reminder before upcoming appointment
                'manual',            // Created manually by staff
            ])->default('manual');

            // Preferred contact channel
            $table->enum('channel', [
                'whatsapp',
                'phone',
                'email',
                'in_person',
            ])->default('whatsapp');

            // Lifecycle status
            $table->enum('status', [
                'pending',
                'in_progress',
                'completed',
                'cancelled',
            ])->default('pending');

            // When should this be done?
            $table->date('due_date');
            $table->timestamp('completed_at')->nullable();

            // Staff notes / outcome of the follow-up
            $table->text('notes')->nullable();
            $table->text('result')->nullable();

            $table->timestamps();

            $table->index(['status', 'due_date'], 'idx_followup_status_due');
            $table->index('patient_id',           'idx_followup_patient');
            $table->index('assigned_to',          'idx_followup_assigned');
        });
    }

    public function down()
    {
        Schema::dropIfExists('follow_ups');
    }
}

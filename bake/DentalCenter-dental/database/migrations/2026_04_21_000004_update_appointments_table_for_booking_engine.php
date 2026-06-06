<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateAppointmentsTableForBookingEngine extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->foreignId('patient_id')->nullable()->after('doctor_id')->constrained('patients')->onDelete('cascade');
            $table->foreignId('related_service_id')->nullable()->after('patient_id')->constrained('services')->onDelete('cascade');
            $table->date('date')->nullable()->after('appointment_time');
            $table->time('start_time')->nullable()->after('date');
            $table->time('end_time')->nullable()->after('start_time');
            $table->string('source')->nullable()->after('end_time');
            $table->text('notes')->nullable()->after('source');
            $table->json('reminder_flags')->nullable()->after('notes');
            $table->json('status_history')->nullable()->after('reminder_flags');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['patient_id']);
            $table->dropForeign(['related_service_id']);
            $table->dropColumn([
                'patient_id',
                'related_service_id',
                'date',
                'start_time',
                'end_time',
                'source',
                'notes',
                'reminder_flags',
                'status_history'
            ]);
        });
    }
}

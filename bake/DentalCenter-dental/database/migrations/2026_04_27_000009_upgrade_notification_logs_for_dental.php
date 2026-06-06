<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpgradeNotificationLogsForDental extends Migration
{
    public function up()
    {
        // Step 1: expand the channel enum to include whatsapp + push
        DB::statement("
            ALTER TABLE notification_logs
            MODIFY COLUMN channel
            ENUM('sms','email','whatsapp','push','system')
            NULL
        ");

        // Step 2: add dental tracking columns
        Schema::table('notification_logs', function (Blueprint $table) {
            // Link to the patient who received the notification
            $table->foreignId('patient_id')
                  ->nullable()
                  ->after('user_id')
                  ->constrained('patients')
                  ->onDelete('set null');

            // Link to the appointment this notification was about
            $table->foreignId('appointment_id')
                  ->nullable()
                  ->after('patient_id')
                  ->constrained('appointments')
                  ->onDelete('set null');

            // Which message template was used?
            // e.g. appointment_confirmation_ar, appointment_reminder_en
            $table->string('template_name', 100)->nullable()->after('appointment_id');

            // The destination phone number (for WhatsApp / SMS)
            $table->string('phone_number', 30)->nullable()->after('template_name');
        });
    }

    public function down()
    {
        Schema::table('notification_logs', function (Blueprint $table) {
            $table->dropForeign(['patient_id']);
            $table->dropForeign(['appointment_id']);
            $table->dropColumn([
                'patient_id',
                'appointment_id',
                'template_name',
                'phone_number',
            ]);
        });

        DB::statement("
            ALTER TABLE notification_logs
            MODIFY COLUMN channel
            VARCHAR(255)
            NULL
        ");
    }
}

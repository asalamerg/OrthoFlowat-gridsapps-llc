<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpgradeAppointmentsForDental extends Migration
{
    public function up()
    {
        // Step 1: add new status values to the existing enum using raw SQL
        // (Laravel Blueprint cannot modify enums safely without doctrine/dbal)
        DB::statement("
            ALTER TABLE appointments
            MODIFY COLUMN status
            ENUM('pending','confirmed','cancelled','completed','no_show','rescheduled')
            NOT NULL DEFAULT 'pending'
        ");

        Schema::table('appointments', function (Blueprint $table) {
            // Clinical notes by the doctor after the visit
            $table->text('doctor_notes')->nullable()->after('notes');

            // Timestamps for status transitions
            $table->timestamp('completed_at')->nullable()->after('doctor_notes');
            $table->timestamp('no_show_at')->nullable()->after('completed_at');

            // Flag: should a follow-up task be auto-created for this appointment?
            $table->boolean('follow_up_due')->default(false)->after('no_show_at');

            // Soft delete support
            $table->softDeletes()->after('updated_at');

            // Performance indexes
            $table->index('date',   'idx_appt_date');
            $table->index('status', 'idx_appt_status');
        });
    }

    public function down()
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropIndex('idx_appt_date');
            $table->dropIndex('idx_appt_status');
            $table->dropSoftDeletes();
            $table->dropColumn([
                'doctor_notes',
                'completed_at',
                'no_show_at',
                'follow_up_due',
            ]);
        });

        DB::statement("
            ALTER TABLE appointments
            MODIFY COLUMN status
            ENUM('pending','confirmed','cancelled')
            NOT NULL DEFAULT 'pending'
        ");
    }
}

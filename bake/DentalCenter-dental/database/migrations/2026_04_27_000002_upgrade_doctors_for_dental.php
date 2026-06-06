<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpgradeDoctorsForDental extends Migration
{
    public function up()
    {
        Schema::table('doctors', function (Blueprint $table) {
            // Public URL slug for doctor profile page (e.g. /doctors/dr-hassan)
            $table->string('slug')->unique()->nullable()->after('id');

            // Links this doctor to an admin/user account for login
            $table->foreignId('user_id')
                  ->nullable()
                  ->after('slug')
                  ->constrained('users')
                  ->onDelete('set null');

            // Controls whether this doctor accepts online bookings
            $table->boolean('is_bookable')->default(true)->after('status');

            // Default slot duration in minutes (overrides global setting)
            $table->unsignedInteger('consultation_duration')->default(30)->after('is_bookable');

            // Soft deletes — never hard-delete a doctor with patient history
            $table->softDeletes()->after('updated_at');
        });
    }

    public function down()
    {
        Schema::table('doctors', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['slug']);
            $table->dropSoftDeletes();
            $table->dropColumn([
                'slug',
                'user_id',
                'is_bookable',
                'consultation_duration',
            ]);
        });
    }
}

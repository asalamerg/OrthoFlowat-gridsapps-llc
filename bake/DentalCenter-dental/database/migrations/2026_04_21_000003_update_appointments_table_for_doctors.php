<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class UpdateAppointmentsTableForDoctors extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->foreignId('doctor_id')->nullable()->after('consultant_id')->constrained('doctors')->onDelete('cascade');
        });

        // Use raw statement to modify consultant_id to be nullable since doctrine/dbal might not be present
        DB::statement('ALTER TABLE appointments MODIFY consultant_id bigint unsigned NULL;');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['doctor_id']);
            $table->dropColumn('doctor_id');
        });

        DB::statement('ALTER TABLE appointments MODIFY consultant_id bigint unsigned NOT NULL;');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorVacationsTable extends Migration
{
    public function up()
    {
        Schema::create('doctor_vacations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('doctor_id')
                  ->constrained('doctors')
                  ->onDelete('cascade');

            // The blocked date
            $table->date('vacation_date');

            // If null → full day blocked.
            // If set → only this time window is blocked (partial day).
            $table->time('start_time')->nullable();
            $table->time('end_time')->nullable();

            $table->string('reason', 255)->nullable();

            $table->timestamps();

            // Composite index for fast availability queries
            $table->index(['doctor_id', 'vacation_date'], 'idx_docvac_doctor_date');
        });
    }

    public function down()
    {
        Schema::dropIfExists('doctor_vacations');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchedulesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->morphs('scheduleable');
            $table->integer('day_of_week')->comment('0 for Sunday, 6 for Saturday');
            $table->time('start_time');
            $table->time('end_time');
            $table->integer('duration')->default(30)->comment('Slot duration in minutes');
            $table->integer('buffer_time')->default(0)->comment('Buffer time between slots in minutes');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('schedules');
    }
}

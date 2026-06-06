<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('book_reports', function (Blueprint $table) {
            $table->id();
            $table->string('type'); //section type
            $table->string('event_category');//event_category as form ,video , ifram, paragraph
            $table->string('event_action');//click , open,
            $table->date('session_start_time'); // start_time
            $table->date('session_end_time');// end_time
            $table->time('total_time')->nullable();// total_time
            $table->unsignedBigInteger('book_id');
            $table->unsignedBigInteger('page_id');
            $table->unsignedBigInteger('page_section_id');
            $table->unsignedBigInteger('student_id');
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
        Schema::dropIfExists('book_reports');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLessonStudentTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('lesson_student')) {
            return;
        }

        Schema::create('lesson_student', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('lesson_id');

            $table->unsignedBigInteger('student_id');

            $table->foreign('lesson_id')->references('id')->on('speak_languages')->onDelete('cascade');
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');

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
        Schema::dropIfExists('lesson_student');
    }
}

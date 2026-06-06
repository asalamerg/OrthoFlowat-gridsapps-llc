<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAssignmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('assignments', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('file_path')->nullable();
            $table->text('description')->nullable();
            $table->dateTime('expire_date')->nullable();
            $table->unsignedBigInteger('teacher_id');
            $table->unsignedBigInteger('school_class_id');
            $table->unsignedBigInteger('lesson_id')->nullable(); // Add this line

            $table->foreign('teacher_id')->references('id')->on('teachers')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('school_class_id')->references('id')->on('school_classes')->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreign('lesson_id')->references('id')->on('lessons')->cascadeOnDelete()->cascadeOnUpdate(); // Add this line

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
        Schema::dropIfExists('student_parent');
    }
}

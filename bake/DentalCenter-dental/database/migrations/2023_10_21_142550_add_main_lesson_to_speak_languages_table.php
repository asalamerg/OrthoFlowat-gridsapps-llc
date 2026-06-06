<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMainLessonToSpeakLanguagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('speak_languages', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('main_lesson_id')->nullable();
            $table->foreign('main_lesson_id')->references('id')->on('main_lessons')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('speak_languages', function (Blueprint $table) {
            $table->dropColumn('main_lesson_id');
        });
    }
}

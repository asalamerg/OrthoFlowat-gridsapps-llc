<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCoverImageToQuizzesAndQuizIdToBooks extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Add 'cover_image' to 'quizzes'
        Schema::table('quizzes', function (Blueprint $table) {
            $table->string('cover_image')->nullable();
        });

        // Add 'quiz_id' to 'books'
        Schema::table('books', function (Blueprint $table) {
            $table->unsignedBigInteger('quiz_id')->nullable();
            $table->unsignedBigInteger('trail_quiz_id')->nullable();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        // Drop 'cover_image' from 'quizzes'
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('cover_image');
        });

        // Drop 'quiz_id' from 'books'
        Schema::table('books', function (Blueprint $table) {
            $table->dropForeign(['quiz_id']);
            $table->dropColumn('quiz_id');
            $table->dropColumn('trail_quiz_id');
        });
    }
}

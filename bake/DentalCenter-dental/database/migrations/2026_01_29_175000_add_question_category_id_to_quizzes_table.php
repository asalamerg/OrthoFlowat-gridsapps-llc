<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQuestionCategoryIdToQuizzesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->unsignedBigInteger('question_category_id')->nullable()->after('id');
            // Assuming foreign key constraint is desired, though not explicitly requested, it's good practice.
            // But I'll stick to simple column first unless I check constraints.
            // The user just said "add question_category_id".
            // I'll add index for performance.
            $table->index('question_category_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('quizzes', function (Blueprint $table) {
            $table->dropColumn('question_category_id');
        });
    }
}

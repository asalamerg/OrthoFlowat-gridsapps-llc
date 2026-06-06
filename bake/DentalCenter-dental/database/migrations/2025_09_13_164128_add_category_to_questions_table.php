<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCategoryToQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('questions', function (Blueprint $table) {

            $table->unsignedBigInteger('question_category_id')->nullable();

        

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {}
}

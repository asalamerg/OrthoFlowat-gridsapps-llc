<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_translatable')->default(false);
            $table->boolean('is_active')->default(false);

            $table->string('question_type');
            $table->decimal('question_mark', 9, 2)->default(1);

            $table->text('code_snippet')->nullable();
            $table->text('answer_exp')->nullable();
            $table->text('question_img')->nullable();
            $table->text('question_video_link')->nullable();
            $table->text('question_audio')->nullable();


            $table->text('question_settings')->nullable();

            $table->integer('question_order')->nullable();
            $table->string('question_category')->nullable();
            $table->string('question_level')->nullable();

            $table->unsignedBigInteger('quiz_id');
            $table->foreign('quiz_id')->references('id')->on('quizzes')->cascadeOnDelete()->cascadeOnUpdate();


            $table->integer('created_by')->nullable();
            $table->integer('updated_by')->nullable();
            $table->integer('deleted_by')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('questions');
    }
}

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateExperimentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('experiments', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_translatable')->default(false);
            $table->string('title')->nullable();
            $table->string('quantity')->nullable();
            $table->longText('description')->nullable();
            $table->longText('short_description')->nullable();

            $table->text('guide_file')->nullable();
            $table->text('steps_file')->nullable();
            $table->text('enrichment_information_file')->nullable();
            $table->text('experiment_video')->nullable();
            $table->text('background')->nullable();
            $table->text('image')->nullable();

            $table->longText('tools')->nullable();
            $table->longText('attributes')->nullable();
            $table->longText('stages')->nullable();
            $table->longText('botles')->nullable();
            $table->longText('settings')->nullable();
            $table->longText('quiz')->nullable();

            $table->unsignedBigInteger('lab_type_id');
            $table->foreign('lab_type_id')->references('id')->on('lab_types')->onDelete('cascade');

            $table->string('order')->default(0);
            $table->boolean('status')->default(false);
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
        Schema::dropIfExists('experiments');
    }
}

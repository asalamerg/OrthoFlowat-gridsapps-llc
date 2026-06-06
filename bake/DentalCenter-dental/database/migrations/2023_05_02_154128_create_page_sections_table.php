<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePageSectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('page_sections', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_translatable')->default(false);
            $table->boolean('is_active')->default(false);

            $table->string('type')->nullable();
            $table->string('layout')->nullable();
            $table->text('details')->nullable();

            $table->text('photo_file')->nullable();
            $table->text('video_link')->nullable();
            $table->text('audio_link')->nullable();
            $table->text('iframe')->nullable();
            $table->text('font_name')->nullable();
            $table->text('font_url')->nullable();
            $table->longText('reference_link')->nullable();
            $table->longText('reference')->nullable();

            $table->integer('sort')->default(0);

            $table->unsignedBigInteger('quiz_id')->nullable();

            $table->unsignedBigInteger('book_page_id');
            $table->foreign('book_page_id')->references('id')->on('book_pages')->cascadeOnDelete()->cascadeOnUpdate();



            $table->integer('country_id')->nullable();
            $table->integer('city_id')->nullable();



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
        Schema::dropIfExists('page_sections');
    }
}

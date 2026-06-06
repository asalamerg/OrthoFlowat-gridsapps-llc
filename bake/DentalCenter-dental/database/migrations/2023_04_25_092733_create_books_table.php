<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBooksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_translatable')->default(false);

            $table->string('logo_file')->nullable();
            $table->string('footer_logo')->nullable();
            $table->string('footer_number_logo')->nullable();

            $table->text('link')->nullable();
            $table->string('layout')->nullable();
            $table->string('font_name')->nullable();
            $table->string('font_url')->nullable();
            $table->string('color')->nullable();
            $table->enum('direction', ['ltr', 'rtl']);

            $table->unsignedBigInteger('level_id');
            $table->foreign('level_id')
                ->references('id')
                ->on('levels')
                ->onDelete('cascade');

            $table->unsignedBigInteger('school_class_id');
            $table->foreign('school_class_id')
                ->references('id')
                ->on('school_classes')
                ->onDelete('cascade');

            $table->unsignedBigInteger('semester_id');
            $table->foreign('semester_id')
                ->references('id')
                ->on('semesters')
                ->onDelete('cascade');


            $table->boolean('is_active')->default(false);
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
        Schema::dropIfExists('books');
    }
}

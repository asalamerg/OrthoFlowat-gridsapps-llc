<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTeachersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_translatable')->default(false);
            $table->boolean('is_active')->default(false);

            $table->text('photo_file')->nullable();

            $table->string('name')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('mobile')->unique();

            $table->string('cv_file')->nullable();
            $table->string('speciality')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender',['male','female'])->nullable();
            $table->text('social_media')->nullable();



            $table->integer('country_id');
            $table->integer('city_id');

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
        Schema::dropIfExists('teachers');
    }

}

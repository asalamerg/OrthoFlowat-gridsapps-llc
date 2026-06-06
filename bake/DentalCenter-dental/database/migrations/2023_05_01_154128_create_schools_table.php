<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSchoolsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('schools', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_translatable')->default(false);
            $table->boolean('is_active')->default(false);

            $table->text('photo_file')->nullable();

            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->string('link')->nullable();

            $table->string('phone')->unique();
            $table->string('mobile')->unique()->nullable();

            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->enum('gender_type',['male','female','both'])->default('both');

            $table->date('established_date')->nullable();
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
        Schema::dropIfExists('schools');
    }
}

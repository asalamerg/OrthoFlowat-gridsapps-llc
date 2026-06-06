<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDoctorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('image')->nullable();
            $table->string('video')->nullable();
            $table->integer('experience_years')->nullable();
            $table->json('languages')->nullable();
            $table->json('working_schedule')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });

        Schema::create('doctor_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->string('locale')->index();
            $table->string('name');
            $table->string('title')->nullable();
            $table->string('specialty')->nullable();
            $table->text('bio')->nullable();
            $table->text('education')->nullable();
            $table->text('certifications')->nullable();
            $table->unique(['doctor_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('doctor_translations');
        Schema::dropIfExists('doctors');
    }
}

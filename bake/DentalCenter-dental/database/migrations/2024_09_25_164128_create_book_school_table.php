<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBookSchoolTable  extends Migration
{
    public function up()
    {
        Schema::create('book_school', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('school_id');
            $table->unsignedBigInteger('book_id');
            $table->timestamps();

            $table->foreign('school_id')->references('id')->on('schools')->onDelete('cascade');
            $table->foreign('book_id')->references('id')->on('books')->onDelete('cascade');


        });
    }

    public function down()
    {
        Schema::dropIfExists('book_school');
    }
}

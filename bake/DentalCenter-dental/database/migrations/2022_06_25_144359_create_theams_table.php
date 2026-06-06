<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTheamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('theams', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('navbar');
            $table->string('sidebar');
            $table->string('main_color');
            $table->string('second_color');
            $table->boolean('status')->default(false);
            $table->softDeletes();
            $table->string('meta_keywords')->nullable();
            $table->string('meta_description')->nullable();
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
        Schema::dropIfExists('theams');
    }
}

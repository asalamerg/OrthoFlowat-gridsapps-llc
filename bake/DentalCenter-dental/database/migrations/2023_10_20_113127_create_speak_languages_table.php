<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSpeakLanguagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('speak_languages', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_translatable')->default(false);
            $table->text('image')->nullable();
            $table->string('order')->default(0);
            $table->boolean('status')->default(false);
            $table->date('publish_date');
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
        Schema::dropIfExists('speak_languages');
    }
}

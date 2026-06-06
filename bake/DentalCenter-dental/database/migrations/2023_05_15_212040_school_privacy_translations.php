<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SchoolPrivacyTranslations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('school_privacy_translations', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_translatable')->default(false);
            $table->string('locale');
            $table->string('title');
            $table->longText('description')->nullable();
            $table->unsignedBigInteger('school_privacy_id');
            $table->foreign('school_privacy_id')
                ->references('id')
                ->on('school_privacies')
                ->onDelete('cascade');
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
        Schema::dropIfExists('school_privacy_translations');
    }
}

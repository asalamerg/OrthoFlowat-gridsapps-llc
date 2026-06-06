<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEducationDirectorateTranslationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('education_directorate_translations', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_translatable')->default(false);
            $table->string('locale');
            $table->string('title');
            $table->longText('description')->nullable();
            $table->longText('bio')->nullable();
            $table->text('address')->nullable();

            $table->unsignedBigInteger('education_directorate_id');
            $table->foreign('education_directorate_id','education_directorate_id_foreign')
                ->references('id')
                ->on('education_directorates')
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
        Schema::dropIfExists('education_directorate_translations');
    }
}

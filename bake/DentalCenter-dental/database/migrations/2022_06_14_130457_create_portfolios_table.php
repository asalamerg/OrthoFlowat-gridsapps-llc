<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePortfoliosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_translatable')->default(false);
            $table->text('image')->nullable();
            $table->integer('order')->default(0);
            $table->string('status')->default('progress');
            $table->date('start_date');
            $table->date('submission_date');
            $table->string('website_link')->nullable();
            $table->unsignedBigInteger('services_id')->nullable();
            $table->foreign('services_id')->references('id')->on('services')->onDelete('set null');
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
        Schema::dropIfExists('portfolios');
    }
}

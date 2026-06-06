<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateComplaintsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم المشتكي
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->enum('type', ['beneficiary', 'donor', 'visitor'])->default('beneficiary');
            $table->string('subject')->nullable();
            $table->text('message')->nullable();
            $table->enum('status', ['open', 'in_progress', 'resolved'])->default('open');
   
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
        Schema::dropIfExists('complaints');
    }
}

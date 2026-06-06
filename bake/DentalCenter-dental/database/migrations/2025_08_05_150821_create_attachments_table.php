<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAttachmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('attachments', function (Blueprint $table) {
            $table->id();
            $table->string('filename')->nullable();
            $table->text('path')->nullable(); // مسار الملف في التخزين
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // من رفع الملف
            $table->foreignId('card_id')->constrained()->onDelete('cascade'); // على أي كرت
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
        Schema::dropIfExists('attachments');
    }
}

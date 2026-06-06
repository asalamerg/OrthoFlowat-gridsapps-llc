<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIconToServicesTranslations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->down();
        Schema::table('services_translations', function (Blueprint $table) {
            $table->string('icon')->nullable();
            $table->text('short_description')->nullable();
            $table->text('gallery')->nullable();
            $table->text('features')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            //
            $table->dropColumn('icon');
            $table->dropColumn('short_description');
            $table->dropColumn('gallery');
            $table->dropColumn('features');
        });
    }
}

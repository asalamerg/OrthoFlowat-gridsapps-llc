<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraToBlogsTranslations extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $this->down();
        Schema::table('blog_translations', function (Blueprint $table) {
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
        Schema::table('blogs', function (Blueprint $table) {
            //
            $table->dropColumn('short_description');
            $table->dropColumn('gallery');
            $table->dropColumn('features');
        });
    }
}

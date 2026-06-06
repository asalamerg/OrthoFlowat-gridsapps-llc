<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProfileFieldsToTeamsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->text('bio')->nullable();                // About
            $table->string('experience')->nullable();       // Experience summary
            $table->json('educations')->nullable();         // Education
            $table->json('honors_awards')->nullable();      // Honors & Awards
            $table->json('skills')->nullable();             // Skillset
            $table->json('specialties')->nullable();        // Specialty
            $table->json('opening_times')->nullable();      // Opening Time
            $table->string('address')->nullable();          // Address
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn([
                'bio',
                'experience',
                'educations',
                'honors_awards',
                'skills',
                'specialties',
                'opening_times',
                'address',
            ]);
        });
    }
}

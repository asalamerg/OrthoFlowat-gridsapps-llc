<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdatePatientsTableForExtendedFields extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('emergency_contact')->nullable()->after('birth_date');
            $table->text('notes')->nullable()->after('emergency_contact');
            $table->string('source')->nullable()->after('notes');
            $table->string('preferred_language')->nullable()->after('source');
            $table->unsignedBigInteger('preferred_person_id')->nullable()->after('preferred_language');
            $table->json('custom_meta')->nullable()->after('preferred_person_id');
            $table->json('clinical_data')->nullable()->after('custom_meta');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn([
                'emergency_contact',
                'notes',
                'source',
                'preferred_language',
                'preferred_person_id',
                'custom_meta',
                'clinical_data'
            ]);
        });
    }
}

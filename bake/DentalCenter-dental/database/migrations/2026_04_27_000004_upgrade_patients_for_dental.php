<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpgradePatientsForDental extends Migration
{
    public function up()
    {
        Schema::table('patients', function (Blueprint $table) {
            // Medical data
            if (!Schema::hasColumn('patients', 'blood_type')) {
                $table->string('blood_type', 10)->nullable()->after('gender');
            }
            if (!Schema::hasColumn('patients', 'allergies')) {
                $table->text('allergies')->nullable()->after('blood_type');
            }
            if (!Schema::hasColumn('patients', 'national_id')) {
                $table->string('national_id', 50)->nullable()->after('allergies');
            }
            if (!Schema::hasColumn('patients', 'emergency_contact')) {
                $table->string('emergency_contact', 100)->nullable()->after('national_id')
                      ->comment('Name and phone of emergency contact');
            }

            // Lead linkage — filled when patient was converted from a lead
            if (!Schema::hasColumn('patients', 'lead_id')) {
                $table->unsignedBigInteger('lead_id')->nullable()->after('emergency_contact');
            }
        });
    }

    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            // Drop FK if it was added by migration 5
            if (Schema::hasColumn('patients', 'lead_id')) {
                try {
                    $table->dropForeign(['lead_id']);
                } catch (\Exception $e) {}
            }
            $table->dropColumn([
                'blood_type',
                'allergies',
                'national_id',
                'emergency_contact',
                'lead_id',
            ]);
        });
    }
}

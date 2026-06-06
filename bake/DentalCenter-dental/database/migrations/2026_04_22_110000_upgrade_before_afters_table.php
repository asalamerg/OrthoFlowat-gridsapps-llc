<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpgradeBeforeAftersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('before_afters', function (Blueprint $table) {
            $table->unsignedBigInteger('service_id')->nullable()->after('id');
            $table->unsignedBigInteger('doctor_id')->nullable()->after('service_id');
            $table->unsignedBigInteger('patient_id')->nullable()->after('doctor_id');
            $table->string('patient_anonymous_label')->nullable()->after('patient_id');
            $table->boolean('consent_status')->default(0)->after('patient_anonymous_label');
            $table->unsignedInteger('sort_order')->default(0)->after('status');
            $table->string('visibility')->default('public')->after('sort_order');

            // Foreign keys
            if (Schema::hasTable('services')) {
                $table->foreign('service_id')->references('id')->on('services')->onDelete('set null');
            }
            if (Schema::hasTable('doctors')) {
                $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('set null');
            }
            if (Schema::hasTable('patients')) {
                $table->foreign('patient_id')->references('id')->on('patients')->onDelete('set null');
            }
        });

        Schema::table('before_after_translations', function (Blueprint $table) {
            $table->text('case_notes')->nullable()->after('description');
            $table->string('duration')->nullable()->after('case_notes');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('before_after_translations', function (Blueprint $table) {
            $table->dropColumn(['case_notes', 'duration']);
        });

        Schema::table('before_afters', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropForeign(['doctor_id']);
            $table->dropForeign(['patient_id']);

            $table->dropColumn([
                'service_id',
                'doctor_id',
                'patient_id',
                'patient_anonymous_label',
                'consent_status',
                'sort_order',
                'visibility'
            ]);
        });
    }
}

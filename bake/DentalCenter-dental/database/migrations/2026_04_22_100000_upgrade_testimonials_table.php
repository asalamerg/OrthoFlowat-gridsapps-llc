<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpgradeTestimonialsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->unsignedBigInteger('patient_id')->nullable()->after('id');
            $table->unsignedBigInteger('service_id')->nullable()->after('patient_id');
            $table->unsignedBigInteger('doctor_id')->nullable()->after('service_id');
            $table->unsignedTinyInteger('rating')->nullable()->after('doctor_id');
            $table->string('source')->nullable()->after('rating');
            $table->string('video_url')->nullable()->after('source');
            $table->string('status')->default('pending')->after('video_url');
            $table->boolean('featured')->default(false)->after('status');
            $table->timestamp('approved_at')->nullable()->after('featured');

            // Foreign keys
            if (Schema::hasTable('patients')) {
                $table->foreign('patient_id')->references('id')->on('patients')->onDelete('set null');
            }
            if (Schema::hasTable('services')) {
                $table->foreign('service_id')->references('id')->on('services')->onDelete('set null');
            }
            if (Schema::hasTable('doctors')) {
                $table->foreign('doctor_id')->references('id')->on('doctors')->onDelete('set null');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('testimonials', function (Blueprint $table) {
            $table->dropForeign(['patient_id']);
            $table->dropForeign(['service_id']);
            $table->dropForeign(['doctor_id']);

            $table->dropColumn([
                'patient_id',
                'service_id',
                'doctor_id',
                'rating',
                'source',
                'video_url',
                'status',
                'featured',
                'approved_at'
            ]);
        });
    }
}

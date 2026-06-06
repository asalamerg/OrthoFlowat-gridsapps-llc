<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpgradeServicesForDental extends Migration
{
    public function up()
    {
        Schema::table('services', function (Blueprint $table) {
            // Public URL slug (e.g. /services/dental-implants)
            $table->string('slug')->unique()->nullable()->after('id');

            // Starting / from price shown on website
            $table->decimal('price', 10, 2)->nullable()->after('status')
                  ->comment('Starting price shown publicly');

            // Average treatment duration — used in booking slot calculation
            $table->unsignedInteger('duration_minutes')->nullable()->after('price')
                  ->comment('Average treatment duration in minutes');

            // Controls whether this service appears in the online booking form
            $table->boolean('is_bookable')->default(true)->after('duration_minutes');
        });
    }

    public function down()
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn(['slug', 'price', 'duration_minutes', 'is_bookable']);
        });
    }
}

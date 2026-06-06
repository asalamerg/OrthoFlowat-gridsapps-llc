<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewFieldsToRequestQuotesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('request_quotes', function (Blueprint $table) {
            $table->string('firstName')->nullable()->after('id');
            $table->string('lastName')->nullable()->after('firstName');
            $table->string('phone')->nullable()->after('phone_number');
            $table->date('birthDate')->nullable()->after('email');
            $table->string('treatment')->nullable()->after('type');
            $table->json('selectedDays')->nullable()->after('treatment');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('request_quotes', function (Blueprint $table) {
            $table->dropColumn(['firstName', 'lastName', 'phone', 'birthDate', 'treatment', 'selectedDays']);
        });
    }
}

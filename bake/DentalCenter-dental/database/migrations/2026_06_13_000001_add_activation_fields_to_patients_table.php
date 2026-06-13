<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddActivationFieldsToPatientsTable extends Migration
{
    public function up()
    {
        Schema::table('patients', function (Blueprint $table) {
            if (!Schema::hasColumn('patients', 'activation_token')) {
                $table->string('activation_token', 64)->nullable()->after('status');
            }
            if (!Schema::hasColumn('patients', 'activation_token_expires_at')) {
                $table->timestamp('activation_token_expires_at')->nullable()->after('activation_token');
            }
            if (!Schema::hasColumn('patients', 'activated_at')) {
                $table->timestamp('activated_at')->nullable()->after('activation_token_expires_at');
            }
        });
    }

    public function down()
    {
        Schema::table('patients', function (Blueprint $table) {
            $columns = ['activation_token', 'activation_token_expires_at', 'activated_at'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('patients', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class SurveyPermissionSeeder extends Seeder
{
    /**
     * Add survey permissions without affecting existing permissions.
     *
     * @return void
     */
    public function run()
    {
        // Reset cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $this->command->info('Adding Survey Permissions...');

        // Survey permissions
        $surveyPermissions = [
            'create_surveys',
            'read_surveys',
            'update_surveys',
            'delete_surveys',
            'export_surveys',
            'status_surveys',
        ];

        // Survey responses permissions
        $responsePermissions = [
            'read_survey_responses',
            'delete_survey_responses',
            'export_survey_responses',
        ];

        $allPermissions = array_merge($surveyPermissions, $responsePermissions);

        foreach ($allPermissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'admin'
            ]);
            $this->command->info("Created permission: {$permission}");
        }

        $this->command->info('✅ Survey permissions added successfully!');
    }
}

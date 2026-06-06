<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class DentalPermissionSeeder extends Seeder
{
    /**
     * Creates dental-specific permissions without wiping existing ones.
     * Safe to run on a live system.
     *
     * Run with: php artisan db:seed --class=DentalPermissionSeeder
     */
    public function run(): void
    {
        // Clear permission cache first
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $dentalModules = [
            'doctors'             => ['create', 'read', 'update', 'delete'],
            'patients'            => ['create', 'read', 'update', 'delete'],
            'appointments'        => ['create', 'read', 'update', 'delete'],
            'consultants'         => ['create', 'read', 'update', 'delete'],
            'leads'               => ['create', 'read', 'update', 'delete'],
            'follow_ups'          => ['create', 'read', 'update', 'delete'],
            'dental_invoices'     => ['create', 'read', 'update', 'delete'],
            'dental_payments'     => ['create', 'read', 'update', 'delete'],
            'reward_points'       => ['create', 'read', 'update', 'delete'],
            'reward_transactions' => ['create', 'read'],
            'videos'              => ['create', 'read', 'update', 'delete'],
            'fcm_notify'          => ['create', 'read'],
            'surveys'             => ['create', 'read', 'update', 'delete'],
            'doctor_vacations'    => ['create', 'read', 'update', 'delete'],
            'before_afters'       => ['create', 'read', 'update', 'delete'],
            'testimonials'        => ['create', 'read', 'update', 'delete'],
            'marketing_campaigns' => ['create', 'read', 'update', 'delete'],
        ];

        $created = 0;
        foreach ($dentalModules as $module => $actions) {
            foreach ($actions as $action) {
                $name = "{$action}_{$module}";
                Permission::firstOrCreate([
                    'name'       => $name,
                    'guard_name' => 'admin',
                ]);
                $this->command->line("  ✓ {$name}");
                $created++;
            }
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        $this->command->info("Done. {$created} dental permissions created/verified.");
    }
}

<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DentalRoleSeeder extends Seeder
{
    /**
     * Creates 7 dental roles and assigns correct permissions.
     * Also creates one demo user per role for testing.
     *
     * Run with: php artisan db:seed --class=DentalRoleSeeder
     * Requires DentalPermissionSeeder to have run first.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // ── Permission groups ─────────────────────────────────────────────

        $dental_clinical = [
            'create_appointments', 'read_appointments', 'update_appointments', 'delete_appointments',
            'create_patients',     'read_patients',     'update_patients',     'delete_patients',
            'read_doctors',        'create_doctors',    'update_doctors',      'delete_doctors',
            'create_consultants',  'read_consultants',  'update_consultants',  'delete_consultants',
            'create_doctor_vacations', 'read_doctor_vacations', 'update_doctor_vacations', 'delete_doctor_vacations',
        ];

        $dental_billing = [
            'create_dental_invoices', 'read_dental_invoices', 'update_dental_invoices', 'delete_dental_invoices',
            'create_dental_payments', 'read_dental_payments', 'update_dental_payments',
        ];

        $dental_crm = [
            'create_leads',    'read_leads',    'update_leads',    'delete_leads',
            'create_follow_ups', 'read_follow_ups', 'update_follow_ups', 'delete_follow_ups',
            'read_contacts',   'create_contacts',
            'read_reward_transactions', 'create_reward_transactions',
            'read_reward_points',       'create_reward_points',       'update_reward_points',
            'create_marketing_campaigns', 'read_marketing_campaigns',  'update_marketing_campaigns',
            'create_surveys',  'read_surveys',  'update_surveys',
        ];

        $dental_content = [
            'create_services',    'read_services',    'update_services',    'delete_services',
            'create_categories',  'read_categories',  'update_categories',  'delete_categories',
            'create_blogs',       'read_blogs',       'update_blogs',       'delete_blogs',
            'create_faqs',        'read_faqs',        'update_faqs',        'delete_faqs',
            'create_galleries',   'read_galleries',   'update_galleries',   'delete_galleries',
            'create_testimonials','read_testimonials','update_testimonials','delete_testimonials',
            'create_before_afters','read_before_afters','update_before_afters','delete_before_afters',
            'create_videos',      'read_videos',      'update_videos',      'delete_videos',
            'create_sliders',     'read_sliders',     'update_sliders',     'delete_sliders',
            'create_partners',    'read_partners',    'update_partners',
            'read_sections',      'update_sections',
            'read_pages',         'update_pages',
            'read_footers',       'update_footers',
            'read_usefullinks',   'create_usefullinks', 'update_usefullinks',
        ];

        $dental_notifications = [
            'read_notify',    'create_notify',
            'read_fcm_notify','create_fcm_notify',
        ];

        $dental_settings = [
            'read_settings',   'update_settings',
            'read_languages',  'create_languages',  'update_languages',
            'read_admins',     'create_admins',     'update_admins',
            'read_members',    'create_members',    'update_members',
        ];

        // ── Role definitions ──────────────────────────────────────────────

        $roles = [

            'super_admin' => [
                'permissions' => '__ALL__',
                'display'     => 'Super Admin',
                'demo_email'  => 'admin@admin.com',
                'demo_pass'   => 'admin@admin.com',
            ],

            'clinic_admin' => [
                'permissions' => array_merge(
                    $dental_clinical, $dental_billing, $dental_crm,
                    $dental_content, $dental_notifications,
                    ['read_settings', 'update_settings', 'read_members']
                ),
                'display'    => 'Clinic Admin',
                'demo_email' => 'clinic@dentalcenter.com',
                'demo_pass'  => 'clinic@dentalcenter.com',
            ],

            'doctor' => [
                'permissions' => [
                    'read_appointments', 'update_appointments',
                    'read_patients',
                    'read_doctors',
                    'read_services',
                ],
                'display'    => 'Doctor',
                'demo_email' => 'doctor@dentalcenter.com',
                'demo_pass'  => 'doctor@dentalcenter.com',
            ],

            'receptionist' => [
                'permissions' => array_merge(
                    $dental_clinical,
                    [
                        'read_dental_invoices', 'read_dental_payments',
                        'read_leads', 'create_leads',
                        'read_contacts',
                        'read_reward_transactions',
                    ]
                ),
                'display'    => 'Receptionist',
                'demo_email' => 'reception@dentalcenter.com',
                'demo_pass'  => 'reception@dentalcenter.com',
            ],

            'follow_up_officer' => [
                'permissions' => [
                    'create_follow_ups', 'read_follow_ups', 'update_follow_ups', 'delete_follow_ups',
                    'read_patients',
                    'read_appointments', 'update_appointments',
                    'read_leads',        'update_leads',
                    'read_contacts',
                ],
                'display'    => 'Follow-Up Officer',
                'demo_email' => 'followup@dentalcenter.com',
                'demo_pass'  => 'followup@dentalcenter.com',
            ],

            'content_manager' => [
                'permissions' => $dental_content,
                'display'     => 'Content Manager',
                'demo_email'  => 'content@dentalcenter.com',
                'demo_pass'   => 'content@dentalcenter.com',
            ],

            'marketing_manager' => [
                'permissions' => array_merge(
                    $dental_crm,
                    ['read_contacts', 'create_contacts', 'read_services']
                ),
                'display'    => 'Marketing Manager',
                'demo_email' => 'marketing@dentalcenter.com',
                'demo_pass'  => 'marketing@dentalcenter.com',
            ],
        ];

        // ── Create roles and assign permissions ───────────────────────────

        foreach ($roles as $roleName => $config) {

            $role = Role::firstOrCreate([
                'name'       => $roleName,
                'guard_name' => 'admin',
            ]);

            if ($config['permissions'] === '__ALL__') {
                // Super admin gets all permissions
                $allPerms = Permission::where('guard_name', 'admin')->get();
                $role->syncPermissions($allPerms);
                $this->command->info("✓ Role [{$roleName}] → ALL permissions ({$allPerms->count()})");
            } else {
                // Filter to only permissions that actually exist in DB
                $existingPerms = Permission::where('guard_name', 'admin')
                    ->whereIn('name', $config['permissions'])
                    ->pluck('name', 'id');

                $role->syncPermissions($existingPerms->keys());
                $this->command->info("✓ Role [{$roleName}] → {$existingPerms->count()} permissions");

                // Warn about any missing permissions
                $missing = array_diff($config['permissions'], $existingPerms->values()->all());
                if ($missing) {
                    $this->command->warn(
                        "  ⚠ Missing permissions (run DentalPermissionSeeder first): " . implode(', ', $missing)
                    );
                }
            }

            // Create demo admin user for this role
            $existing = Admin::where('email', $config['demo_email'])->first();
            if (!$existing) {
                $admin = Admin::create([
                    'name'     => $config['display'],
                    'email'    => $config['demo_email'],
                    'password' => Hash::make($config['demo_pass']),
                ]);
                $admin->assignRole($role);
                $this->command->line("  → Demo user created: {$config['demo_email']} / {$config['demo_pass']}");
            } else {
                $existing->syncRoles([$role]);
                $this->command->line("  → Demo user updated: {$config['demo_email']}");
            }
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
        $this->command->info("\nAll dental roles created successfully.");
        $this->command->table(
            ['Role', 'Demo Login', 'Demo Password'],
            collect($roles)->map(fn($r, $k) => [$k, $r['demo_email'], $r['demo_pass']])->values()->all()
        );
    }
}

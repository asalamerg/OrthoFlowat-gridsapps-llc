<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // ── Core system (existing) ─────────────────────────────────────────
        if ($this->command->confirm('Generate system permissions and admin?', false)) {
            $this->call(PermissionSeeder::class);
            $this->call(AdminSeeder::class);
        }

        $this->call(SettingSeeder::class);
        $this->call(ContactSeeder::class);
        $this->call(FooterSeeder::class);
        $this->call(theamSeeder::class);
        $this->call(PageSeeder::class);

        // ── Dental system ──────────────────────────────────────────────────
        if ($this->command->confirm('Seed dental permissions?', true)) {
            $this->call(DentalPermissionSeeder::class);
        }

        if ($this->command->confirm('Seed dental roles and demo staff accounts?', true)) {
            $this->call(DentalRoleSeeder::class);
        }

        if ($this->command->confirm('Seed demo data (doctors, patients, appointments, leads, invoices)?', false)) {
            $this->call(DentalDemoSeeder::class);
        }

        if ($this->command->confirm('Seed OrthoFlow demo (branches, ortho services, clinical appointments)?', true)) {
            $this->call(OrthoFlowDemoSeeder::class);
        }
    }
}

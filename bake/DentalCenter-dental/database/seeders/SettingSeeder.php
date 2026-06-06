<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Setting::setMany([
            'WebsiteTitle' => 'CMS Project',
            'logo' => 'logo.png',
            'DefaultTheme' => 'theme one',
            'email' => 'cms@main.com',
            'nav_color' => '#7367f0',
            'footer_type' => 'footer-sticky',
            'nav_type' => 'navbar-sticky',
        ]);
    }
}

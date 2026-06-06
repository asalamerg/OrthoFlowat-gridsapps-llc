<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Schema::disableForeignKeyConstraints();
        DB::table('page_translations')->truncate();
        DB::table('pages')->truncate();
        Schema::enableForeignKeyConstraints();

        $pages = [
            [
                'name' => 'About US',
                'breadcrumb_title' => 'About US',
                'breadcrumb_subtitle' => 'About US',
                'order' => 1,
                'status' => 1
            ],
            [
                'name' => 'Contact us',
                'breadcrumb_title' => 'Contact us',
                'breadcrumb_subtitle' => 'Contact us',
                'order' => 2,
                'status' => 1
            ],
            [
                'name' => 'Terms',
                'breadcrumb_title' => 'Terms',
                'breadcrumb_subtitle' => 'Terms',
                'order' => 3,
                'status' => 1
            ],
            [
                'name' => 'Privacy Policy',
                'breadcrumb_title' => 'Privacy Policy',
                'breadcrumb_subtitle' => 'Privacy Policy',
                'order' => 4,
                'status' => 1
            ],
        ];
        // default pages create
        foreach ($pages as $page)
            Page::create($page);


    }
}

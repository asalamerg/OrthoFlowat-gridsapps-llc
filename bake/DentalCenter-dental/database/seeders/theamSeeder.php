<?php

namespace Database\Seeders;

use App\Models\Theam;
use Illuminate\Database\Seeder;

class theamSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $theams = [
            ['name' => 'theam one','navbar' => 'nav one','sidebar' => 'sidebar one','main_color' => 'red','second_color' => 'black'],
            ['name' => 'theam two','navbar' => 'nav two','sidebar' => 'sidebar two','main_color' => 'blue','second_color' => 'green'],
        ];
        foreach ($theams as $theam){
            $theamCreate = Theam::create($theam);
        }
    }
}

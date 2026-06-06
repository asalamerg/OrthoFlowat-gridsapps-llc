<?php

namespace Database\Seeders;

use App\Models\Contact;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $contact_page = Contact::create([
            'form_title' =>'any form title',
            'form_subtitle' => 'any subtitle',
            'address' => 'any address in cairo',
            'phone_number' => '0101458855636',
            'email' => 'email@email.com'
        ]);
    }
}

<?php

namespace Database\Seeders;

use App\Models\Footer;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $footerdata = Footer::create([
           'footer_image' => asset('public/uploads/footer/footer.png'),
           'footer_text' => 'any text footer',
            'footer_newsletter_text' => 'any footer newsletter text',
            'copy_right' => 'copy right',
            'facebook' => 'www.facebook.com',
            'instagram' => 'www.insta.com',
            'youtube' => 'www.youtube.com',
            'linkedin' => 'www.linkedin.com',
        ]);
    }
}

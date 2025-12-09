<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SocialLinksSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('social_links')->insert([
            [
                'platform' => 'facebook',
                'icon_class' => 'fa-brands fa-facebook-f',
                'url' => '#'
            ],
            [
                'platform' => 'instagram',
                'icon_class' => 'fa-brands fa-instagram',
                'url' => '#'
            ],
            [
                'platform' => 'twitter',
                'icon_class' => 'fa-brands fa-x-twitter',
                'url' => '#'
            ],
            [
                'platform' => 'whatsapp',
                'icon_class' => 'fa-brands fa-whatsapp',
                'url' => '#'
            ],
        ]);
    }
}

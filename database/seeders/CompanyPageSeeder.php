<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\CompanySlider;
use App\Models\CompanyAbout;
use App\Models\CompanyAboutItem;
use App\Models\CompanyService;
use App\Models\CompanyProject;
use App\Models\CompanyContact;

class CompanyPageSeeder extends Seeder
{
    public function run(): void
    {
        // Matikan foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        // Truncate semua tabel
        CompanySlider::truncate();
        CompanyAboutItem::truncate();
        CompanyAbout::truncate();
        CompanyService::truncate();
        CompanyProject::truncate();
        CompanyContact::truncate();

        // Nyalakan lagi foreign key
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        /* =======================================
         * SLIDERS
         * ======================================= */
        CompanySlider::insert([
            [
                'title'       => 'Solusi Digital Modern untuk Bisnis Anda',
                'subtitle'    => 'Inovasi teknologi web dan mobile',
                'description' => 'Transformasikan ide Anda menjadi produk digital profesional.',
                'image'       => 'https://images.unsplash.com/photo-1519389950473-47ba0277781c',
                'order'       => 1
            ],
            [
                'title'       => 'Bangun Sistem Informasi Terintegrasi',
                'subtitle'    => 'Solusi berbasis data',
                'description' => 'Optimalkan proses bisnis Anda dengan sistem yang scalable.',
                'image'       => 'https://images.unsplash.com/photo-1526378722484-bd91ca387e72',
                'order'       => 2
            ],
            [
                'title'       => 'Kembangkan Aplikasi Mobile & Website Profesional',
                'subtitle'    => 'Performa tinggi, UX terbaik',
                'description' => 'Solusi digital untuk kredibilitas dan produktivitas.',
                'image'       => 'https://images.unsplash.com/photo-1535223289827-42f1e9919769',
                'order'       => 3
            ],
        ]);


        /* =======================================
         * ABOUT (sesuai migrasi: image + description)
         * ======================================= */
        $about = CompanyAbout::create([
            'image'       => 'https://images.unsplash.com/photo-1527689368864-3a821dbccc34?q=80&w=900',
            'description' => 'Baraya Technology adalah perusahaan teknologi yang berfokus pada pengembangan sistem digital modern.'
        ]);

        CompanyAboutItem::insert([
            [
                'about_id' => $about->id,
                'title'    => 'Tim Profesional',
                'desc'     => 'Developer & engineer berpengalaman.'
            ],
            [
                'about_id' => $about->id,
                'title'    => 'Teknologi Terbaru',
                'desc'     => 'Menggunakan standar terbaik web & mobile.'
            ],
        ]);


        /* =======================================
         * SERVICES
         * ======================================= */
        CompanyService::insert([
            [
                'title' => 'Website Development',
                'desc'  => 'Website company profile, e-commerce, dan sistem informasi.',
                'image' => null
            ],
            [
                'title' => 'Mobile App Development',
                'desc'  => 'Pengembangan aplikasi Android & iOS.',
                'image' => null
            ],
            [
                'title' => 'IT Consultant',
                'desc'  => 'Pendampingan analisa, implementasi, dan maintenance.',
                'image' => null
            ],
            [
                'title' => 'System Integration',
                'desc'  => 'Integrasi sistem untuk efisiensi perusahaan.',
                'image' => null
            ],
            [
                'title' => 'Cloud Solutions',
                'desc'  => 'Cloud server, backup, keamanan, dan otomasi.',
                'image' => null
            ],
            [
                'title' => 'UI/UX Design',
                'desc'  => 'Desain antarmuka modern dan mudah digunakan.',
                'image' => null
            ],
        ]);


        /* =======================================
         * PROJECTS
         * ======================================= */
        CompanyProject::insert([
            [
                'title'    => 'Corporate Website',
                'category' => 'Website',
                'image'    => 'https://picsum.photos/600/400?random=proj1'
            ],
            [
                'title'    => 'Mobile App Delivery',
                'category' => 'Mobile App',
                'image'    => 'https://picsum.photos/600/400?random=proj2'
            ],
            [
                'title'    => 'Dashboard Monitoring System',
                'category' => 'System Integration',
                'image'    => 'https://picsum.photos/600/400?random=proj3'
            ],
        ]);


        /* =======================================
         * CONTACT
         * ======================================= */
        CompanyContact::create([
            'company_name' => 'Baraya Technology',
            'address'      => 'Perum Mustika Cipaku Blok F9, RT 004 RW 016, Cipaku, Paseh, Bandung',
            'phone'        => '089530078310',
            'whatsapp'     => '089530078310',
            'email1'       => 'barayatechnologysolution@gmail.com',
            'email2'       => 'azizfitb@gmail.com',
        ]);
    }
}

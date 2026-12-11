<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CompanySetting;
use App\Models\PageSeo;
use App\Models\PortfolioCategory;
use App\Models\PostCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Super Admin & Editor
        User::updateOrCreate(
            ['email' => 'admin@company.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        User::updateOrCreate(
            ['email' => 'editor@company.com'],
            [
                'name' => 'Admin Konten',
                'password' => Hash::make('password123'),
                'role' => 'editor',
                'is_active' => true,
            ]
        );

        // 2. Pengaturan Umum Perusahaan (Single Record)
        CompanySetting::firstOrCreate(
            ['id' => 1],
            [
                'company_name' => 'PT Solusi Digital Nusantara',
                'tagline' => 'Mitra Transformasi Digital Terpercaya untuk Bisnis Anda',
                'about_short' => 'Kami adalah perusahaan teknologi yang berfokus pada pengembangan perangkat lunak, desain web, dan konsultasi IT.',
                'about_full' => '<p>Berdiri sejak tahun 2018, kami telah membantu ratusan perusahaan dalam mendigitalisasi proses bisnis mereka dengan standar keamanan dan performa tinggi.</p>',
                'vision' => 'Menjadi pemimpin inovasi solusi digital terdepan di Asia Tenggara.',
                'mission' => 'Menghadirkan layanan teknologi berkualitas tinggi yang berdampak nyata bagi pertumbuhan klien.',
                'address' => 'Jl. Jend. Sudirman Kav. 52-53, Jakarta Selatan',
                'phone' => '021-5550199',
                'whatsapp' => '6281234567890',
                'email' => 'info@company.com',
                'social_links' => [
                    'instagram' => 'https://instagram.com',
                    'linkedin' => 'https://linkedin.com',
                    'facebook' => 'https://facebook.com',
                    'youtube' => 'https://youtube.com',
                    'tiktok' => 'https://tiktok.com',
                ],
                'stats' => [
                    'years_experience' => 8,
                    'total_projects' => 150,
                    'total_clients' => 95,
                ],
            ]
        );

        // 3. Pengaturan SEO Halaman Statis (6 Halaman sesuai PRD)
        $pages = [
            'home' => 'Beranda - PT Solusi Digital Nusantara',
            'about' => 'Tentang Kami - PT Solusi Digital Nusantara',
            'services' => 'Layanan & Produk - PT Solusi Digital Nusantara',
            'portfolios' => 'Portofolio & Studi Kasus - PT Solusi Digital Nusantara',
            'posts' => 'Berita & Artikel - PT Solusi Digital Nusantara',
            'contact' => 'Hubungi Kami - PT Solusi Digital Nusantara',
        ];

        foreach ($pages as $key => $title) {
            PageSeo::firstOrCreate(
                ['page_key' => $key],
                [
                    'meta_title' => $title,
                    'meta_description' => "Informasi resmi mengenai {$title}.",
                ]
            );
        }

        // 4. Kategori Awal Portofolio & Artikel
        PortfolioCategory::firstOrCreate(['slug' => 'web-development'], ['name' => 'Web Development']);
        PortfolioCategory::firstOrCreate(['slug' => 'mobile-apps'], ['name' => 'Mobile Apps']);
        PostCategory::firstOrCreate(['slug' => 'teknologi'], ['name' => 'Teknologi']);
        PostCategory::firstOrCreate(['slug' => 'berita-perusahaan'], ['name' => 'Berita Perusahaan']);
    }
}
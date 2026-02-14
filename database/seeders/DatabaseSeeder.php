<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Service;
use App\Models\Partner;
use App\Models\Package;
use App\Models\Portfolio;
use App\Models\Setting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ===============================
        // GLOBAL SETTINGS
        // ===============================
        Setting::create([
            'whatsapp_number' => '6281234567890',
            'company_email'   => 'hello@apapunbisa.id',
            'company_address' => 'Jakarta, Indonesia',
            'hero_title'      => 'Apapun Bisa, Kami Hubungkan dengan Ahlinya',
            'hero_subtitle'   => 'Media, Teknologi, Diklat & Konsultasi dalam satu platform terpercaya.',
        ]);

        // ===============================
        // PARTNER MEDIA
        // ===============================
        $mediaPartner = Partner::create([
            'name' => 'Creative Media Studio',
            'slug' => 'creative-media-studio',
            'expertise' => 'Fotografi, Videografi, Percetakan',
            'bio' => 'Tim profesional di bidang dokumentasi dan produksi media.',
            'photo' => 'partners/media.jpg',
            'is_active' => true,
        ]);

        $mediaService = Service::create([
            'partner_id' => $mediaPartner->id,
            'name' => 'Layanan Media',
            'slug' => 'layanan-media',
            'category' => 'media',
            'short_description' => 'Solusi dokumentasi dan produksi media profesional.',
            'description' => 'Kami menyediakan jasa fotografi, videografi, dan percetakan untuk kebutuhan bisnis maupun personal.',
            'price_start_from' => 1500000,
            'is_featured' => true,
            'is_active' => true,
        ]);

        Package::insert([
            [
                'service_id' => $mediaService->id,
                'name' => 'Paket Basic Event',
                'description' => 'Dokumentasi 2 jam + 50 foto edit',
                'price' => 1500000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => $mediaService->id,
                'name' => 'Paket Wedding',
                'description' => 'Full day + video cinematic',
                'price' => 7500000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Portfolio::create([
            'service_id' => $mediaService->id,
            'title' => 'Dokumentasi Event Nasional',
            'description' => 'Event perusahaan skala nasional.',
            'image' => 'portfolio/event.jpg',
            'year' => '2025',
        ]);

        // ===============================
        // PARTNER TEKNOLOGI
        // ===============================
        $techPartner = Partner::create([
            'name' => 'Digital Tech Solutions',
            'slug' => 'digital-tech-solutions',
            'expertise' => 'Website, Sistem Informasi, Aplikasi',
            'bio' => 'Spesialis pengembangan sistem digital untuk UMKM & perusahaan.',
            'photo' => 'partners/tech.jpg',
            'is_active' => true,
        ]);

        $techService = Service::create([
            'partner_id' => $techPartner->id,
            'name' => 'Pengembangan Teknologi',
            'slug' => 'pengembangan-teknologi',
            'category' => 'teknologi',
            'short_description' => 'Pembuatan website & sistem aplikasi.',
            'description' => 'Melayani pembuatan website company profile, aplikasi penjualan, dan sistem internal perusahaan.',
            'price_start_from' => 5000000,
            'is_featured' => true,
            'is_active' => true,
        ]);

        Package::insert([
            [
                'service_id' => $techService->id,
                'name' => 'Website Company Profile',
                'description' => 'Landing page + 5 halaman + SEO basic',
                'price' => 5000000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'service_id' => $techService->id,
                'name' => 'Aplikasi Penjualan',
                'description' => 'Sistem kasir + laporan + manajemen stok',
                'price' => 12000000,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Portfolio::create([
            'service_id' => $techService->id,
            'title' => 'Sistem POS Retail',
            'description' => 'Aplikasi kasir untuk toko retail.',
            'image' => 'portfolio/pos.jpg',
            'year' => '2024',
        ]);

        // ===============================
        // PARTNER DIKLAT
        // ===============================
        $diklatPartner = Partner::create([
            'name' => 'Training Center Indonesia',
            'slug' => 'training-center-indonesia',
            'expertise' => 'Diklat & Pelatihan Profesional',
            'bio' => 'Menyediakan pelatihan bersertifikat nasional.',
            'photo' => 'partners/diklat.jpg',
            'is_active' => true,
        ]);

        $diklatService = Service::create([
            'partner_id' => $diklatPartner->id,
            'name' => 'Diklat & Pelatihan',
            'slug' => 'diklat-pelatihan',
            'category' => 'diklat',
            'short_description' => 'Pelatihan profesional bersertifikat.',
            'description' => 'Pelatihan bidang manajemen, teknologi, dan kewirausahaan.',
            'price_start_from' => 2500000,
            'is_featured' => false,
            'is_active' => true,
        ]);

        Package::create([
            'service_id' => $diklatService->id,
            'name' => 'Pelatihan Digital Marketing',
            'description' => 'Pelatihan 3 hari + sertifikat',
            'price' => 2500000,
        ]);

        Portfolio::create([
            'service_id' => $diklatService->id,
            'title' => 'Pelatihan UMKM Nasional',
            'description' => 'Pelatihan 200 peserta UMKM.',
            'image' => 'portfolio/diklat.jpg',
            'year' => '2025',
        ]);
    }
}

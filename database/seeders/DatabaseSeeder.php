<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\{
    Setting,
    Partner,
    Service,
    Package,
    Portfolio,
    PortfolioImage,
    Page
};

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | SETTINGS
        |--------------------------------------------------------------------------
        */

        $settings = [
            'whatsapp_number' => '6281234567890',
            'company_email'   => 'hello@apapunbisa.id',
            'company_address' => 'Jakarta, Indonesia',
            'hero_title'      => 'Apapun Bisa, Kami Hubungkan dengan Ahlinya',
            'hero_subtitle'   => 'Media, Teknologi, Diklat & Konsultasi dalam satu platform terpercaya.',
        ];

        foreach ($settings as $key => $value) {
            Setting::create([
                'key'   => $key,
                'value' => $value,
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | PARTNERS
        |--------------------------------------------------------------------------
        */

        $mediaPartner = Partner::create([
            'name' => 'Digivasi Media',
            'slug' => 'digivasi-media',
            'description' => 'Partner spesialis media dan digital campaign.',
            'logo' => 'partners/digivasi.png',
            'is_active' => true,
        ]);

        $techPartner = Partner::create([
            'name' => 'Apapun Teknologi',
            'slug' => 'apapun-teknologi',
            'description' => 'Partner pengembangan sistem dan aplikasi.',
            'logo' => 'partners/teknologi.png',
            'is_active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | SERVICES (1 service = 1 partner)
        |--------------------------------------------------------------------------
        */

        $pressService = Service::create([
            'partner_id' => $mediaPartner->id,
            'name' => 'Jasa Press Release',
            'slug' => 'jasa-press-release',
            'description' => 'Publikasi media nasional & lokal.',
            'price_start_from' => 1500000,
            'is_active' => true,
        ]);

        $websiteService = Service::create([
            'partner_id' => $techPartner->id,
            'name' => 'Pembuatan Website Company Profile',
            'slug' => 'website-company-profile',
            'description' => 'Website profesional & responsive.',
            'price_start_from' => 3500000,
            'is_active' => true,
        ]);

        /*
        |--------------------------------------------------------------------------
        | PACKAGES
        |--------------------------------------------------------------------------
        */

        Package::create([
            'service_id' => $pressService->id,
            'name' => 'Paket Basic',
            'description' => 'Publikasi di 5 media online.',
            'price' => 1500000,
        ]);

        Package::create([
            'service_id' => $pressService->id,
            'name' => 'Paket Premium',
            'description' => 'Publikasi di 15 media nasional.',
            'price' => 3500000,
        ]);

        Package::create([
            'service_id' => $websiteService->id,
            'name' => 'Starter Website',
            'description' => '5 halaman + kontak form.',
            'price' => 3500000,
        ]);

        /*
        |--------------------------------------------------------------------------
        | PORTFOLIOS + IMAGES
        |--------------------------------------------------------------------------
        */

        $portfolio1 = Portfolio::create([
            'service_id' => $pressService->id,
            'title' => 'Publikasi Startup ABC',
            'slug' => 'publikasi-startup-abc',
            'description' => 'Kampanye press release untuk startup fintech.',
        ]);

        PortfolioImage::create([
            'portfolio_id' => $portfolio1->id,
            'image_path' => 'portfolio/press1.jpg',
        ]);

        $portfolio2 = Portfolio::create([
            'service_id' => $websiteService->id,
            'title' => 'Website Company XYZ',
            'slug' => 'website-company-xyz',
            'description' => 'Pembuatan website corporate modern.',
        ]);

        PortfolioImage::create([
            'portfolio_id' => $portfolio2->id,
            'image_path' => 'portfolio/web1.jpg',
        ]);
    }
}

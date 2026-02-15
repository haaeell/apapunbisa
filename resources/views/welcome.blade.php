@extends('layouts.landingpage')

@section('content')

    {{-- HERO --}}
    <section class="bg-gradient-to-r from-primary to-slate-700 text-white">
        <div class="max-w-7xl mx-auto px-6 py-24 text-center">
            <h2 class="text-4xl md:text-5xl font-bold mb-6">
                {{ $settings['hero_title'] ?? 'Apapun Bisa, Kami Hubungkan dengan Ahlinya' }}
            </h2>
            <p class="max-w-2xl mx-auto opacity-90 mb-8">
                {{ $settings['hero_description'] ?? '' }}
            </p>

            <a href="https://wa.me/{{ $settings['whatsapp_number'] ?? '' }}"
                class="bg-accent px-8 py-3 rounded-lg font-semibold text-white hover:opacity-90 transition">
                Konsultasi Sekarang
            </a>
        </div>
    </section>

    {{-- SERVICES --}}
    <section id="services" class="py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold">Layanan Kami</h2>
                <p class="text-gray-500 mt-2">Solusi profesional sesuai kebutuhan Anda</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($services as $service)
                    <div class="bg-white rounded-xl shadow hover:shadow-lg transition p-6">
                        <h3 class="text-xl font-semibold mb-2">
                            {{ $service->name }}
                        </h3>

                        <p class="text-gray-500 text-sm mb-4">
                            {{ $service->short_description }}
                        </p>

                        <p class="font-semibold text-accent mb-4">
                            Mulai dari Rp {{ number_format($service->price_start_from, 0, ',', '.') }}
                        </p>

                        <a href="https://wa.me/{{ $settings['whatsapp_number'] }}?text=Halo%20ApapunBisa,%20saya%20ingin%20konsultasi%20tentang%20{{ urlencode($service->name) }}"
                            class="block text-center bg-primary text-white py-2 rounded-lg text-sm hover:opacity-90">
                            Konsultasi
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PORTFOLIO --}}
    <section id="portfolio" class="bg-gray-100 py-20">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold">Portfolio</h2>
                <p class="text-gray-500 mt-2">Beberapa project yang telah kami kerjakan</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach($portfolios as $portfolio)
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <img src="{{ asset('storage/' . $portfolio->image) }}" class="w-full h-48 object-cover">

                        <div class="p-5">
                            <h3 class="font-semibold mb-2">{{ $portfolio->title }}</h3>
                            <p class="text-sm text-gray-500">
                                {{ $portfolio->description }}
                            </p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ABOUT --}}
    <section id="about" class="py-20">
        <div class="max-w-5xl mx-auto px-6 text-center">
            <h2 class="text-3xl font-bold mb-6">Tentang Kami</h2>
            <p class="text-gray-600 leading-relaxed">
                ApapunBisa.id adalah platform yang menghubungkan klien dengan para ahli di bidang media,
                teknologi, pelatihan, dan konsultasi. Kami memastikan setiap kebutuhan Anda ditangani
                oleh partner profesional terpercaya.
            </p>
        </div>
    </section>

    {{-- CTA --}}
    <section id="contact" class="bg-primary text-white py-20 text-center">
        <div class="max-w-3xl mx-auto px-6">
            <h2 class="text-3xl font-bold mb-6">
                Siap Memulai Project Anda?
            </h2>

            <a href="https://wa.me/{{ $settings['whatsapp_number'] }}"
                class="bg-accent px-8 py-3 rounded-lg font-semibold hover:opacity-90">
                Hubungi Kami Sekarang
            </a>
        </div>
    </section>

@endsection
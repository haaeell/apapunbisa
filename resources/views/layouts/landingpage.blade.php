<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'ApapunBisa.id' }}</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#0f172a',
                        accent: '#f59e0b'
                    }
                }
            }
        }
    </script>
</head>

<body class="bg-gray-50 text-gray-800">

    {{-- Navbar --}}
    <header class="bg-white shadow-sm fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-primary">ApapunBisa.id</h1>

            <nav class="hidden md:flex gap-6 text-sm font-medium">
                <a href="#services" class="hover:text-accent">Services</a>
                <a href="#portfolio" class="hover:text-accent">Portfolio</a>
                <a href="#about" class="hover:text-accent">About</a>
                <a href="#contact" class="hover:text-accent">Contact</a>
            </nav>

            <a href="https://wa.me/{{ $setting->whatsapp_number ?? '' }}"
                class="bg-accent text-white px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-90 transition">
                Konsultasi
            </a>
        </div>
    </header>

    <main class="pt-24">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-primary text-white mt-20">
        <div class="max-w-7xl mx-auto px-6 py-10 grid md:grid-cols-3 gap-8">
            <div>
                <h2 class="font-bold text-lg mb-3">ApapunBisa.id</h2>
                <p class="text-sm opacity-80">
                    Media, Teknologi, Diklat & Konsultasi dalam satu platform terpercaya.
                </p>
            </div>

            <div>
                <h2 class="font-semibold mb-3">Kontak</h2>
                <p class="text-sm">{{ $setting->company_email ?? '' }}</p>
                <p class="text-sm">{{ $setting->company_address ?? '' }}</p>
            </div>

            <div>
                <h2 class="font-semibold mb-3">Hubungi Kami</h2>
                <a href="https://wa.me/{{ $setting->whatsapp_number ?? '' }}"
                    class="bg-accent px-4 py-2 rounded-lg text-sm font-semibold inline-block">
                    WhatsApp Sekarang
                </a>
            </div>
        </div>

        <div class="text-center text-xs py-4 bg-black/20">
            © {{ date('Y') }} ApapunBisa.id — All Rights Reserved
        </div>
    </footer>

</body>

</html>
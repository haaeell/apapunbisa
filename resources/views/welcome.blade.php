<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ApapunBisa.id - Company Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#16a34a'
                    }
                }
            }
        }
    </script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>

<body class="bg-gray-50 text-gray-800 scroll-smooth">

    <!-- Navbar -->
    <header class="fixed w-full bg-white/80 backdrop-blur shadow-sm z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-2xl font-bold text-primary">ApapunBisa.id</h1>
            <nav class="hidden md:flex space-x-8 font-medium">
                <a href="#about" class="hover:text-primary">Tentang</a>
                <a href="#services" class="hover:text-primary">Layanan</a>
                <a href="#why" class="hover:text-primary">Keunggulan</a>
                <a href="#contact" class="hover:text-primary">Kontak</a>
            </nav>
            <button id="menuBtn" class="md:hidden text-xl">
                <i class="fa fa-bars"></i>
            </button>
        </div>
        <div id="mobileMenu" class="hidden md:hidden px-6 pb-4">
            <a href="#about" class="block py-2">Tentang</a>
            <a href="#services" class="block py-2">Layanan</a>
            <a href="#why" class="block py-2">Keunggulan</a>
            <a href="#contact" class="block py-2">Kontak</a>
        </div>
    </header>

    <!-- Hero -->
    <section
        class="min-h-screen flex items-center justify-center bg-gradient-to-r from-green-500 to-emerald-600 text-white text-center px-6">
        <div class="max-w-3xl animate-fadeIn">
            <h2 class="text-4xl md:text-6xl font-bold mb-6 leading-tight">
                Semua Kebutuhan Digital & Edukasi Anda
                <span class="block">Dalam Satu Tempat</span>
            </h2>
            <p class="text-lg md:text-xl mb-8">
                Website Development, Test TOEFL, Penjualan Laptop, dan berbagai layanan profesional lainnya.
            </p>
            <a href="#services"
                class="bg-white text-green-600 px-8 py-3 rounded-full font-semibold shadow-lg hover:scale-105 transition">
                Lihat Layanan
            </a>
        </div>
    </section>

    <!-- About -->
    <section id="about" class="py-20 px-6 max-w-6xl mx-auto text-center">
        <h3 class="text-3xl font-bold mb-6">Tentang Kami</h3>
        <p class="text-gray-600 text-lg leading-relaxed">
            ApapunBisa.id adalah perusahaan yang menyediakan berbagai solusi digital dan edukasi modern.
            Kami hadir untuk membantu individu, pelajar, dan bisnis berkembang melalui teknologi dan layanan
            profesional.
        </p>
    </section>

    <!-- Services -->
    <section id="services" class="py-20 bg-gray-100 px-6">
        <div class="max-w-7xl mx-auto">
            <h3 class="text-3xl font-bold text-center mb-12">Layanan Kami</h3>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition transform hover:-translate-y-2">
                    <i class="fa-solid fa-globe text-4xl text-primary mb-4"></i>
                    <h4 class="text-xl font-semibold mb-3">Pembuatan Website</h4>
                    <p class="text-gray-600">Website company profile, sekolah, sistem informasi, dan aplikasi berbasis
                        web.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition transform hover:-translate-y-2">
                    <i class="fa-solid fa-graduation-cap text-4xl text-primary mb-4"></i>
                    <h4 class="text-xl font-semibold mb-3">Test TOEFL</h4>
                    <p class="text-gray-600">Layanan test TOEFL resmi dan simulasi untuk kebutuhan akademik maupun
                        profesional.</p>
                </div>
                <div class="bg-white p-8 rounded-2xl shadow hover:shadow-xl transition transform hover:-translate-y-2">
                    <i class="fa-solid fa-laptop text-4xl text-primary mb-4"></i>
                    <h4 class="text-xl font-semibold mb-3">Penjualan Laptop</h4>
                    <p class="text-gray-600">Laptop baru & second berkualitas dengan harga kompetitif dan garansi
                        terpercaya.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section id="why" class="py-20 px-6 max-w-6xl mx-auto">
        <h3 class="text-3xl font-bold text-center mb-12">Kenapa Memilih Kami?</h3>
        <div class="grid md:grid-cols-3 gap-8 text-center">
            <div>
                <h4 class="text-xl font-semibold mb-2">Profesional</h4>
                <p class="text-gray-600">Tim berpengalaman dan berkompeten di bidangnya.</p>
            </div>
            <div>
                <h4 class="text-xl font-semibold mb-2">Terpercaya</h4>
                <p class="text-gray-600">Ratusan klien telah mempercayakan kebutuhan mereka kepada kami.</p>
            </div>
            <div>
                <h4 class="text-xl font-semibold mb-2">Harga Kompetitif</h4>
                <p class="text-gray-600">Layanan berkualitas dengan harga yang bersaing.</p>
            </div>
        </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="py-20 bg-green-600 text-white text-center px-6">
        <h3 class="text-3xl font-bold mb-6">Hubungi Kami</h3>
        <p class="mb-6">Siap membantu kebutuhan Anda kapan saja.</p>
        <div class="flex justify-center gap-6 text-2xl">
            <a href="#" class="hover:scale-110 transition"><i class="fab fa-whatsapp"></i></a>
            <a href="#" class="hover:scale-110 transition"><i class="fab fa-instagram"></i></a>
            <a href="#" class="hover:scale-110 transition"><i class="fa fa-envelope"></i></a>
        </div>
        <p class="mt-8 text-sm opacity-80">© 2026 ApapunBisa.id - All Rights Reserved</p>
    </section>

    <script>
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    </script>

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fadeIn {
            animation: fadeIn 1s ease-out;
        }
    </style>

</body>

</html>
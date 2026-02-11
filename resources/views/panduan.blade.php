<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panduan PUSIM - Universitas Merdeka Malang</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        unmerBlue: '#206d94',
                        unmerDark: '#1a4f6b',
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'sans-serif'],
                    },
                }
            }
        }
    </script>
    <style>
        .hero-overlay {
            background: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6));
        }

        .guide-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid #f3f4f6;
        }

        .guide-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 font-sans flex flex-col min-h-screen">

    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex items-center justify-between">

            <div class="flex items-center space-x-3">
                <img src="OIP.jpeg" alt="" class="h-12 w-auto">
                <h1
                    class="font-bold text-lg tracking-tight text-gray-800 uppercase hidden md:block border-l-2 border-gray-200 pl-3">
                    Universitas Merdeka Malang
                </h1>
            </div>

            <nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold text-gray-600">
                <a href="beranda1.html" class="hover:text-unmerBlue transition-colors">Beranda</a>
                <a href="profil.html" class="hover:text-unmerBlue transition-colors">Profil</a>
                <a href="layanan.html" class="hover:text-unmerBlue transition-colors">Layanan</a>
                <a href="sistem_informasi.html" class="hover:text-unmerBlue transition-colors">Sistem Informasi</a>
                <a href="#" class="text-unmerBlue border-b-2 border-unmerBlue pb-1">Panduan</a>
                <a href="contact1.html" class="hover:text-unmerBlue transition-colors">Contact</a>
            </nav>

            <div class="relative hidden sm:block">
                <input type="text" placeholder="Cari..."
                    class="pl-4 pr-10 py-2 bg-gray-100 border-transparent rounded-full focus:bg-white focus:ring-2 focus:ring-unmerBlue text-sm w-48 transition-all outline-none text-gray-700">
                <div class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </header>

    <section class="relative h-[450px] flex items-center justify-center text-center">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('unmer.jpg');">
            <div class="absolute inset-0 hero-overlay"></div>
        </div>

        <div class="relative z-10 px-6 max-w-4xl">
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4">Pusat Panduan</h2>
            <p class="text-gray-200 text-lg md:text-xl font-medium tracking-wide uppercase">
                Bantuan & Instruksi Layanan Digital PUSIM
            </p>
        </div>
    </section>

    <main class="flex-grow container mx-auto px-4 py-16 max-w-6xl">

        <div class="space-y-6 mb-16 text-center max-w-4xl mx-auto">
            <p class="text-gray-600 text-lg leading-relaxed">
                Halaman ini menyajikan berbagai sumber daya informasi untuk memudahkan sivitas akademika dalam
                memanfaatkan teknologi kampus, mulai dari tata cara penggunaan sistem akademik hingga pengelolaan akun
                mandiri.
            </p>
            <div class="w-20 h-1 bg-unmerBlue mx-auto"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">

            <div class="guide-card p-8 relative overflow-hidden group">
                <div
                    class="absolute -top-2 -right-2 text-6xl font-black text-gray-50 select-none group-hover:text-blue-50 transition-colors">
                    01</div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-blue-50 text-unmerBlue rounded-xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-unmerBlue text-xl font-bold mb-3">Aktivasi Email Institusi</h3>
                    <p class="text-gray-500 leading-relaxed">
                        Panduan lengkap tata cara aktivasi email resmi UNMER untuk pertama kali bagi mahasiswa baru dan
                        dosen melalui sistem SSO.
                    </p>
                </div>
            </div>

            <div class="guide-card p-8 relative overflow-hidden group">
                <div
                    class="absolute -top-2 -right-2 text-6xl font-black text-gray-50 select-none group-hover:text-blue-50 transition-colors">
                    02</div>
                <div class="relative z-10">
                    <div class="w-14 h-14 bg-blue-50 text-unmerBlue rounded-xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-unmerBlue text-xl font-bold mb-3">Akses Materi & Tugas</h3>
                    <p class="text-gray-500 leading-relaxed">
                        Langkah-langkah praktis mengakses platform pembelajaran digital, mengunduh materi kuliah, dan
                        prosedur pengiriman tugas.
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-unmerBlue rounded-3xl p-8 md:p-12 text-white text-center shadow-xl">
            <h4 class="text-2xl font-bold mb-4">Butuh Bantuan Lainnya?</h4>
            <p class="text-blue-100 mb-8 max-w-2xl mx-auto">
                Apabila Anda mengalami kendala teknis seperti <span class="font-bold border-b border-blue-300">lupa
                    password</span>, sinkronisasi akun SSO, atau pengaturan koneksi <span
                    class="font-bold border-b border-blue-300">Wi-Fi</span> kampus, tim support kami siap membantu.
            </p>
            <a href="contact1.html"
                class="inline-block bg-white text-unmerBlue font-bold px-8 py-3 rounded-full hover:bg-gray-100 transition-colors">
                Hubungi Support
            </a>
        </div>
    </main>

    <footer class="bg-black py-8">
        <div class="container mx-auto px-4 text-center">
            <p class="text-white text-sm tracking-wide opacity-80">
                Copyright Universitas Merdeka Malang &copy; 2026. All rights reserved.
            </p>
        </div>
    </footer>

</body>

</html>
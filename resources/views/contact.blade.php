<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact PUSIM - Universitas Merdeka Malang</title>
    
    <link rel="icon" type="image/x-icon" href="https://laravel.com/img/favicon/favicon-32x32.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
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

        .contact-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
            padding: 2rem;
            transition: transform 0.3s ease;
            border-top: 4px solid #206d94;
        }

        .contact-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 font-sans flex flex-col min-h-screen">

    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <img src="OIP.jpeg" alt="Logo" class="h-12 w-auto">
                <h1 class="font-bold text-lg tracking-tight text-gray-800 uppercase hidden md:block border-l-2 border-gray-200 pl-3">
                    Universitas Merdeka Malang
                </h1>
            </div>
            <nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold text-gray-600">
                <a href="/" class="hover:text-unmerBlue">Beranda</a>
                <a href="#" class="hover:text-unmerBlue">Profil</a>
                <a href="#" class="hover:text-unmerBlue">Layanan</a>
                <a href="#" class="hover:text-unmerBlue">Sistem Informasi</a>
                <a href="/panduan" class="hover:text-unmerBlue">Panduan</a>
                <a href="/contact" class="text-unmerBlue border-b-2 border-unmerBlue pb-1">Contact</a>
            </nav>
            <div class="relative hidden sm:block">
                <input type="text" placeholder="Cari..." class="pl-4 pr-10 py-2 bg-gray-100 border-transparent rounded-full focus:bg-white focus:ring-2 focus:ring-unmerBlue text-sm w-48 transition-all outline-none">
            </div>
        </div>
    </header>

    <section class="relative h-[450px] flex items-center justify-center text-center">
        <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" style="background-image: url('unmer.jpg');">
            <div class="absolute inset-0 hero-overlay"></div>
        </div>
        <div class="relative z-10 px-6">
            <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-3">Hubungi Kami</h2>
            <p class="text-gray-200 text-lg md:text-xl font-medium">Layanan Teknologi Informasi Terpadu</p>
        </div>
    </section>

    <main class="flex-grow container mx-auto px-4 py-16 bg-white">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-6xl mx-auto">

            <div class="contact-card text-center">
                <div class="w-12 h-12 bg-blue-50 text-unmerBlue rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h4 class="font-bold text-unmerBlue text-sm tracking-widest uppercase mb-2">Alamat</h4>
                <p class="text-gray-600 text-sm leading-relaxed">
                    Gedung Rektorat Lt. 1, Universitas Merdeka Malang<br>
                    Jl. Terusan Raya Dieng No. 62-64, Malang
                </p>
            </div>

            <div class="contact-card text-center">
                <div class="w-12 h-12 bg-blue-50 text-unmerBlue rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </div>
                <h4 class="font-bold text-unmerBlue text-sm tracking-widest uppercase mb-2">Telepon</h4>
                <p class="text-gray-700 text-xl font-bold">0341-568395</p>
            </div>

            <div class="contact-card text-center">
                <div class="w-12 h-12 bg-blue-50 text-unmerBlue rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h4 class="font-bold text-unmerBlue text-sm tracking-widest uppercase mb-2">Jam Kerja</h4>
                <p class="text-gray-700 font-semibold text-sm">Senin - Jumat</p>
                <p class="text-gray-600 text-sm italic">07.30 - 15.00 WIB</p>
            </div>

        </div>
    </main>

    <footer class="bg-black py-8">
        <div class="container mx-auto px-4 text-center">
            <p class="text-white text-sm opacity-80">
                Copyright Universitas Merdeka Malang &copy; 2026. All rights reserved.
            </p>
        </div>
    </footer>

</body>
</html>
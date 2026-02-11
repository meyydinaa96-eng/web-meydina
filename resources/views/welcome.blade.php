<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Informasi PUSIM - Universitas Merdeka Malang</title>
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
                        unmerOrange: '#f97316',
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
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7));
        }

        .sisfo-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            border: 1px solid #f1f5f9;
        }

        .sisfo-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px -10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body class="bg-gray-50 text-gray-800 font-sans flex flex-col min-h-screen">

    <header class="bg-white border-b border-gray-100 sticky top-0 z-50">
        <div class="container mx-auto px-4 py-3 flex items-center justify-between">

            <div class="flex items-center space-x-3">
                <img src="oip.jpeg" alt="" class="h-12 w-auto">
                <h1
                    class="font-bold text-lg tracking-tight text-gray-800 uppercase hidden md:block border-l-2 border-gray-200 pl-3">
                    Universitas Merdeka Malang
                </h1>
            </div>

            <nav class="hidden lg:flex items-center space-x-6 text-sm font-semibold text-gray-600">
                <a href="beranda1.html" class="hover:text-unmerBlue transition-colors">Beranda</a>
                <a href="profil.html" class="hover:text-unmerBlue transition-colors">Profil</a>
                <a href="layanan.html" class="hover:text-unmerBlue transition-colors">Layanan</a>
                <a href="#" class="text-unmerBlue border-b-2 border-unmerBlue pb-1">Sistem Informasi</a>
                <a href="panduan.html" class="hover:text-unmerBlue transition-colors">Panduan</a>
                <a href="contact1.html" class="hover:text-unmerBlue transition-colors">Contact</a>
            </nav>

            <div class="relative hidden sm:block">
                <input type="text" placeholder="Cari..."
                    class="pl-4 pr-10 py-2 bg-gray-100 border-transparent rounded-full focus:bg-white focus:ring-2 focus:ring-unmerBlue text-sm w-48 transition-all outline-none">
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
            <h2 class="text-4xl md:text-5xl font-extrabold text-white mb-4 leading-tight uppercase">
                Ekosistem Digital
            </h2>
            <p class="text-gray-200 text-lg md:text-xl font-medium tracking-wide uppercase">
                Sistem Informasi Terintegrasi UNMER Malang
            </p>
        </div>
    </section>

    <main class="flex-grow container mx-auto px-4 py-20 max-w-6xl">

        <div class="border-l-8 border-unmerOrange pl-6 mb-16">
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-800 uppercase leading-tight">
                Layanan Sistem Informasi <br> Institusi
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
            <div class="sisfo-card p-10 border-t-4 border-unmerBlue">
                <div class="flex items-center space-x-5 mb-8">
                    <div class="p-4 bg-blue-50 rounded-2xl text-unmerBlue">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 leading-tight">SIAKAD <br><span
                            class="text-sm font-medium text-gray-400 uppercase tracking-widest">Sistem Informasi
                            Akademik</span></h3>
                </div>
                <p class="text-gray-600 leading-relaxed text-lg text-justify">
                    Memberikan kemudahan bagi Dosen dalam mengelola nilai dan bagi Mahasiswa dalam pengisian Kartu
                    Rencana Studi (KRS) serta memantau perkembangan akademik secara real-time melalui platform yang
                    stabil dan responsif.
                </p>
            </div>

            <div class="sisfo-card p-10 border-t-4 border-green-500">
                <div class="flex items-center space-x-5 mb-8">
                    <div class="p-4 bg-green-50 rounded-2xl text-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-800 leading-tight">SISFO PEG <br><span
                            class="text-sm font-medium text-gray-400 uppercase tracking-widest">Sistem Informasi
                            Kepegawaian</span></h3>
                </div>
                <p class="text-gray-600 leading-relaxed text-lg text-justify">
                    Dirancang untuk mempermudah pengelolaan data SDM universitas, mulai dari administrasi kepangkatan
                    hingga pemantauan kinerja pegawai secara transparan, akurat, dan terpusat dalam satu basis data.
                </p>
            </div>
        </div>

        <div class="mt-24 text-center">
            <div class="inline-block p-1 bg-gradient-to-r from-unmerBlue to-unmerOrange rounded-full mb-6">
                <div class="bg-gray-50 px-6 py-2 rounded-full">
                    <span class="text-unmerBlue font-bold tracking-widest uppercase text-xs">Komitmen PUSIM</span>
                </div>
            </div>
            <p class="text-gray-500 text-xl italic leading-relaxed max-w-3xl mx-auto">
                "PUSIM berkomitmen penuh untuk terus berinovasi dalam meningkatkan kualitas dan efisiensi layanan
                digital demi kemajuan ekosistem pendidikan di Universitas Merdeka Malang."
            </p>
        </div>
    </main>

    <footer class="bg-black py-8 mt-auto">
        <div class="container mx-auto px-4 text-center">
            <p class="text-white text-sm tracking-wide opacity-80">
                Copyright Universitas Merdeka Malang &copy; 2026. All rights reserved.
            </p>
        </div>
    </footer>

</body>

</html>
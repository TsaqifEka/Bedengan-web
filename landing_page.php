<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bumi Perkemahan Bedengan</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'sans': ['Inter', 'sans-serif'],
                        'serif': ['Garamond', 'serif'],
                    },
                    colors: {
                        'brand-green': '#0A381F',
                        'brand-light-green': '#2E8B57',
                    }
                }
            }
        }
    </script>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700&display=swap" rel="stylesheet">
    
    <style>
        /* Menambahkan style untuk background image di hero section */
        .hero-bg {
            /* Ganti 'path/to/your/image.jpg' dengan path gambar Anda */
            /* Dalam Laravel, Anda akan menggunakan: url('{{ asset('images/camping-forest.jpg') }}') */
            background-image: url('https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?q=80&w=2070&auto=format&fit=crop');
        }
    </style>
</head>
<body class="bg-white font-sans">

    <header class="bg-black/30 fixed top-0 left-0 right-0 z-50 transition-all duration-300" id="navbar">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div>
                <a href="#" class="text-white text-xl font-bold">Bedengan</a>
            </div>
            <div class="hidden md:flex items-center space-x-8">
                <a href="#beranda" class="text-white hover:text-green-300 transition-colors duration-300">Beranda</a>
                <a href="#tiket" class="text-white hover:text-green-300 transition-colors duration-300">Tiket</a>
                <a href="#sewa" class="text-white hover:text-green-300 transition-colors duration-300">Sewa Alat</a>
                <a href="#tentang" class="text-white hover:text-green-300 transition-colors duration-300">Tentang</a>
                <a href="#galeri" class="text-white hover:text-green-300 transition-colors duration-300">Galeri</a>
            </div>
            <div>
                <a href="#kontak" class="bg-brand-light-green text-white px-5 py-2 rounded-full hover:bg-green-600 transition-all duration-300 transform hover:scale-105">
                    Kontak
                </a>
            </div>
        </nav>
    </header>

    <main>
        <section id="beranda" class="hero-bg h-screen bg-cover bg-center flex flex-col justify-center items-center text-white text-center">
            <div class="bg-black/40 p-10 rounded-lg">
                <h1 class="text-4xl md:text-6xl font-serif font-bold mb-4">Selamat datang di <br> <span class="text-green-300">Bumi Perkemahan Bedengan</span></h1>
                <p class="max-w-2xl mx-auto mb-8">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit. Maecenas porttitor congue massa. Fusce Phesellus, mi. Morbi tempor, magna quis varius posuere.
                </p>
                <div class="space-x-4">
                    <a href="#tiket" class="bg-brand-light-green text-white px-8 py-3 rounded-full text-lg font-semibold hover:bg-green-600 transition-all duration-300 transform hover:scale-105">
                        Lihat Tiket
                    </a>
                    <a href="#galeri" class="bg-transparent border-2 border-white text-white px-8 py-3 rounded-full text-lg font-semibold hover:bg-white hover:text-black transition-all duration-300 transform hover:scale-105">
                        Galeri
                    </a>
                </div>
            </div>
        </section>

        <section id="tiket" class="py-20 bg-gray-50">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Harga Tiket Masuk</h2>
                <p class="text-gray-600 mb-12">Nikmati keindahan alam dengan harga yang terjangkau di kantong anda.</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
                    <div class="bg-white rounded-xl shadow-lg p-8 text-left flex flex-col transition-transform duration-300 hover:scale-105">
                        <div class="mb-6">
                            <h3 class="text-2xl font-bold text-gray-800">Kunjungan Harian</h3>
                            <p class="text-3xl font-bold text-brand-light-green mt-2">Rp 10.000,00<span class="text-lg font-normal text-gray-500">/orang</span></p>
                        </div>
                        <ul class="space-y-4 mb-8 flex-grow">
                            <li class="flex items-center">
                                <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Akses area camping</span>
                            </li>
                            <li class="flex items-center">
                                 <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Toilet bersih</span>
                            </li>
                            <li class="flex items-center">
                                 <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Spot foto-foto</span>
                            </li>
                            <li class="flex items-center text-gray-400">
                                <svg class="w-6 h-6 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                <span>Parkir</span>
                            </li>
                        </ul>
                        <a href="#" class="w-full text-center bg-brand-light-green text-white py-3 rounded-lg font-semibold hover:bg-green-600 transition-all duration-300 transform hover:scale-105">
                            Pilih Tiket
                        </a>
                    </div>

                    <div class="bg-white rounded-xl shadow-lg p-8 text-left flex flex-col transition-transform duration-300 hover:scale-105">
                        <div class="mb-6">
                            <h3 class="text-2xl font-bold text-gray-800">Camping Overnight</h3>
                            <p class="text-3xl font-bold text-brand-light-green mt-2">Rp 20.000,00<span class="text-lg font-normal text-gray-500">/orang</span></p>
                        </div>
                        <ul class="space-y-4 mb-8 flex-grow">
                             <li class="flex items-center">
                                <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Akses semua fasilitas harian</span>
                            </li>
                            <li class="flex items-center">
                                 <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Keamanan 24 jam</span>
                            </li>
                            <li class="flex items-center">
                                 <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Akses camping semalam</span>
                            </li>
                             <li class="flex items-center">
                                <svg class="w-6 h-6 text-green-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                <span>Sunset & sunrise view</span>
                            </li>
                        </ul>
                        <a href="#" class="w-full text-center bg-brand-light-green text-white py-3 rounded-lg font-semibold hover:bg-green-600 transition-all duration-300 transform hover:scale-105">
                            Pilih Tiket
                        </a>
                    </div>
                </div>
            </div>
        </section>
        
        <section id="fasilitas" class="py-20 bg-brand-green">
            <div class="container mx-auto px-6 text-center">
                <h2 class="text-3xl md:text-4xl font-bold text-white mb-2">Fasilitas Lengkap</h2>
                <p class="text-gray-300 mb-12">Nikmati semua fasilitas kami dengan harga yang terjangkau di kantong anda.</p>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    <div class="bg-green-900/50 aspect-square rounded-lg flex items-center justify-center p-4 transition-transform duration-300 hover:scale-105 hover:bg-green-900/80"><span class="text-white">Fasilitas 1</span></div>
                    <div class="bg-green-900/50 aspect-square rounded-lg flex items-center justify-center p-4 transition-transform duration-300 hover:scale-105 hover:bg-green-900/80"><span class="text-white">Fasilitas 2</span></div>
                    <div class="bg-green-900/50 aspect-square rounded-lg flex items-center justify-center p-4 transition-transform duration-300 hover:scale-105 hover:bg-green-900/80"><span class="text-white">Fasilitas 3</span></div>
                    <div class="bg-green-900/50 aspect-square rounded-lg flex items-center justify-center p-4 transition-transform duration-300 hover:scale-105 hover:bg-green-900/80"><span class="text-white">Fasilitas 4</span></div>
                    <div class="bg-green-900/50 aspect-square rounded-lg flex items-center justify-center p-4 transition-transform duration-300 hover:scale-105 hover:bg-green-900/80"><span class="text-white">Fasilitas 5</span></div>
                    <div class="bg-green-900/50 aspect-square rounded-lg flex items-center justify-center p-4 transition-transform duration-300 hover:scale-105 hover:bg-green-900/80"><span class="text-white">Fasilitas 6</span></div>
                </div>
            </div>
        </section>

    </main>

    <footer class="bg-gray-800 text-white py-6">
        <div class="container mx-auto px-6 text-center">
            <p>&copy; 2025 Bumi Perkemahan Bedengan. All Rights Reserved.</p>
        </div>
    </footer>

    <script>
        const navbar = document.getElementById('navbar');
        window.onscroll = function() {
            if (window.pageYOffset > 50) {
                navbar.classList.remove('bg-black/30');
                navbar.classList.add('bg-brand-green');
            } else {
                navbar.classList.add('bg-black/30');
                navbar.classList.remove('bg-brand-green');
            }
        };
    </script>
</body>
</html>
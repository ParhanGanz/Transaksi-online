<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Transaksi Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-800">

    <nav class="bg-white shadow-lg fixed w-full z-20 top-0 transition-all duration-300">
        <div class="container mx-auto flex justify-between items-center py-4 px-6">
            <h1 class="text-3xl font-extrabold text-blue-600">
                Transaksi<span class="text-indigo-800">Online</span>
            </h1>
            <div>
                <a href="{{ url('/dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-blue-600 text-white rounded-full shadow-lg hover:bg-blue-700 hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1" data-aos="fade-down" data-aos-delay="500">
                    <i class="fas fa-chart-line"></i> Dashboard Parhan Store
                </a>
            </div>
        </div>
    </nav>

    <section class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 pt-32">
        <div class="container mx-auto flex flex-col md:flex-row items-center px-6 gap-12">
            
            <div class="md:w-1/2 space-y-6" data-aos="fade-right" data-aos-duration="1500">
                <h2 class="text-6xl font-black text-gray-900 leading-tight">
                    Transaksi <span class="text-blue-600">Cepat</span>, <br class="hidden sm:inline">
                    Belanja <span class="text-green-600">Terpercaya</span>.
                </h2>
                <p class="text-lg text-gray-600 leading-relaxed">
                    Nikmati pengalaman belanja modern dengan kecepatan, keamanan, dan kenyamanan terbaik. Ribuan produk berkualitas siap menanti Anda dengan proses transaksi yang mudah dan aman.
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-2 px-8 py-4 bg-blue-600 text-white font-semibold rounded-full shadow-lg hover:bg-blue-700 hover:scale-105 transition-all duration-300 transform hover:-rotate-1">
                        <i class="fas fa-shopping-cart"></i> Mulai Belanja
                    </a>
                    <a href="#fitur" class="inline-flex items-center gap-2 px-8 py-4 bg-gray-200 text-gray-800 font-semibold rounded-full hover:bg-gray-300 hover:scale-105 transition-all duration-300">
                        <i class="fas fa-info-circle"></i> Lihat Fitur
                    </a>
                </div>
            </div>

            <div class="md:w-1/2 mt-10 md:mt-0 flex justify-center" data-aos="fade-left" data-aos-duration="1500">
                <img src="https://img.freepik.com/free-vector/ecommerce-concept-illustration_114360-828.jpg" 
                     alt="Ilustrasi Transaksi Online" 
                     class="w-[450px] h-auto rounded-3xl shadow-2xl transform rotate-3 hover:rotate-0 transition-transform duration-500">
            </div>
        </div>
    </section>

    <section id="fitur" class="py-24 bg-white">
        <div class="container mx-auto text-center px-6">
            <h3 class="text-4xl font-bold text-gray-900 mb-16" data-aos="zoom-in" data-aos-once="true">
                Kenapa Pilih <span class="text-blue-600">Kami</span>?
            </h3>
            
            <div class="grid md:grid-cols-3 gap-12">
                <div class="p-8 bg-gray-50 rounded-3xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 transform" data-aos="fade-up" data-aos-delay="100">
                    <div class="text-5xl text-blue-500 mb-4 animate-bounce-icon">
                        <i class="fas fa-mouse-pointer"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Belanja Mudah</h4>
                    <p class="text-gray-500">Antarmuka pengguna yang intuitif, hanya butuh beberapa klik untuk menyelesaikan transaksi.</p>
                </div>
                <div class="p-8 bg-gray-50 rounded-3xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 transform" data-aos="fade-up" data-aos-delay="300">
                    <div class="text-5xl text-green-500 mb-4 animate-bounce-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Keamanan Terjamin</h4>
                    <p class="text-gray-500">Data pribadi dan transaksi Anda terlindungi dengan enkripsi SSL tingkat tinggi.</p>
                </div>
                <div class="p-8 bg-gray-50 rounded-3xl shadow-xl hover:shadow-2xl hover:scale-105 transition-all duration-300 transform" data-aos="fade-up" data-aos-delay="500">
                    <div class="text-5xl text-yellow-500 mb-4 animate-bounce-icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h4 class="text-xl font-bold text-gray-800 mb-2">Pengiriman Kilat</h4>
                    <p class="text-gray-500">Produk Anda akan sampai dengan cepat berkat kerja sama kami dengan kurir terpercaya.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 bg-gradient-to-r from-blue-700 to-indigo-800 text-white text-center">
        <h3 class="text-4xl font-bold mb-4" data-aos="zoom-in" data-aos-once="true">
            Siap untuk Pengalaman Belanja Terbaik?
        </h3>
        <p class="mb-8 text-xl" data-aos="fade-up" data-aos-once="true">
            Bergabunglah dengan ribuan pelanggan puas dan nikmati kemudahannya sekarang!
        </p>
        <a href="{{ route('transactions.index') }}" class="px-10 py-5 bg-white text-blue-700 font-black rounded-full shadow-2xl hover:bg-gray-100 hover:scale-110 transition-all duration-300 transform hover:rotate-2" data-aos="fade-up" data-aos-once="true">
            <i class="fas fa-bolt"></i> Belanja Sekarang!
        </a>
    </section>

    <footer class="bg-gray-900 text-white text-center py-6">
        <div class="container mx-auto px-6">
            <p class="text-gray-400 text-sm">
                &copy; {{ date('Y') }} TransaksiOnline. Semua Hak Dilindungi.
            </p>
        </div>
    </footer>

    <style>
        .animate-bounce-icon {
            animation: bounce-icon 2s ease-in-out infinite;
        }
        @keyframes bounce-icon {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }
    </style>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1200,
            once: false,
        });
    </script>

</body>
</html>
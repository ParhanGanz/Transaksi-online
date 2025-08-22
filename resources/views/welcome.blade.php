<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Transaksi Online</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- AOS Animate -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans antialiased">

    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed w-full z-10 top-0">
        <div class="container mx-auto flex justify-between items-center py-4 px-6">
            <h1 class="text-2xl font-bold text-blue-600">Transaksi<span class="text-gray-800">Online</span></h1>
            <div>
                <a href="{{ url('/dashboard') }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition" data-aos="fade-up"">Dashboard Hanz Store</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center justify-center bg-gradient-to-r from-blue-50 to-white pt-24">
        <div class="container mx-auto flex flex-col md:flex-row items-center px-6">
            
            <!-- Text -->
            <div class="md:w-1/2 space-y-6" data-aos="fade-right">
                <h2 class="text-5xl font-extrabold text-gray-900 leading-tight">
                    Transaksi <span class="text-blue-600">Mudah</span>,  
                    Belanja <span class="text-green-500">Aman</span>
                </h2>
                <p class="text-lg text-gray-600">
                    Nikmati pengalaman belanja modern dengan kecepatan, keamanan, dan kenyamanan terbaik.  
                    Ribuan produk siap menunggu Anda!
                </p>
                <div class="flex gap-4">
                    <a href="{{ route('transactions.index') }}" class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">Mulai Belanja</a>
                    <a href="#fitur" class="px-6 py-3 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">Lihat Fitur</a>
                </div>
            </div>

            <!-- Image -->
            <div class="md:w-1/2 mt-10 md:mt-0 flex justify-center" data-aos="fade-left">
                <img src="https://img.freepik.com/free-vector/ecommerce-concept-illustration_114360-828.jpg" 
                     alt="Transaksi Online" 
                     class="w-[420px] rounded-xl shadow-lg">
            </div>
        </div>
    </section>

    <!-- Fitur Section -->
    <section id="fitur" class="py-20 bg-white">
        <div class="container mx-auto text-center px-6">
            <h3 class="text-3xl font-bold text-gray-800 mb-12" data-aos="zoom-in">Kenapa Pilih Kami?</h3>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="p-6 bg-gray-50 rounded-xl shadow hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="100">
                    <img src="https://img.icons8.com/color/96/shopping-cart.png" class="mx-auto mb-4">
                    <h4 class="text-xl font-semibold text-gray-700 mb-2">Belanja Mudah</h4>
                    <p class="text-gray-500">Hanya beberapa klik untuk menemukan produk yang Anda butuhkan.</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-xl shadow hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="200">
                    <img src="https://img.icons8.com/color/96/lock--v1.png" class="mx-auto mb-4">
                    <h4 class="text-xl font-semibold text-gray-700 mb-2">Keamanan Terjamin</h4>
                    <p class="text-gray-500">Data dan transaksi Anda dilindungi dengan enkripsi tingkat tinggi.</p>
                </div>
                <div class="p-6 bg-gray-50 rounded-xl shadow hover:shadow-lg transition" data-aos="fade-up" data-aos-delay="300">
                    <img src="https://img.icons8.com/color/96/delivery.png" class="mx-auto mb-4">
                    <h4 class="text-xl font-semibold text-gray-700 mb-2">Pengiriman Cepat</h4>
                    <p class="text-gray-500">Produk langsung dikirim dengan layanan kurir terpercaya.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-gradient-to-r from-blue-600 to-blue-500 text-white text-center">
        <h3 class="text-3xl font-bold mb-4" data-aos="zoom-in">Siap Mulai Belanja?</h3>
        <p class="mb-6 text-lg" data-aos="fade-up">Dapatkan pengalaman transaksi online terbaik hanya di sini.</p>
        <a href="{{ route('transactions.index') }}" class="px-8 py-4 bg-white text-blue-600 font-semibold rounded-lg shadow hover:bg-gray-100 transition" data-aos="fade-up">Belanja Sekarang</a>
    </section>

    <!-- Footer -->
    <footer class="bg-white shadow text-center py-6">
        <p class="text-gray-500 text-sm">© 2025 TransaksiOnline. Semua Hak Dilindungi.</p>
    </footer>

    <!-- AOS Script -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
      AOS.init({
        duration: 1200,
        once: true,
      });
    </script>
</body>
</html>
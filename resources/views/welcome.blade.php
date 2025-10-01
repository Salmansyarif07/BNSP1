<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Grand Palace Hotel</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            scroll-behavior: smooth;
            background-color: #1a1a1a;
            color: #e0e0e0;
        }
        .bg-card {
            background-color: #2c2c2c;
        }
        .parallax {
            background-image: url('https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?q=80&w=1770&auto=format&fit=crop');
            background-attachment: fixed;
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
        .glass {
            backdrop-filter: blur(10px);
            background-color: rgba(26, 26, 26, 0.7);
        }
        .animate-fade-in-up {
            animation: fadeInUp 0.8s ease-out;
            animation-fill-mode: forwards;
            opacity: 0;
        }
        @keyframes fadeInUp {
            from {
                transform: translateY(20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .price-table th, .price-table td {
            padding: 1.25rem;
            text-align: left;
            border-bottom: 1px solid #3d3d3d;
        }
        .price-table tr:hover {
            background-color: #3d3d3d;
            transition: background-color 0.3s ease;
        }
    </style>
</head>
<body class="bg-gray-900 text-white overflow-x-hidden">

    <nav class="fixed w-full z-50 glass transition-all duration-300 shadow-xl">
        <div class="container mx-auto px-6 py-4 flex items-center justify-between">
            <a href="#" class="text-3xl font-bold text-yellow-400">
                GRAND PALACE
            </a>
            <div class="hidden md:flex space-x-8">
                <a href="#home" class="hover:text-yellow-400 transition-colors">Beranda</a>
                <a href="#rooms" class="hover:text-yellow-400 transition-colors">Kamar</a>
                <a href="#pricing" class="hover:text-yellow-400 transition-colors">Harga</a>
                <a href="#about" class="hover:text-yellow-400 transition-colors">Tentang</a>
            </div>
        </div>
    </nav>

    <section id="home" class="relative min-h-screen flex items-center justify-center parallax">
        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-transparent to-[#1a1a1a] opacity-90"></div>
        <div class="container mx-auto px-6 text-center relative z-10">
            <h1 class="text-5xl md:text-7xl font-bold mb-6 text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 to-yellow-200 animate-fade-in-up">
                GRAND PALACE HOTEL
            </h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90 animate-fade-in-up delay-100">
                Kemewahan dan Kenyamanan dalam Setiap Momen
            </p>
            <div class="animate-fade-in-up delay-200">
                <a href="#rooms" class="inline-block border-2 border-yellow-400 text-yellow-400 px-10 py-4 rounded-full font-bold text-lg hover:bg-yellow-400 hover:text-black transform hover:scale-105 transition-all duration-300 shadow-lg">
                    <i class="fas fa-play mr-2"></i>Pesan Sekarang
                </a>
            </div>
        </div>
    </section>

    <section id="rooms" class="py-20 px-8 md:px-12 bg-[#1a1a1a]">
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-4xl md:text-5xl font-bold mb-4">Pilihan cogan terba</h2>
            <p class="text-lg text-gray-400">Pilih kenyamanan yang sesuai dengan kebutuhan Anda.</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 max-w-7xl mx-auto">
            <div class="bg-card rounded-xl shadow-2xl hover:scale-[1.03] transition-transform duration-500 overflow-hidden animate-fade-in-up delay-200">
                <img class="w-full h-64 object-cover" src="{{ asset('images/Kamar Hotel Hotel Patra.jpg') }}"  alt="Kamar Standar">
                <div class="p-8">
                    <div class="mb-4">
                        <h3 class="text-4xl font-bold text-yellow-400">Standar</h3>
                    </div>
                    <div class="mb-6">
                        <ul class="list-disc list-inside text-gray-300 space-y-2">
                            <li>AC</li>
                            <li>TV</li>
                            <li>Wi-Fi Gratis</li>
                            <li>Kamar Mandi Dalam</li>
                        </ul>
                    </div>
                    <div class="pt-6 border-t border-gray-600">
                        <p class="text-3xl font-extrabold text-yellow-400">Rp 350.000<span class="text-base font-normal text-gray-400">/malam</span></p>
                    </div>
                </div>
            </div>
            <div class="bg-card rounded-xl shadow-2xl hover:scale-[1.03] transition-transform duration-500 overflow-hidden animate-fade-in-up delay-300">
                <img class="w-full h-64 object-cover" src="{{ asset('images/delexu.jpg') }}" alt="Kamar Deluxe">
                <div class="p-8">
                    <div class="mb-4">
                        <h3 class="text-4xl font-bold text-yellow-400">Deluxe</h3>
                    </div>
                    <div class="mb-6">
                        <ul class="list-disc list-inside text-gray-300 space-y-2">
                            <li>AC</li>
                            <li>Smart TV</li>
                            <li>Wi-Fi Kecepatan Tinggi</li>
                            <li>Kamar Mandi Mewah</li>
                        </ul>
                    </div>
                    <div class="pt-6 border-t border-gray-600">
                        <p class="text-3xl font-extrabold text-yellow-400">Rp 500.000<span class="text-base font-normal text-gray-400">/malam</span></p>
                    </div>
                </div>
            </div>
            <div class="bg-card rounded-xl shadow-2xl hover:scale-[1.03] transition-transform duration-500 overflow-hidden animate-fade-in-up delay-400">
                <img class="w-full h-60 object-cover" src="{{ asset('images/Glamour interior photography.jpg') }}" alt="Kamar Eksekutif">
                <div class="p-8">
                    <div class="mb-4">
                        <h3 class="text-4xl font-bold text-yellow-400">Eksekutif</h3>
                    </div>
                    <div class="mb-6">
                        <ul class="list-disc list-inside text-gray-300 space-y-2">
                            <li>AC Sentral</li>
                            <li>Smart TV 4K</li>
                            <li>Wi-Fi Super Cepat</li>
                            <li>Kamar Mandi dengan Bathtub</li>
                            <li>Sarapan Pagi</li>
                        </ul>
                    </div>
                    <div class="pt-6 border-t border-gray-600">
                        <p class="text-3xl font-extrabold text-yellow-400">Rp 750.000<span class="text-base font-normal text-gray-400">/malam</span></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="pricing" class="py-20 px-8 md:px-12 bg-[#212121]">
        <div class="container mx-auto max-w-5xl">
            <div class="text-center mb-16 animate-fade-in-up">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">Daftar Harga Lont</h2>
                <p class="text-lg text-gray-400">Harga terbaik untuk setiap pilihan Anda.</p>
            </div>
            <div class="overflow-x-auto rounded-xl shadow-2xl animate-fade-in-up delay-100">
                <table class="w-full bg-card price-table">
                    <thead>
                        <tr class="bg-gray-700 text-yellow-400 text-lg">
                            <th class="rounded-tl-xl">Jenis Kamar</th>
                            <th>Weekday</th>
                            <th>Weekend</th>
                            <th class="rounded-tr-xl">Hari Libur</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-200">
                        <tr>
                            <td class="font-semibold text-yellow-300">Standar</td>
                            <td>Rp 350.000</td>
                            <td>Rp 450.000</td>
                            <td>Rp 550.000</td>
                        </tr>
                        <tr>
                            <td class="font-semibold text-yellow-300">Deluxe</td>
                            <td>Rp 500.000</td>
                            <td>Rp 650.000</td>
                            <td>Rp 750.000</td>
                        </tr>
                        <tr>
                            <td class="font-semibold text-yellow-300">Eksekutif</td>
                            <td>Rp 750.000</td>
                            <td>Rp 900.000</td>
                            <td>Rp 1.100.000</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <section id="about" class="py-20 px-8 md:px-12 bg-[#1a1a1a]">
        <div class="container mx-auto max-w-4xl">
            <div class="text-center mb-16 animate-fade-in-up">
                <h2 class="text-4xl md:text-5xl font-bold mb-4">Tentang Kami</h2>
                <p class="text-lg text-gray-400">Grand Palace Hotel, tempat di mana setiap detail dirancang untuk kenyamanan Anda.</p>
            </div>
            <div class="bg-card p-10 rounded-xl shadow-2xl animate-fade-in-up delay-100">
                <p class="text-gray-300 leading-relaxed mb-8">
                    Berlokasi strategis di jantung kota, Grand Palace Hotel menawarkan pengalaman menginap tak terlupakan dengan pelayanan kelas satu. Sejak berdiri, kami berkomitmen untuk menyediakan akomodasi terbaik bagi para tamu, baik untuk perjalanan bisnis maupun liburan. Kami bangga dengan fasilitas modern, kamar yang elegan, dan staf yang ramah siap melayani Anda 24 jam.
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 text-gray-200">
                    <div class="flex items-center space-x-4 p-4 rounded-lg bg-gray-700/50 hover:bg-gray-700 transition-colors">
                        <i class="fas fa-phone-alt text-yellow-400 text-2xl"></i>
                        <div>
                            <p class="font-semibold">Telepon</p>
                            <p>+62 812 3456 7890</p>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4 p-4 rounded-lg bg-gray-700/50 hover:bg-gray-700 transition-colors">
                        <i class="fas fa-envelope text-yellow-400 text-2xl"></i>
                        <div>
                            <p class="font-semibold">Email</p>
                            <p>info@grandpalace.com</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-4 col-span-1 md:col-span-2 p-4 rounded-lg bg-gray-700/50 hover:bg-gray-700 transition-colors">
                        <i class="fas fa-map-marker-alt text-yellow-400 text-2xl mt-1"></i>
                        <div>
                            <p class="font-semibold">Alamat</p>
                            <p>Jl. Jendral Sudirman No. 123, Jakarta, Indonesia</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-[#212121] py-8 border-t border-gray-800">
        <div class="container mx-auto text-center text-gray-400">
            <p>&copy; 2024 Grand Palace Hotel. Semua Hak Cipta Dilindungi.</p>
        </div>
    </footer>

</body>
</html>

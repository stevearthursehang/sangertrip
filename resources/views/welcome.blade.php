@extends('layouts.app')

@section('title', 'Beranda - PasangTrip')

@section('content')
<!-- Hero Section -->
<section class="relative bg-cover bg-center h-screen flex items-center" style="background-image: url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
        <h1 class="text-4xl md:text-6xl font-bold mb-4">Selamat Datang di PasangTrip</h1>
        <p class="text-xl md:text-2xl mb-8 max-w-3xl mx-auto">
            Platform reservasi terpercaya untuk pendakian gunung, diving, dan petualangan lainnya di Indonesia
        </p>
        <a href="{{ route('destinations') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg text-lg transition duration-300">
            Mulai Reservasi Sekarang
        </a>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Layanan Kami</h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Kami menyediakan semua yang Anda butuhkan untuk petualangan yang tak terlupakan
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <!-- Guide -->
            <div class="text-center p-6 bg-gray-50 rounded-lg hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <img src="https://img.icons8.com/ios-filled/50/000000/mountain-guide.png" alt="Guide" class="w-8 h-8">
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Guide Terlatih</h3>
                <p class="text-gray-600">Guide profesional bersertifikat untuk memastikan keselamatan dan pengalaman terbaik</p>
            </div>

            <!-- Boat -->
            <div class="text-center p-6 bg-gray-50 rounded-lg hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <img src="https://img.icons8.com/ios-filled/50/000000/sail-boat.png" alt="Boat" class="w-8 h-8">
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Kapal Diving</h3>
                <p class="text-gray-600">Armada kapal modern dan aman untuk petualangan diving di spot terbaik</p>
            </div>

            <!-- Hotel -->
            <div class="text-center p-6 bg-gray-50 rounded-lg hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <img src="https://img.icons8.com/ios-filled/50/000000/hotel.png" alt="Hotel" class="w-8 h-8">
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Hotel & Akomodasi</h3>
                <p class="text-gray-600">Pilihan hotel terbaik dengan fasilitas lengkap untuk istirahat yang nyaman</p>
            </div>

            <!-- Porter -->
            <div class="text-center p-6 bg-gray-50 rounded-lg hover:shadow-lg transition duration-300">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <img src="https://img.icons8.com/ios-filled/50/000000/backpack.png" alt="Porter" class="w-8 h-8">
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-2">Porter Berpengalaman</h3>
                <p class="text-gray-600">Porter handal untuk membawa peralatan dan logistik selama perjalanan</p>
            </div>
        </div>
    </div>
</section>

<!-- Destinations Section -->
<section id="destinations" class="py-16 bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Destinasi Populer</h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Jelajahi keindahan alam Indonesia dengan berbagai pilihan destinasi petualangan
            </p>
        </div>

        @if($featuredLocations->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($featuredLocations->take(3) as $location)
                <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                    <img src="https://images.unsplash.com/photo-1464822759844-d150f39b8b3c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="{{ $location->name }}" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $location->name }}</h3>
                        <p class="text-gray-600 mb-4">{{ $location->description ?? 'Destinasi petualangan yang menakjubkan' }}</p>
                        <a href="{{ route('destinations') }}" class="text-blue-600 hover:text-blue-800 font-medium">Pesan Sekarang →</a>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Mountain Climbing -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                    <img src="https://images.unsplash.com/photo-1464822759844-d150f39b8b3c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Mountain Climbing" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Pendakian Gunung</h3>
                        <p class="text-gray-600 mb-4">Taklukkan puncak-puncak tertinggi Indonesia dengan guide profesional</p>
                        <a href="{{ route('destinations') }}" class="text-blue-600 hover:text-blue-800 font-medium">Pesan Sekarang →</a>
                    </div>
                </div>

                <!-- Diving -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Diving" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Diving & Snorkeling</h3>
                        <p class="text-gray-600 mb-4">Jelajahi keindahan bawah laut dengan spot diving terbaik di Indonesia</p>
                        <a href="{{ route('destinations') }}" class="text-blue-600 hover:text-blue-800 font-medium">Pesan Sekarang →</a>
                    </div>
                </div>

                <!-- General Adventure -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80" alt="Adventure" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Petualangan Umum</h3>
                        <p class="text-gray-600 mb-4">Berbagai aktivitas petualangan untuk semua tingkat kesulitan</p>
                        <a href="{{ route('destinations') }}" class="text-blue-600 hover:text-blue-800 font-medium">Pesan Sekarang →</a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- CTA Section -->
<section id="booking" class="py-16 bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">Siap untuk Petualangan?</h2>
        <p class="text-xl mb-8 max-w-2xl mx-auto">
            Mulai rencanakan perjalanan impian Anda sekarang. Reservasi mudah, aman, dan terpercaya.
        </p>
        <div class="space-x-4">
            <a href="{{ route('register') }}" class="bg-white text-blue-600 hover:bg-gray-100 font-bold py-3 px-8 rounded-lg text-lg transition duration-300">
                Daftar Akun
            </a>
            <a href="{{ route('promotions') }}" class="border-2 border-white text-white hover:bg-white hover:text-blue-600 font-bold py-3 px-8 rounded-lg text-lg transition duration-300">
                Lihat Promosi
            </a>
        </div>
    </div>
</section>
@endsection

@extends('layouts.app')

@section('title', 'Destinasi - PasangTrip')

@section('content')
<div class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Destinasi Petualangan</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Jelajahi keindahan alam Indonesia dengan berbagai pilihan destinasi petualangan yang menakjubkan
            </p>
        </div>

        <!-- Activity Types -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-16">
            <!-- Mountain Climbing -->
            <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                <img src="https://images.unsplash.com/photo-1464822759844-d150f39b8b3c?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Mountain Climbing" class="w-full h-64 object-cover">
                <div class="p-6">
                    <h3 class="text-2xl font-semibold text-gray-900 mb-2">Pendakian Gunung</h3>
                    <p class="text-gray-600 mb-4">Taklukkan puncak-puncak tertinggi Indonesia dengan guide profesional dan peralatan lengkap</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-blue-600">Mulai dari Rp 500.000</span>
                        <a href="#booking" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300">Reservasi</a>
                    </div>
                </div>
            </div>

            <!-- Diving -->
            <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Diving" class="w-full h-64 object-cover">
                <div class="p-6">
                    <h3 class="text-2xl font-semibold text-gray-900 mb-2">Diving & Snorkeling</h3>
                    <p class="text-gray-600 mb-4">Jelajahi keindahan bawah laut dengan spot diving terbaik di Raja Ampat, Bali, dan Lombok</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-blue-600">Mulai dari Rp 750.000</span>
                        <a href="#booking" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300">Reservasi</a>
                    </div>
                </div>
            </div>

            <!-- General Adventure -->
            <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80" alt="Adventure" class="w-full h-64 object-cover">
                <div class="p-6">
                    <h3 class="text-2xl font-semibold text-gray-900 mb-2">Petualangan Umum</h3>
                    <p class="text-gray-600 mb-4">Berbagai aktivitas petualangan untuk semua tingkat kesulitan dari hiking hingga rafting</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-blue-600">Mulai dari Rp 300.000</span>
                        <a href="#booking" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition duration-300">Reservasi</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dynamic Locations by Type -->
        @if($mountains->count() > 0)
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Destinasi Gunung</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($mountains as $location)
                <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                    <img src="https://images.unsplash.com/photo-1464822759844-d150f39b8b3c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="{{ $location->name }}" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $location->name }}</h4>
                        <p class="text-gray-600 text-sm mb-3">{{ $location->description ?? 'Destinasi pendakian yang menantang' }}</p>
                        <a href="#booking" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Reservasi →</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($beaches->count() > 0)
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Destinasi Pantai & Diving</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($beaches as $location)
                <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="{{ $location->name }}" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $location->name }}</h4>
                        <p class="text-gray-600 text-sm mb-3">{{ $location->description ?? 'Destinasi diving dan snorkeling yang indah' }}</p>
                        <a href="#booking" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Reservasi →</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if($others->count() > 0)
        <div class="mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Destinasi Lainnya</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($others as $location)
                <div class="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition duration-300">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="{{ $location->name }}" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h4 class="text-lg font-semibold text-gray-900 mb-2">{{ $location->name }}</h4>
                        <p class="text-gray-600 text-sm mb-3">{{ $location->description ?? 'Destinasi petualangan yang menarik' }}</p>
                        <a href="#booking" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Reservasi →</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Popular Locations -->
        <div class="mt-16">
            <h2 class="text-3xl font-bold text-center text-gray-900 mb-8">Lokasi Populer</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Gunung Bromo" class="w-full h-32 object-cover rounded-lg mb-2">
                    <h4 class="font-semibold">Gunung Bromo</h4>
                    <p class="text-sm text-gray-600">Jawa Timur</p>
                </div>
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1559827260-dc66d52bef19?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Raja Ampat" class="w-full h-32 object-cover rounded-lg mb-2">
                    <h4 class="font-semibold">Raja Ampat</h4>
                    <p class="text-sm text-gray-600">Papua Barat</p>
                </div>
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1537953773345-d172ccf13cf1?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Gunung Rinjani" class="w-full h-32 object-cover rounded-lg mb-2">
                    <h4 class="font-semibold">Gunung Rinjani</h4>
                    <p class="text-sm text-gray-600">NTB</p>
                </div>
                <div class="text-center">
                    <img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Nusa Penida" class="w-full h-32 object-cover rounded-lg mb-2">
                    <h4 class="font-semibold">Nusa Penida</h4>
                    <p class="text-sm text-gray-600">Bali</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Promosi - PasangTrip')

@section('content')
<div class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Promosi & Penawaran Spesial</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Manfaatkan penawaran spesial kami untuk pengalaman petualangan yang tak terlupakan dengan harga terbaik
            </p>
        </div>

        <!-- Featured Promotion -->
        <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl p-8 text-white mb-12">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-center">
                <div>
                    <h2 class="text-3xl font-bold mb-4">Diskon 30% untuk Pendakian Gunung Bromo!</h2>
                    <p class="text-xl mb-6">Nikmati sunrise yang spektakuler di Gunung Bromo dengan paket lengkap termasuk guide, transportasi, dan akomodasi.</p>
                    <div class="flex items-center space-x-4 mb-6">
                        <span class="text-2xl font-bold">Rp 1.500.000</span>
                        <span class="text-lg line-through text-blue-200">Rp 2.000.000</span>
                        <span class="bg-red-500 text-white px-3 py-1 rounded-full text-sm font-semibold">HEMAT 30%</span>
                    </div>
                    <a href="#booking" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition duration-300">Pesan Sekarang</a>
                </div>
                <div>
                    <img src="https://images.unsplash.com/photo-1582213782179-e0d53f98f2ca?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Gunung Bromo" class="rounded-lg shadow-lg">
                </div>
            </div>
        </div>

        <!-- Dynamic Promotions from Database -->
        @if($promotions->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($promotions as $promotion)
                <div class="bg-white rounded-lg overflow-hidden shadow-lg">
                    @if($promotion->file_url)
                        <img src="{{ asset('storage/' . $promotion->file_url) }}" alt="{{ $promotion->title }}" class="w-full h-48 object-cover">
                    @else
                        <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="{{ $promotion->title }}" class="w-full h-48 object-cover">
                    @endif
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $promotion->title }}</h3>
                        <p class="text-gray-600 mb-4">{{ $promotion->description ?? 'Penawaran spesial untuk petualangan Anda' }}</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-lg font-bold text-blue-600">{{ $promotion->social_facebook ?? 'Hubungi Kami' }}</span>
                            </div>
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-sm">PROMO</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <!-- Static Promotions -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Diving Package -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg">
                    <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Diving Package" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Paket Diving Raja Ampat</h3>
                        <p class="text-gray-600 mb-4">3 hari 2 malam diving di surga bawah laut Indonesia</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-lg font-bold text-blue-600">Rp 3.500.000</span>
                                <span class="text-sm text-gray-500 line-through block">Rp 4.000.000</span>
                            </div>
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-sm">HEMAT 12%</span>
                        </div>
                    </div>
                </div>

                <!-- Family Package -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Family Package" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Paket Keluarga Rinjani</h3>
                        <p class="text-gray-600 mb-4">Pendakian ringan untuk seluruh keluarga dengan guide profesional</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-lg font-bold text-blue-600">Rp 2.000.000</span>
                                <span class="text-sm text-gray-500 line-through block">Rp 2.500.000</span>
                            </div>
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-sm">HEMAT 20%</span>
                        </div>
                    </div>
                </div>

                <!-- Student Discount -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg">
                    <img src="https://images.unsplash.com/photo-1464822759844-d150f39b8b3c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Student Discount" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Diskon Mahasiswa</h3>
                        <p class="text-gray-600 mb-4">Tampilkan KTM untuk dapatkan diskon hingga 25%</p>
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-lg font-bold text-blue-600">Diskon hingga 25%</span>
                            </div>
                            <span class="bg-blue-500 text-white px-2 py-1 rounded text-sm">MAHASISWA</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Newsletter Signup -->
        <div class="bg-white rounded-lg shadow-lg p-8 mt-12 text-center">
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Dapatkan Promosi Terbaru</h3>
            <p class="text-gray-600 mb-6">Daftarkan email Anda untuk mendapatkan informasi promosi dan penawaran spesial</p>
            <div class="max-w-md mx-auto flex">
                <input type="email" placeholder="Masukkan email Anda" class="flex-1 px-4 py-2 border border-gray-300 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                <button class="bg-blue-600 text-white px-6 py-2 rounded-r-lg hover:bg-blue-700 transition duration-300">Daftar</button>
            </div>
        </div>
    </div>
</div>
@endsection

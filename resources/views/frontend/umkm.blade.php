@extends('layouts.app')

@section('title', 'UMKM - PasangTrip')

@section('content')
<div class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-4">Dukung UMKM Lokal</h1>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Temukan produk dan jasa dari UMKM lokal yang mendukung kegiatan petualangan dan pariwisata di Indonesia
            </p>
        </div>

        <!-- Dynamic Local Guides -->
        @if($localGuides->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                @foreach($localGuides as $guide)
                <div class="bg-white rounded-lg overflow-hidden shadow-lg">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="{{ $guide->user->name ?? 'Guide Lokal' }}" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $guide->user->name ?? 'Guide Lokal' }}</h3>
                        <p class="text-gray-600 mb-4">{{ $guide->bio ?? 'Guide profesional dari masyarakat lokal' }}</p>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-green-600">Rp {{ number_format($guide->price_per_group, 0, ',', '.') }}/grup</span>
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-sm">{{ $guide->is_verified ? 'TERVERIFIKASI' : 'TERSEDIA' }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <!-- Static UMKM -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mb-12">
                <!-- Local Guide Service -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg">
                    <img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Local Guide" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Guide Lokal Bromo</h3>
                        <p class="text-gray-600 mb-4">Layanan guide profesional dari masyarakat lokal dengan pengalaman 10+ tahun</p>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-green-600">Rp 250.000/hari</span>
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-sm">TERSEDIA</span>
                        </div>
                    </div>
                </div>

                <!-- Local Homestay -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg">
                    <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Homestay" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Homestay Desa Wisata</h3>
                        <p class="text-gray-600 mb-4">Pengalaman menginap di rumah tradisional dengan suasana pedesaan yang autentik</p>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-green-600">Rp 150.000/malam</span>
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-sm">TERSEDIA</span>
                        </div>
                    </div>
                </div>

                <!-- Local Food -->
                <div class="bg-white rounded-lg overflow-hidden shadow-lg">
                    <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="Local Food" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">Kuliner Lokal</h3>
                        <p class="text-gray-600 mb-4">Nikmati hidangan khas daerah dengan bahan-bahan segar dari petani lokal</p>
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-green-600">Rp 50.000/porsi</span>
                            <span class="bg-green-500 text-white px-2 py-1 rounded text-sm">TERSEDIA</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Dynamic UMKM Media Gallery -->
        @if($umkmMedia->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
                @foreach($umkmMedia as $media)
                <div class="bg-white rounded-lg overflow-hidden shadow-lg">
                    @if($media->file_url)
                        <img src="{{ asset('storage/' . $media->file_url) }}" alt="{{ $media->title }}" class="w-full h-32 object-cover">
                    @else
                        <img src="https://images.unsplash.com/photo-1504674900247-0877df9cc836?ixlib=rb-4.0.3&auto=format&fit=crop&w=1000&q=80" alt="{{ $media->title }}" class="w-full h-32 object-cover">
                    @endif
                    <div class="p-4">
                        <h4 class="font-semibold text-gray-900 mb-1">{{ $media->title }}</h4>
                        <p class="text-sm text-gray-600">{{ $media->description ?? 'Produk UMKM lokal' }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif

        <!-- UMKM Categories -->
        <div class="bg-white rounded-lg shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-6 text-center">Kategori UMKM</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center p-4 border border-gray-200 rounded-lg hover:border-blue-300 transition duration-300">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-blue-600 font-bold">🏔️</span>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-1">Guide & Porter</h4>
                    <p class="text-sm text-gray-600">Layanan pendamping perjalanan</p>
                </div>

                <div class="text-center p-4 border border-gray-200 rounded-lg hover:border-blue-300 transition duration-300">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-green-600 font-bold">🏠</span>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-1">Akomodasi</h4>
                    <p class="text-sm text-gray-600">Homestay & penginapan lokal</p>
                </div>

                <div class="text-center p-4 border border-gray-200 rounded-lg hover:border-blue-300 transition duration-300">
                    <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-orange-600 font-bold">🍽️</span>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-1">Kuliner</h4>
                    <p class="text-sm text-gray-600">Makanan & minuman khas</p>
                </div>

                <div class="text-center p-4 border border-gray-200 rounded-lg hover:border-blue-300 transition duration-300">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <span class="text-purple-600 font-bold">🎨</span>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-1">Kerajinan</h4>
                    <p class="text-sm text-gray-600">Souvenir & handicraft</p>
                </div>
            </div>
        </div>

        <!-- Partnership Info -->
        <div class="mt-12 bg-gradient-to-r from-green-600 to-blue-600 rounded-lg p-8 text-white text-center">
            <h3 class="text-2xl font-bold mb-4">Bergabung sebagai Mitra UMKM</h3>
            <p class="text-lg mb-6 max-w-2xl mx-auto">
                Jadilah bagian dari ekosistem pariwisata Indonesia. Kami membantu UMKM lokal berkembang melalui platform digital
            </p>
            <a href="mailto:partnership@pasangtrip.com" class="bg-white text-green-600 px-8 py-3 rounded-lg font-bold hover:bg-gray-100 transition duration-300">
                Hubungi Kami
            </a>
        </div>
    </div>
</div>
@endsection

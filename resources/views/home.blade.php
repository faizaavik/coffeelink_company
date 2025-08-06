@extends('layouts.app')

@section('title', 'Coffeelink - Mengubah Limbah Kopi Menjadi Produk Bernilai Tinggi')

@section('content')
    <!-- Navbar -->
    <nav class="bg-primary shadow-lg sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-amber-600">
                        <path d="M10 2v2"></path>
                        <path d="M14 2v2"></path>
                        <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"></path>
                        <path d="M6 2v2"></path>
                    </svg>
                    <span class="ml-2 text-white font-bold text-xl">COFFEELINK</span>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-6">
                    <a href="#home" class="text-white hover:text-amber-300 transition">Home</a>
                    <a href="#about" class="text-white hover:text-amber-300 transition">Tentang Kami</a>
                    <a href="#visimisi" class="text-white hover:text-amber-300 transition">Visi Misi</a>
                    <a href="#profile" class="text-white hover:text-amber-300 transition">Profil Perusahaan</a>
                    <a href="#products" class="text-white hover:text-amber-300 transition">Produk</a>
                    <div class="relative group">
                        <a href="#" class="text-white hover:text-amber-300 transition">Artikel <i class="fas fa-chevron-down ml-1"></i></a>
                        <div class="absolute top-full left-0 bg-white shadow-lg rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 w-64 md:w-72">
                            @if ($articles->isEmpty())
                                <p class="px-4 py-2 text-gray-700">Belum ada artikel.</p>
                            @else
                                @foreach ($articles as $article)
                                    <a href="{{ route('articles.show', $article->slug) }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-file-alt mr-2"></i>{{ $article->title }}
                                    </a>
                                @endforeach
                            @endif
                            @can('admin-access')
                                <a href="{{ route('admin.articles.create') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 border-t">
                                    <i class="fas fa-plus mr-2"></i>Tambah Artikel
                                </a>
                            @endcan
                        </div>
                    </div>
                    <a href="#gallery" class="text-white hover:text-amber-300 transition">Gallery</a>
                    <a href="#clients" class="text-white hover:text-amber-300 transition">Klien</a>
                    <a href="#events" class="text-white hover:text-amber-300 transition">Event</a>
                    <a href="#contact" class="text-white hover:text-amber-300 transition">Kontak</a>
                    @guest
                        <button onclick="openModal('loginModal')" class="text-white hover:text-amber-300 transition">
                            <i class="fas fa-sign-in-alt mr-1"></i>Login
                        </button>
                    @else
                        <div class="relative group">
                            <button class="text-white hover:text-amber-300 transition">
                                <i class="fas fa-user mr-1"></i>{{ Auth::user()->name }} <i class="fas fa-chevron-down ml-1"></i>
                            </button>
                            <div class="absolute top-full right-0 bg-white shadow-lg rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 w-48 md:w-56">
                                <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-tachometer-alt mr-2"></i>Dashboard
                                </a>
                                @can('admin-access')
                                    <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-cog mr-2"></i>Admin Panel
                                    </a>
                                @endcan
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="block w-full text-left px-4 py-2 text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endguest
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-white" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="md:hidden hidden pb-4">
                <a href="#home" class="block py-2 px-4 text-white hover:text-amber-300">Home</a>
                <a href="#about" class="block py-2 px-4 text-white hover:text-amber-300">Tentang Kami</a>
                <a href="#visimisi" class="block py-2 px-4 text-white hover:text-amber-300">Visi Misi</a>
                <a href="#profile" class="block py-2 px-4 text-white hover:text-amber-300">Profil Perusahaan</a>
                <a href="#products" class="block py-2 px-4 text-white hover:text-amber-300">Produk</a>
                <a href="#gallery" class="block py-2 px-4 text-white hover:text-amber-300">Gallery</a>
                <a href="#clients" class="block py-2 px-4 text-white hover:text-amber-300">Klien</a>
                <a href="#events" class="block py-2 px-4 text-white hover:text-amber-300">Event</a>
                <a href="#contact" class="block py-2 px-4 text-white hover:text-amber-300">Kontak</a>
                @guest
                    <button onclick="openModal('loginModal')" class="block py-2 px-4 text-white hover:text-amber-300">
                        <i class="fas fa-sign-in-alt mr-1"></i>Login
                    </button>
                @else
                    <a href="{{ route('dashboard') }}" class="block py-2 px-4 text-white hover:text-amber-300">Dashboard</a>
                    @can('admin-access')
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 px-4 text-white hover:text-amber-300">Admin Panel</a>
                    @endcan
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="block py-2 px-4 text-white hover:text-amber-300">Logout</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">Mengubah Limbah Kopi Menjadi Produk Bernilai Tinggi</h1>
            <p class="text-lg md:text-xl mb-8">Coffeelink menghadirkan solusi inovatif dengan mengolah limbah kopi menjadi briket, pupuk organik, dan produk kosmetik berkualitas.</p>
            <div class="space-x-4">
                <a href="#products" class="bg-white text-primary py-3 px-6 rounded-lg hover:bg-gray-100 transition">Lihat Produk</a>
                <a href="#contact" class="border-2 border-white text-white py-3 px-6 rounded-lg hover:bg-white hover:text-primary transition">Kontak Kami</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Tentang Kami</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <p class="text-gray-600 mb-6">Coffeelink adalah perusahaan inovatif yang berfokus pada pengolahan limbah kopi menjadi produk ramah lingkungan dan bernilai tinggi. Kami bekerja sama dengan berbagai kedai kopi dan petani untuk menciptakan solusi berkelanjutan.</p>
                    <p class="text-gray-600">Dengan teknologi modern dan komitmen terhadap lingkungan, kami menghasilkan briket kopi sebagai bahan bakar alternatif, pupuk organik untuk pertanian, dan produk kosmetik alami yang aman untuk kulit.</p>
                </div>
                <div>
                    <img src="https://images.unsplash.com/photo-1512568400610-62da28bc8a13" alt="Coffee waste processing" class="rounded-lg shadow-lg w-full h-96 object-cover" loading="lazy">
                </div>
            </div>
        </div>
    </section>

    <!-- Visi Misi Section -->
    <section id="visimisi" class="section bg-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Visi & Misi</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h3 class="text-2xl font-bold mb-4 text-primary">Visi</h3>
                    <p class="text-gray-600">Menjadi pemimpin global dalam pengolahan limbah kopi menjadi produk inovatif yang mendukung keberlanjutan lingkungan dan ekonomi sirkular.</p>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <h3 class="text-2xl font-bold mb-4 text-primary">Misi</h3>
                    <ul class="text-gray-600 list-disc list-inside space-y-2">
                        <li>Mengolah limbah kopi menjadi produk bernilai tinggi.</li>
                        <li>Mendukung petani dan kedai kopi lokal melalui kemitraan.</li>
                        <li>Mempromosikan solusi ramah lingkungan untuk masa depan yang lebih baik.</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Profile Perusahaan Section -->
    <section id="profile" class="section bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Profil Perusahaan</h2>
            <div class="relative timeline">
                <div class="timeline-item left">
                    <div class="timeline-content">
                        <h3 class="text-xl font-bold mb-2">2018 - Pendirian</h3>
                        <p class="text-gray-600">Coffeelink didirikan dengan visi untuk mengolah limbah kopi menjadi produk bernilai tinggi.</p>
                    </div>
                </div>
                <div class="timeline-item right">
                    <div class="timeline-content">
                        <h3 class="text-xl font-bold mb-2">2019 - Kemitraan Pertama</h3>
                        <p class="text-gray-600">Menjalin kemitraan dengan 10 kedai kopi lokal di Bandung.</p>
                    </div>
                </div>
                <div class="timeline-item left">
                    <div class="timeline-content">
                        <h3 class="text-xl font-bold mb-2">2020 - Peluncuran Produk</h3>
                        <p class="text-gray-600">Meluncurkan briket kopi dan pupuk organik pertama kami.</p>
                    </div>
                </div>
                <div class="timeline-item right">
                    <div class="timeline-content">
                        <h3 class="text-xl font-bold mb-2">2022 - Ekspansi</h3>
                        <p class="text-gray-600">Memperluas distribusi ke seluruh Jawa Barat dan Jakarta.</p>
                    </div>
                </div>
                <div class="timeline-item left">
                    <div class="timeline-content">
                        <h3 class="text-xl font-bold mb-2">2024 - Produk Kosmetik</h3>
                        <p class="text-gray-600">Meluncurkan lini produk kosmetik berbahan dasar kopi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="section bg-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Produk Kami</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <i class="fas fa-fire-alt product-icon"></i>
                    <h3 class="text-xl font-bold mb-2">Briket Kopi</h3>
                    <p class="text-gray-600">Bahan bakar alternatif ramah lingkungan yang terbuat dari limbah kopi, cocok untuk industri dan rumah tangga.</p>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <i class="fas fa-seedling product-icon"></i>
                    <h3 class="text-xl font-bold mb-2">Pupuk Organik</h3>
                    <p class="text-gray-600">Pupuk alami berkualitas tinggi untuk meningkatkan hasil pertanian secara berkelanjutan.</p>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6 text-center">
                    <i class="fas fa-spa product-icon"></i>
                    <h3 class="text-xl font-bold mb-2">Produk Kosmetik</h3>
                    <p class="text-gray-600">Perawatan kulit alami berbahan dasar kopi, aman dan ramah lingkungan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Gallery Section with Admin Controls -->
    <section id="gallery" class="section bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center mb-12">
                <h2 class="text-4xl font-bold text-gray-800">Gallery</h2>
                @can('admin-access')
                    <a href="{{ route('admin.gallery.create') }}" class="bg-primary text-white px-4 py-2 rounded-lg hover:bg-secondary transition">
                        <i class="fas fa-plus mr-2"></i>Tambah Gambar
                    </a>
                @endcan
            </div>
            <div class="grid md:grid-cols-3 gap-6">
                @if ($galleryImages->isEmpty())
                    <p class="text-gray-600 col-span-3 text-center">Belum ada gambar di galeri.</p>
                @else
                    @foreach ($galleryImages as $image)
                        <div class="gallery-item relative">
                            <img src="{{ asset('storage/' . $image->path) }}" alt="{{ $image->description ?? 'Gambar Galeri' }}" class="rounded-lg shadow-lg" loading="lazy">
                            <div class="gallery-overlay">
                                <h5 class="text-xl font-bold mb-2">{{ $image->title }}</h5>
                                <p>{{ $image->description ?? 'Tidak ada deskripsi.' }}</p>
                                @can('admin-access')
                                    <div class="mt-4 flex space-x-2">
                                        <a href="{{ route('admin.gallery.edit', $image->id) }}" class="text-white hover:text-amber-300">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{ route('admin.gallery.destroy', $image->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus gambar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-white hover:text-red-300">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                @endcan
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </section>

    <!-- Clients Section -->
    <section id="clients" class="section bg-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Klien Kami</h2>
            <p class="text-center mb-12 text-gray-600">Kami bangga bekerja sama dengan berbagai perusahaan dan organisasi terkemuka</p>
            <div class="flex flex-wrap justify-center items-center gap-6">
                <img src="https://via.placeholder.com/120x80?text=Kedai+Kopi+A" class="client-logo h-20" alt="Logo Kedai Kopi A">
                <img src="https://via.placeholder.com/120x80?text=Kedai+Kopi+B" class="client-logo h-20" alt="Logo Kedai Kopi B">
                <img src="https://via.placeholder.com/120x80?text=Restoran+X" class="client-logo h-20" alt="Logo Restoran X">
                <img src="https://via.placeholder.com/120x80?text=Hotel+Y" class="client-logo h-20" alt="Logo Hotel Y">
                <img src="https://via.placeholder.com/120x80?text=Market+R" class="client-logo h-20" alt="Logo Market R">
                <img src="https://via.placeholder.com/120x80?text=Super+Z" class="client-logo h-20" alt="Logo Super Z">
            </div>
        </div>
    </section>

    <!-- Events Section -->
    <section id="events" class="section bg-white">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Event Kami</h2>
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1515169067868-5387ec356754" alt="Coffee Event" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">Workshop Pengolahan Limbah Kopi</h3>
                        <p class="text-gray-600">10 Oktober 2025, Bandung</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb" alt="Coffee Exhibition" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">Pameran Produk Kopi</h3>
                        <p class="text-gray-600">15 November 2025, Jakarta</p>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1543335787-3a7e4b54cc32" alt="Community Event" class="w-full h-48 object-cover">
                    <div class="p-6">
                        <h3 class="text-xl font-bold mb-2">Komunitas Petani Kopi</h3>
                        <p class="text-gray-600">20 Desember 2025, Yogyakarta</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section bg-gray-100">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-4xl font-bold text-center mb-12 text-gray-800">Kontak Kami</h2>
            <div class="grid md:grid-cols-2 gap-12">
                <div>
                    <div class="contact-info flex items-start mb-6">
                        <div class="contact-icon mr-4">
                            <i class="fas fa-map-marker-alt text-2xl text-primary"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold mb-2">Alamat</h5>
                            <p class="text-gray-600">Jl. Kopi No. 123, Bandung, Jawa Barat 40123</p>
                        </div>
                    </div>
                    <div class="contact-info flex items-start mb-6">
                        <div class="contact-icon mr-4">
                            <i class="fas fa-phone text-2xl text-primary"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold mb-2">Telepon</h5>
                            <p class="text-gray-600">+62 123 4567 8901</p>
                        </div>
                    </div>
                    <div class="contact-info flex items-start mb-6">
                        <div class="contact-icon mr-4">
                            <i class="fas fa-envelope text-2xl text-primary"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold mb-2">Email</h5>
                            <p class="text-gray-600">info@coffeelink.co.id</p>
                        </div>
                    </div>
                    <div class="contact-info flex items-start">
                        <div class="contact-icon mr-4">
                            <i class="fas fa-clock text-2xl text-primary"></i>
                        </div>
                        <div>
                            <h5 class="text-xl font-bold mb-2">Jam Operasional</h5>
                            <p class="text-gray-600">Senin - Jumat: 08.00 - 17.00 WIB</p>
                            <p class="text-gray-600">Sabtu: 08.00 - 14.00 WIB</p>
                        </div>
                    </div>
                </div>
                <div>
                    <div class="bg-white rounded-lg shadow-lg p-8">
                        <h5 class="text-xl font-bold mb-6">Kunjungi Kami</h5>
                        <form id="contactForm">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Nama</label>
                                <input type="text" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" disabled>
                            </div>
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                                <input type="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" disabled>
                            </div>
                            <div class="mb-4">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Subjek</label>
                                <input type="text" name="subject" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" disabled>
                            </div>
                            <div class="mb-6">
                                <label class="block text-gray-700 text-sm font-bold mb-2">Pesan</label>
                                <textarea name="message" rows="5" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" disabled></textarea>
                            </div>
                            <a href="https://www.google.com/maps/search/?api=1&query=Jl.+Kopi+No.+123,+Bandung,+Jawa+Barat+40123" target="_blank" class="w-full bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary transition flex items-center justify-center">
                                <i class="fas fa-map-marked-alt mr-2"></i>Lihat di Google Maps
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">Coffeelink</h3>
                    <p class="text-gray-400">Mengubah limbah kopi menjadi produk bernilai tinggi untuk masa depan yang lebih berkelanjutan.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-white transition">Tentang Kami</a></li>
                        <li><a href="#products" class="text-gray-400 hover:text-white transition">Produk</a></li>
                        <li><a href="#contact" class="text-gray-400 hover:text-white transition">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Kontak</h3>
                    <p class="text-gray-400">Jl. Kopi No. 123, Bandung, Jawa Barat 40123</p>
                    <p class="text-gray-400">+62 123 4567 8901</p>
                    <p class="text-gray-400">info@coffeelink.co.id</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Newsletter</h3>
                    <p class="text-gray-400 mb-4">Dapatkan informasi terbaru dari kami</p>
                    <form id="newsletterForm">
                        @csrf
                        <div class="flex">
                            <input type="email" name="email" class="w-full px-3 py-2 border border-gray-600 rounded-l-lg focus:outline-none focus:border-primary bg-gray-700 text-white" placeholder="Masukkan email Anda" required>
                            <button type="submit" class="bg-primary text-white px-4 py-2 rounded-r-lg hover:bg-secondary transition">
                                <span id="newsletterButtonText">Daftar</span>
                                <svg id="newsletterSpinner" class="animate-spin h-5 w-5 text-white hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                                </svg>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="mt-8 pt-8 border-t border-gray-700 text-center">
                <p class="text-gray-400">&copy; 2025 Coffeelink. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Login Modal -->
    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
        <div class="bg-white rounded-lg p-8 w-full max-w-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Login</h2>
                <button onclick="closeModal('loginModal')" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="loginForm">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="username" name="username" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="password" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" required>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="remember" class="mr-2">
                        <span class="text-sm text-gray-600">Ingat Saya</span>
                    </label>
                </div>
                <button type="submit" class="w-full bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary transition flex items-center justify-center">
                    <span id="loginButtonText">Login</span>
                    <svg id="loginSpinner" class="animate-spin h-5 w-5 text-white ml-2 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                </button>
            </form>
            <p class="mt-4 text-center text-gray-600">
                Belum punya akun? <button onclick="switchModal('loginModal', 'registerModal')" class="text-primary hover:underline">Daftar</button>
            </p>
        </div>
    </div>

    <!-- Register Modal -->
    <div id="registerModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center">
        <div class="bg-white rounded-lg p-8 w-full max-w-md">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Daftar</h2>
                <button onclick="closeModal('registerModal')" class="text-gray-600 hover:text-gray-800">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form id="registerForm">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                    <input type="text" id="fullName" name="name" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                    <input type="email" id="email" name="email" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Username</label>
                    <input type="text" id="regUsername" name="username" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                    <input type="password" id="regPassword" name="password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" required>
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Konfirmasi Password</label>
                    <input type="password" id="confirmPassword" name="password_confirmation" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-primary" required>
                </div>
                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" id="isAdmin" name="is_admin" class="mr-2">
                        <span class="text-sm text-gray-600">Daftar sebagai Admin</span>
                    </label>
                </div>
                <button type="submit" class="w-full bg-primary text-white py-2 px-4 rounded-lg hover:bg-secondary transition flex items-center justify-center">
                    <span id="registerButtonText">Daftar</span>
                    <svg id="registerSpinner" class="animate-spin h-5 w-5 text-white ml-2 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"></path>
                    </svg>
                </button>
            </form>
            <p class="mt-4 text-center text-gray-600">
                Sudah punya akun? <button onclick="switchModal('registerModal', 'loginModal')" class="text-primary hover:underline">Login</button>
            </p>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    // CSRF Token setup for AJAX
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // Modal functions
    function openModal(modalId) {
        $('#' + modalId).removeClass('hidden').addClass('flex');
    }

    function closeModal(modalId) {
        $('#' + modalId).removeClass('flex').addClass('hidden');
    }

    function switchModal(fromModal, toModal) {
        closeModal(fromModal);
        openModal(toModal);
    }

    // Mobile menu toggle
    function toggleMobileMenu() {
        $('#mobileMenu').toggleClass('hidden');
    }

    // Document ready
    $(document).ready(function() {
        // Smooth scrolling for navigation links
        $('a[href^="#"]').on('click', function(e) {
            e.preventDefault();
            const target = $(this.getAttribute('href'));
            if (target.length) {
                $('html, body').animate({
                    scrollTop: target.offset().top - 70
                }, 1000);
            }
        });

        // Login form submission
        $('#loginForm').on('submit', function(e) {
            e.preventDefault();
            $('#loginButtonText').text('Memproses...');
            $('#loginSpinner').removeClass('hidden');
            const formData = {
                username: $('#username').val(),
                password: $('#password').val(),
                remember: $('input[name="remember"]').is(':checked'),
                _token: $('input[name="_token"]').val() // Explicitly include CSRF token
            };

            $.ajax({
                url: '{{ route("login.post") }}',
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        window.location.href = response.redirect;
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
                    if (response && response.errors) {
                        errorMessage = Object.values(response.errors).flat().join('\n');
                    } else if (response && response.message) {
                        errorMessage = response.message;
                    }
                    alert(errorMessage);
                },
                complete: function() {
                    $('#loginButtonText').text('Login');
                    $('#loginSpinner').addClass('hidden');
                }
            });
        });

        // Register form submission
        $('#registerForm').on('submit', function(e) {
            e.preventDefault();
            const password = $('#regPassword').val();
            const confirmPassword = $('#confirmPassword').val();
            
            if (password !== confirmPassword) {
                alert('Password dan konfirmasi password tidak cocok!');
                return;
            }

            $('#registerButtonText').text('Memproses...');
            $('#registerSpinner').removeClass('hidden');
            const formData = {
                name: $('#fullName').val(),
                email: $('#email').val(),
                username: $('#regUsername').val(),
                password: password,
                password_confirmation: confirmPassword,
                is_admin: $('#isAdmin').is(':checked') ? 1 : 0,
                _token: $('input[name="_token"]').val() // Explicitly include CSRF token
            };

            $.ajax({
                url: '{{ route("register.post") }}',
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                        switchModal('registerModal', 'loginModal');
                        $('#registerForm')[0].reset();
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
                    if (response && response.errors) {
                        errorMessage = Object.values(response.errors).flat().join('\n');
                    } else if (response && response.message) {
                        errorMessage = response.message;
                    }
                    alert(errorMessage);
                },
                complete: function() {
                    $('#registerButtonText').text('Daftar');
                    $('#registerSpinner').addClass('hidden');
                }
            });
        });

        // Newsletter form submission
        $('#newsletterForm').on('submit', function(e) {
            e.preventDefault();
            $('#newsletterButtonText').text('Memproses...');
            $('#newsletterSpinner').removeClass('hidden');
            const formData = {
                email: $('input[name="email"]').val(),
                _token: $('input[name="_token"]').val() // Explicitly include CSRF token
            };

            $.ajax({
                url: '{{ route("newsletter.subscribe") }}',
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        alert('Berhasil berlangganan newsletter!');
                        $('#newsletterForm')[0].reset();
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    let errorMessage = 'Terjadi kesalahan. Silakan coba lagi.';
                    if (response && response.errors) {
                        errorMessage = Object.values(response.errors).flat().join('\n');
                    } else if (response && response.message) {
                        errorMessage = response.message;
                    }
                    alert(errorMessage);
                },
                complete: function() {
                    $('#newsletterButtonText').text('Daftar');
                    $('#newsletterSpinner').addClass('hidden');
                }
            });
        });

        // Commented-out contact form submission (for potential re-enabling)
        /*
        $('#contactForm').on('submit', function(e) {
            e.preventDefault();
            $('#contactButtonText').text('Mengirim...');
            $('#contactSpinner').removeClass('hidden');
            const formData = {
                name: $('input[name="name"]').val(),
                email: $('input[name="email"]').val(),
                subject: $('input[name="subject"]').val(),
                message: $('textarea[name="message"]').val(),
                _token: $('input[name="_token"]').val()
            };

            $.ajax({
                url: '{{ route("contact.submit") }}',
                type: 'POST',
                data: formData,
                success: function(response) {
                    if (response.success) {
                        alert('Pesan Anda telah terkirim. Terima kasih!');
                        $('#contactForm')[0].reset();
                    }
                },
                error: function(xhr) {
                    const response = xhr.responseJSON;
                    let errorMessage = 'Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.';
                    if (response && response.errors) {
                        errorMessage = Object.values(response.errors).flat().join('\n');
                    } else if (response && response.message) {
                        errorMessage = response.message;
                    }
                    alert(errorMessage);
                },
                complete: function() {
                    $('#contactButtonText').text('Kirim Pesan');
                    $('#contactSpinner').addClass('hidden');
                }
            });
        });
        */

        // Close modal when clicking outside
        $('.fixed').on('click', function(e) {
            if (e.target === this) {
                $(this).removeClass('flex').addClass('hidden');
            }
        });
    });
</script>
@endsection

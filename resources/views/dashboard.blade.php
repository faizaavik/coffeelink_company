@extends('layouts.app')

@section('title', 'Dashboard - Coffeelink')

@section('content')
    <!-- Navbar -->
    <nav class="bg-primary shadow-lg">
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
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-white hover:text-amber-300 transition">
                        <i class="fas fa-home mr-1"></i>Home
                    </a>
                    <div class="relative group">
                        <button class="text-white hover:text-amber-300 transition">
                            <i class="fas fa-user mr-1"></i>{{ Auth::user()->name }} <i class="fas fa-chevron-down ml-1"></i>
                        </button>
                        <div class="absolute top-full right-0 bg-white shadow-lg rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 min-w-48">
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
                </div>
            </div>
        </div>
    </nav>

    <!-- Dashboard Content -->
    <div class="min-h-screen bg-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Dashboard</h1>
                <p class="text-gray-600">Selamat datang, {{ Auth::user()->name }}!</p>
            </div>

            <!-- Stats Cards -->
            <div class="grid md:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="bg-primary rounded-full p-3 mr-4">
                            <i class="fas fa-fire-alt text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">150+</h3>
                            <p class="text-gray-600">Produk Briket</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="bg-green-500 rounded-full p-3 mr-4">
                            <i class="fas fa-seedling text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">75+</h3>
                            <p class="text-gray-600">Pupuk Organik</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="bg-pink-500 rounded-full p-3 mr-4">
                            <i class="fas fa-spa text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">50+</h3>
                            <p class="text-gray-600">Produk Kosmetik</p>
                        </div>
                    </div>
                </div>
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center">
                        <div class="bg-blue-500 rounded-full p-3 mr-4">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">100+</h3>
                            <p class="text-gray-600">Mitra Kopi</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="grid lg:grid-cols-2 gap-8">
                <!-- Recent Activities -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Aktivitas Terbaru</h2>
                    <div class="space-y-4">
                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                            <div class="bg-primary rounded-full p-2 mr-3">
                                <i class="fas fa-plus text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold">Produk Briket Baru Ditambahkan</p>
                                <p class="text-sm text-gray-600">2 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                            <div class="bg-green-500 rounded-full p-2 mr-3">
                                <i class="fas fa-check text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold">Pesanan dari Kedai Kopi A Selesai</p>
                                <p class="text-sm text-gray-600">5 jam yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                            <div class="bg-blue-500 rounded-full p-2 mr-3">
                                <i class="fas fa-handshake text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold">Kemitraan Baru dengan Hotel Y</p>
                                <p class="text-sm text-gray-600">1 hari yang lalu</p>
                            </div>
                        </div>
                        <div class="flex items-center p-3 bg-gray-50 rounded-lg">
                            <div class="bg-purple-500 rounded-full p-2 mr-3">
                                <i class="fas fa-award text-white text-sm"></i>
                            </div>
                            <div>
                                <p class="font-semibold">Penghargaan Lingkungan Diterima</p>
                                <p class="text-sm text-gray-600">3 hari yang lalu</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Aksi Cepat</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <button class="bg-primary text-white p-4 rounded-lg hover:bg-secondary transition text-center">
                            <i class="fas fa-plus-circle text-2xl mb-2"></i>
                            <p class="font-semibold">Tambah Produk</p>
                        </button>
                        <button class="bg-green-500 text-white p-4 rounded-lg hover:bg-green-600 transition text-center">
                            <i class="fas fa-chart-line text-2xl mb-2"></i>
                            <p class="font-semibold">Lihat Laporan</p>
                        </button>
                        <button class="bg-blue-500 text-white p-4 rounded-lg hover:bg-blue-600 transition text-center">
                            <i class="fas fa-users text-2xl mb-2"></i>
                            <p class="font-semibold">Kelola Mitra</p>
                        </button>
                        <button class="bg-purple-500 text-white p-4 rounded-lg hover:bg-purple-600 transition text-center">
                            <i class="fas fa-cog text-2xl mb-2"></i>
                            <p class="font-semibold">Pengaturan</p>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="mt-8 grid lg:grid-cols-2 gap-8">
                <!-- Production Chart -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Produksi Bulanan</h2>
                    <canvas id="productionChart" width="400" height="200"></canvas>
                </div>

                <!-- Revenue Chart -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Pendapatan</h2>
                    <canvas id="revenueChart" width="400" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Production Chart
    const productionCtx = document.getElementById('productionChart').getContext('2d');
    const productionChart = new Chart(productionCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Briket (ton)',
                data: [12, 19, 15, 25, 22, 30],
                borderColor: '#8B4513',
                backgroundColor: 'rgba(139, 69, 19, 0.1)',
                tension: 0.4
            }, {
                label: 'Pupuk (ton)',
                data: [8, 12, 10, 15, 18, 20],
                borderColor: '#10B981',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Revenue Chart
    const revenueCtx = document.getElementById('revenueChart').getContext('2d');
    const revenueChart = new Chart(revenueCtx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
            datasets: [{
                label: 'Pendapatan (Juta Rp)',
                data: [50, 75, 60, 90, 80, 110],
                backgroundColor: '#8B4513',
                borderColor: '#D2691E',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection
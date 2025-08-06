@extends('layouts.app')

@section('title', 'Admin Dashboard - Coffeelink')

@section('content')
    <!-- Admin Navbar -->
    <nav class="bg-gray-800 shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="text-amber-600">
                        <path d="M10 2v2"></path>
                        <path d="M14 2v2"></path>
                        <path d="M16 8a1 1 0 0 1 1 1v8a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4V9a1 1 0 0 1 1-1h14a4 4 0 1 1 0 8h-1"></path>
                        <path d="M6 2v2"></path>
                    </svg>
                    <span class="ml-2 text-white font-bold text-xl">COFFEELINK ADMIN</span>
                </div>
                
                <div class="flex items-center space-x-4">
                    <a href="{{ route('home') }}" class="text-white hover:text-amber-300 transition">
                        <i class="fas fa-home mr-1"></i>Home
                    </a>
                    <a href="{{ route('dashboard') }}" class="text-white hover:text-amber-300 transition">
                        <i class="fas fa-tachometer-alt mr-1"></i>User Dashboard
                    </a>
                    <div class="relative group">
                        <button class="text-white hover:text-amber-300 transition">
                            <i class="fas fa-user-shield mr-1"></i>{{ Auth::user()->name }} <i class="fas fa-chevron-down ml-1"></i>
                        </button>
                        <div class="absolute top-full right-0 bg-white shadow-lg rounded-lg opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 min-w-48">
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

    <div class="flex min-h-screen bg-gray-100">
        <!-- Sidebar -->
        <div class="bg-gray-800 text-white w-64 min-h-screen p-4">
            <div class="mb-8">
                <h2 class="text-xl font-bold">Admin Panel</h2>
            </div>
            <nav class="space-y-2">
                <a href="#" class="flex items-center py-2 px-4 bg-primary rounded-lg">
                    <i class="fas fa-tachometer-alt mr-3"></i>Dashboard
                </a>
                <a href="#" class="flex items-center py-2 px-4 hover:bg-gray-700 rounded-lg transition">
                    <i class="fas fa-box mr-3"></i>Produk
                </a>
                <a href="#" class="flex items-center py-2 px-4 hover:bg-gray-700 rounded-lg transition">
                    <i class="fas fa-shopping-cart mr-3"></i>Pesanan
                </a>
                <a href="#" class="flex items-center py-2 px-4 hover:bg-gray-700 rounded-lg transition">
                    <i class="fas fa-users mr-3"></i>Pengguna
                </a>
                <a href="#" class="flex items-center py-2 px-4 hover:bg-gray-700 rounded-lg transition">
                    <i class="fas fa-handshake mr-3"></i>Mitra
                </a>
                <a href="#" class="flex items-center py-2 px-4 hover:bg-gray-700 rounded-lg transition">
                    <i class="fas fa-chart-bar mr-3"></i>Laporan
                </a>
                <a href="#" class="flex items-center py-2 px-4 hover:bg-gray-700 rounded-lg transition">
                    <i class="fas fa-newspaper mr-3"></i>Artikel
                </a>
                <a href="#" class="flex items-center py-2 px-4 hover:bg-gray-700 rounded-lg transition">
                    <i class="fas fa-calendar mr-3"></i>Event
                </a>
                <a href="#" class="flex items-center py-2 px-4 hover:bg-gray-700 rounded-lg transition">
                    <i class="fas fa-cog mr-3"></i>Pengaturan
                </a>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-800">Admin Dashboard</h1>
                <p class="text-gray-600">Kelola seluruh sistem Coffeelink</p>
            </div>

            <!-- Quick Stats -->
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">1,247</h3>
                            <p class="text-gray-600">Total Pengguna</p>
                        </div>
                        <div class="bg-blue-500 rounded-full p-3">
                            <i class="fas fa-users text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-green-500 text-sm"><i class="fas fa-arrow-up"></i> +12% dari bulan lalu</span>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">3,456</h3>
                            <p class="text-gray-600">Total Produk</p>
                        </div>
                        <div class="bg-green-500 rounded-full p-3">
                            <i class="fas fa-box text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-green-500 text-sm"><i class="fas fa-arrow-up"></i> +8% dari bulan lalu</span>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">156</h3>
                            <p class="text-gray-600">Mitra Aktif</p>
                        </div>
                        <div class="bg-purple-500 rounded-full p-3">
                            <i class="fas fa-handshake text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-green-500 text-sm"><i class="fas fa-arrow-up"></i> +5% dari bulan lalu</span>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold text-gray-800">Rp 2.4M</h3>
                            <p class="text-gray-600">Total Pendapatan</p>
                        </div>
                        <div class="bg-yellow-500 rounded-full p-3">
                            <i class="fas fa-dollar-sign text-white text-xl"></i>
                        </div>
                    </div>
                    <div class="mt-4">
                        <span class="text-green-500 text-sm"><i class="fas fa-arrow-up"></i> +15% dari bulan lalu</span>
                    </div>
                </div>
            </div>

            <!-- Charts and Tables -->
            <div class="grid lg:grid-cols-2 gap-8 mb-8">
                <!-- Sales Chart -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Penjualan Bulanan</h2>
                    <canvas id="salesChart" width="400" height="300"></canvas>
                </div>

                <!-- Product Distribution -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Distribusi Produk</h2>
                    <canvas id="productChart" width="400" height="300"></canvas>
                </div>
            </div>

            <!-- Recent Activities and Quick Actions -->
            <div class="grid lg:grid-cols-2 gap-8">
                <!-- Recent Orders -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-xl font-bold">Pesanan Terbaru</h2>
                        <a href="#" class="text-primary hover:underline">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-2">ID</th>
                                    <th class="text-left py-2">Pelanggan</th>
                                    <th class="text-left py-2">Produk</th>
                                    <th class="text-left py-2">Total</th>
                                    <th class="text-left py-2">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b">
                                    <td class="py-2">#001</td>
                                    <td class="py-2">Kedai Kopi A</td>
                                    <td class="py-2">Briket Kopi</td>
                                    <td class="py-2">Rp 500K</td>
                                    <td class="py-2"><span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Selesai</span></td>
                                </tr>
                                <tr class="border-b">
                                    <td class="py-2">#002</td>
                                    <td class="py-2">Hotel Y</td>
                                    <td class="py-2">Pupuk Organik</td>
                                    <td class="py-2">Rp 300K</td>
                                    <td class="py-2"><span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Proses</span></td>
                                </tr>
                                <tr class="border-b">
                                    <td class="py-2">#003</td>
                                    <td class="py-2">Restoran X</td>
                                    <td class="py-2">Produk Kosmetik</td>
                                    <td class="py-2">Rp 150K</td>
                                    <td class="py-2"><span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">Baru</span></td>
                                </tr>
                                <tr class="border-b">
                                    <td class="py-2">#004</td>
                                    <td class="py-2">Market R</td>
                                    <td class="py-2">Briket Kopi</td>
                                    <td class="py-2">Rp 750K</td>
                                    <td class="py-2"><span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Selesai</span></td>
                                </tr>
                                <tr>
                                    <td class="py-2">#005</td>
                                    <td class="py-2">Super Z</td>
                                    <td class="py-2">Mix Produk</td>
                                    <td class="py-2">Rp 1.2M</td>
                                    <td class="py-2"><span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Proses</span></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- System Status -->
                <div class="bg-white rounded-lg shadow-lg p-6">
                    <h2 class="text-xl font-bold mb-4">Status Sistem</h2>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                <span class="font-semibold">Server Status</span>
                            </div>
                            <span class="text-green-600 font-semibold">Online</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                <span class="font-semibold">Database</span>
                            </div>
                            <span class="text-green-600 font-semibold">Connected</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-yellow-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-yellow-500 rounded-full mr-3"></div>
                                <span class="font-semibold">Payment Gateway</span>
                            </div>
                            <span class="text-yellow-600 font-semibold">Slow</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                <span class="font-semibold">Email Service</span>
                            </div>
                            <span class="text-green-600 font-semibold">Active</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h3 class="font-bold mb-3">Quick Actions</h3>
                        <div class="grid grid-cols-2 gap-3">
                            <button class="bg-primary text-white p-3 rounded-lg hover:bg-secondary transition text-sm">
                                <i class="fas fa-plus mb-1"></i><br>Tambah Produk
                            </button>
                            <button class="bg-green-500 text-white p-3 rounded-lg hover:bg-green-600 transition text-sm">
                                <i class="fas fa-user-plus mb-1"></i><br>Tambah User
                            </button>
                            <button class="bg-blue-500 text-white p-3 rounded-lg hover:bg-blue-600 transition text-sm">
                                <i class="fas fa-file-export mb-1"></i><br>Export Data
                            </button>
                            <button class="bg-purple-500 text-white p-3 rounded-lg hover:bg-purple-600 transition text-sm">
                                <i class="fas fa-sync mb-1"></i><br>Backup
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Users -->
            <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Pengguna Terbaru</h2>
                    <a href="#" class="text-primary hover:underline">Kelola Pengguna</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">ID</th>
                                <th class="text-left py-2">Nama</th>
                                <th class="text-left py-2">Email</th>
                                <th class="text-left py-2">Username</th>
                                <th class="text-left py-2">Role</th>
                                <th class="text-left py-2">Terdaftar</th>
                                <th class="text-left py-2">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b">
                                <td class="py-2">1</td>
                                <td class="py-2">{{ Auth::user()->name }}</td>
                                <td class="py-2">{{ Auth::user()->email }}</td>
                                <td class="py-2">{{ Auth::user()->username }}</td>
                                <td class="py-2">
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Admin</span>
                                </td>
                                <td class="py-2">{{ Auth::user()->created_at->format('d M Y') }}</td>
                                <td class="py-2">
                                    <button class="text-blue-500 hover:text-blue-700 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2">2</td>
                                <td class="py-2">John Doe</td>
                                <td class="py-2">john@example.com</td>
                                <td class="py-2">johndoe</td>
                                <td class="py-2">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">User</span>
                                </td>
                                <td class="py-2">01 Aug 2025</td>
                                <td class="py-2">
                                    <button class="text-blue-500 hover:text-blue-700 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            <tr class="border-b">
                                <td class="py-2">3</td>
                                <td class="py-2">Jane Smith</td>
                                <td class="py-2">jane@example.com</td>
                                <td class="py-2">janesmith</td>
                                <td class="py-2">
                                    <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">User</span>
                                </td>
                                <td class="py-2">31 Jul 2025</td>
                                <td class="py-2">
                                    <button class="text-blue-500 hover:text-blue-700 mr-2">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="text-red-500 hover:text-red-700">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Sales Chart
    const salesCtx = document.getElementById('salesChart').getContext('2d');
    const salesChart = new Chart(salesCtx, {
        type: 'line',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul'],
            datasets: [{
                label: 'Penjualan (Juta Rp)',
                data: [120, 150, 180, 200, 170, 220, 240],
                borderColor: '#8B4513',
                backgroundColor: 'rgba(139, 69, 19, 0.1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: '#f3f4f6'
                    }
                },
                x: {
                    grid: {
                        color: '#f3f4f6'
                    }
                }
            }
        }
    });

    // Product Distribution Chart
    const productCtx = document.getElementById('productChart').getContext('2d');
    const productChart = new Chart(productCtx, {
        type: 'doughnut',
        data: {
            labels: ['Briket Kopi', 'Pupuk Organik', 'Produk Kosmetik'],
            datasets: [{
                data: [45, 35, 20],
                backgroundColor: [
                    '#8B4513',
                    '#10B981',
                    '#EC4899'
                ],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
</script>
@endsection
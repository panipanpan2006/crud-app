<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Dosen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .animate-fade-in {
            animation: fadeIn 0.6s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="gradient-bg shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-graduation-cap text-white text-2xl mr-3"></i>
                    <h1 class="text-xl font-bold text-white">Dashboard Dosen</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium bg-white bg-opacity-20">
                        <i class="fas fa-home mr-1"></i> Dashboard
                    </a>
                    <a href="{{ route('dosen.index') }}" class="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-chalkboard-teacher mr-1"></i> Dosen
                    </a>
                    <a href="{{ route('mata_kuliah.index') }}" class="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">
                        <i class="fas fa-book mr-1"></i> Mata Kuliah
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8 animate-fade-in">
            <h2 class="text-4xl font-bold text-gray-900 mb-2">Dashboard Analytics</h2>
            <p class="text-gray-600">Selamat datang! Lihat ringkasan data akademik Anda</p>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <!-- Total Dosen -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white card-hover animate-fade-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm font-medium mb-1">Total Dosen</p>
                        <h3 class="text-4xl font-bold">{{ $totalDosen }}</h3>
                        <p class="text-blue-100 text-xs mt-2">
                            <i class="fas fa-users"></i> Pengajar aktif
                        </p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-chalkboard-teacher text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- Total Mata Kuliah -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white card-hover animate-fade-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm font-medium mb-1">Total Mata Kuliah</p>
                        <h3 class="text-4xl font-bold">{{ $totalMataKuliah }}</h3>
                        <p class="text-green-100 text-xs mt-2">
                            <i class="fas fa-book-open"></i> Mata kuliah tersedia
                        </p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-book text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- Average SKS -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white card-hover animate-fade-in">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm font-medium mb-1">Rata-rata SKS</p>
                        <h3 class="text-4xl font-bold">{{ number_format($avgSks, 1) }}</h3>
                        <p class="text-purple-100 text-xs mt-2">
                            <i class="fas fa-chart-line"></i> Per mata kuliah
                        </p>
                    </div>
                    <div class="bg-white bg-opacity-20 rounded-full p-4">
                        <i class="fas fa-calculator text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts & Lists Section -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Chart: Mata Kuliah per Dosen -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-6 card-hover animate-fade-in">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-bold text-gray-900">
                        <i class="fas fa-chart-bar text-blue-500 mr-2"></i>
                        Distribusi Mata Kuliah per Dosen
                    </h3>
                </div>
                <div class="h-80">
                    <canvas id="mataKuliahChart"></canvas>
                </div>
            </div>

            <!-- Top Dosen List -->
            <div class="bg-white rounded-xl shadow-lg p-6 card-hover animate-fade-in">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <i class="fas fa-trophy text-yellow-500 mr-2"></i>
                    Top 5 Dosen
                </h3>
                <div class="space-y-3">
                    @foreach($topDosen as $index => $dosen)
                    <div class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                        <div class="flex-shrink-0 w-8 h-8 rounded-full {{ $index === 0 ? 'bg-yellow-400' : ($index === 1 ? 'bg-gray-300' : ($index === 2 ? 'bg-yellow-600' : 'bg-blue-500')) }} flex items-center justify-center text-white font-bold text-sm">
                            {{ $index + 1 }}
                        </div>
                        <div class="ml-3 flex-1">
                            <p class="text-sm font-semibold text-gray-900">{{ Str::limit($dosen->nama, 20) }}</p>
                            <p class="text-xs text-gray-500">{{ $dosen->mata_kuliahs_count }} mata kuliah</p>
                        </div>
                        <div class="text-right">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                {{ $dosen->mata_kuliahs_count }} MK
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Recent Mata Kuliah -->
        <div class="mt-6 bg-white rounded-xl shadow-lg p-6 card-hover animate-fade-in">
            <h3 class="text-xl font-bold text-gray-900 mb-4">
                <i class="fas fa-clock text-green-500 mr-2"></i>
                Mata Kuliah Terbaru
            </h3>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b border-gray-200">
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Nama Mata Kuliah</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">SKS</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Dosen</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Dibuat</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentMataKuliah as $mk)
                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition">
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $mk->nama }}</td>
                            <td class="px-4 py-3 text-sm">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $mk->sks }} SKS
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">{{ $mk->dosen->nama ?? '-' }}</td>
                            <td class="px-4 py-3 text-sm text-gray-500">{{ $mk->created_at->diffForHumans() }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Chart.js Script -->
    <script>
        const ctx = document.getElementById('mataKuliahChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($chartLabels),
                datasets: [{
                    label: 'Jumlah Mata Kuliah',
                    data: @json($chartData),
                    backgroundColor: 'rgba(59, 130, 246, 0.8)',
                    borderColor: 'rgba(59, 130, 246, 1)',
                    borderWidth: 2,
                    borderRadius: 8,
                    hoverBackgroundColor: 'rgba(37, 99, 235, 0.9)',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            font: {
                                size: 12,
                                weight: 'bold'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                return 'Mata Kuliah: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 12
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 11
                            },
                            maxRotation: 45,
                            minRotation: 45
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
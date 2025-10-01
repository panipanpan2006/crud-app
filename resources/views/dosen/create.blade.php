<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dosen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .animate-fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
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
                    <h1 class="text-xl font-bold text-white">Tambah Dosen</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <a href="{{ route('dashboard') }}" class="text-white hover:text-gray-200 px-3 py-2 rounded-md text-sm font-medium">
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
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-6 animate-fade-in">
            <a href="{{ route('dosen.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold mb-4 inline-flex items-center group">
                <i class="fas fa-arrow-left mr-2 group-hover:mr-3 transition-all"></i>
                Kembali ke Daftar Dosen
            </a>
            <h2 class="text-4xl font-bold text-gray-900 mt-4">Tambah Dosen Baru</h2>
            <p class="text-gray-600 mt-2">Isi formulir di bawah untuk menambah dosen</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-xl p-8 animate-fade-in">
            <form method="POST" action="{{ route('dosen.store') }}" id="dosenForm">
                @csrf

                <!-- Nama Field -->
                <div class="mb-6">
                    <label for="nama" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-user text-blue-500 mr-2"></i>
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('nama') border-red-500 @enderror" 
                        placeholder="Masukkan nama lengkap dosen (minimal 3 karakter)">
                    @error('nama')
                    <div class="mt-2 flex items-center text-red-600">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <p class="text-sm font-medium">{{ $message }}</p>
                    </div>
                    @enderror
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Nama hanya boleh berisi huruf dan spasi
                    </p>
                </div>

                <!-- Email Field -->
                <div class="mb-6">
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-envelope text-blue-500 mr-2"></i>
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition @error('email') border-red-500 @enderror" 
                        placeholder="contoh@university.ac.id">
                    @error('email')
                    <div class="mt-2 flex items-center text-red-600">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <p class="text-sm font-medium">{{ $message }}</p>
                    </div>
                    @enderror
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Email harus valid dan belum terdaftar
                    </p>
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-6">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-4 rounded-lg shadow-lg transition duration-300 transform hover:scale-105">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Data
                    </button>
                    <a href="{{ route('dosen.index') }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-4 rounded-lg text-center transition duration-300">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-6 bg-gradient-to-r from-blue-50 to-blue-100 border-l-4 border-blue-500 p-4 rounded-lg shadow-md animate-fade-in">
            <div class="flex items-start">
                <i class="fas fa-lightbulb text-blue-500 text-xl mr-3 mt-1"></i>
                <div>
                    <p class="text-sm text-blue-800 font-semibold mb-1">Tips Pengisian:</p>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• Nama minimal 3 karakter dan hanya boleh huruf</li>
                        <li>• Email harus format valid (contoh: user@domain.com)</li>
                        <li>• Pastikan email belum terdaftar sebelumnya</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Real-time validation feedback
        document.getElementById('nama').addEventListener('input', function(e) {
            const value = e.target.value;
            const regex = /^[a-zA-Z\s]*$/;
            if (!regex.test(value)) {
                e.target.classList.add('border-red-500');
                e.target.classList.remove('border-green-500');
            } else if (value.length >= 3) {
                e.target.classList.add('border-green-500');
                e.target.classList.remove('border-red-500');
            } else {
                e.target.classList.remove('border-green-500', 'border-red-500');
            }
        });

        document.getElementById('email').addEventListener('input', function(e) {
            const value = e.target.value;
            const regex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
            if (regex.test(value)) {
                e.target.classList.add('border-green-500');
                e.target.classList.remove('border-red-500');
            } else if (value.length > 0) {
                e.target.classList.add('border-red-500');
                e.target.classList.remove('border-green-500');
            } else {
                e.target.classList.remove('border-green-500', 'border-red-500');
            }
        });
    </script>
</body>
</html>
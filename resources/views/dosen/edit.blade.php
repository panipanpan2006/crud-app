<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Dosen</title>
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
                    <h1 class="text-xl font-bold text-white">Edit Dosen</h1>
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
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-6 animate-fade-in">
            <a href="{{ route('dosen.index') }}" class="text-blue-600 hover:text-blue-800 font-semibold mb-4 inline-flex items-center group">
                <i class="fas fa-arrow-left mr-2 group-hover:mr-3 transition-all"></i>
                Kembali ke Daftar Dosen
            </a>
            <div class="flex items-center mt-4">
                <div class="flex-shrink-0 h-16 w-16 rounded-full bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                    {{ strtoupper(substr($dosen->nama, 0, 1)) }}
                </div>
                <div class="ml-4">
                    <h2 class="text-4xl font-bold text-gray-900">Edit Dosen</h2>
                    <p class="text-gray-600 mt-1">Perbarui informasi untuk <strong>{{ $dosen->nama }}</strong></p>
                </div>
            </div>
        </div>

        <!-- Stats Card -->
        <div class="bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl shadow-lg p-6 mb-6 text-white animate-fade-in">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="flex items-start">
                    <div class="bg-white bg-opacity-20 rounded-lg p-3 mr-3 flex-shrink-0">
                        <i class="fas fa-book text-2xl"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-blue-100 mb-1">Mata Kuliah</p>
                        <p class="text-2xl font-bold">{{ $dosen->mataKuliahs->count() }} MK</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="bg-white bg-opacity-20 rounded-lg p-3 mr-3 flex-shrink-0">
                        <i class="fas fa-envelope text-2xl"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-blue-100 mb-1">Email Terdaftar</p>
                        <p class="text-base font-semibold truncate" title="{{ $dosen->email }}">{{ $dosen->email }}</p>
                    </div>
                </div>
                <div class="flex items-start">
                    <div class="bg-white bg-opacity-20 rounded-lg p-3 mr-3 flex-shrink-0">
                        <i class="fas fa-calendar text-2xl"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm text-blue-100 mb-1">Bergabung</p>
                        <p class="text-base font-semibold whitespace-nowrap">{{ $dosen->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Form Card -->
            <div class="lg:col-span-2 bg-white rounded-xl shadow-xl p-8 animate-fade-in">
                <h3 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                    <i class="fas fa-edit text-blue-500 mr-2"></i>
                    Form Edit Data
                </h3>
                
                <form method="POST" action="{{ route('dosen.update', $dosen) }}" id="dosenEditForm">
                    @csrf
                    @method('PUT')

                    <!-- Nama Field -->
                    <div class="mb-6">
                        <label for="nama" class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-user text-blue-500 mr-2"></i>
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $dosen->nama) }}" 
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
                        <input type="email" id="email" name="email" value="{{ old('email', $dosen->email) }}" 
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
                            Update Data
                        </button>
                        <a href="{{ route('dosen.index') }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-4 rounded-lg text-center transition duration-300">
                            <i class="fas fa-times mr-2"></i>
                            Batal
                        </a>
                    </div>
                </form>
            </div>

            <!-- Mata Kuliah List -->
            <div class="bg-white rounded-xl shadow-xl p-6 animate-fade-in">
                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center">
                    <i class="fas fa-list text-purple-500 mr-2"></i>
                    Mata Kuliah Diampu
                </h3>
                
                @if($dosen->mataKuliahs->count() > 0)
                    <div class="space-y-3 max-h-96 overflow-y-auto">
                        @foreach($dosen->mataKuliahs as $mk)
                        <div class="p-3 bg-gradient-to-r from-blue-50 to-purple-50 rounded-lg border border-blue-200 hover:shadow-md transition">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-8 h-8 rounded-lg bg-gradient-to-br from-blue-400 to-purple-500 flex items-center justify-center text-white text-xs font-bold">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div class="ml-3 flex-1">
                                    <p class="text-sm font-semibold text-gray-900">{{ $mk->nama }}</p>
                                    <div class="flex items-center mt-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                            <i class="fas fa-award mr-1"></i>
                                            {{ $mk->sks }} SKS
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8">
                        <i class="fas fa-inbox text-gray-300 text-4xl mb-3"></i>
                        <p class="text-gray-500 text-sm">Belum ada mata kuliah</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Warning Box -->
        <div class="mt-6 bg-gradient-to-r from-yellow-50 to-orange-100 border-l-4 border-yellow-500 p-4 rounded-lg shadow-md animate-fade-in">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-yellow-500 text-xl mr-3 mt-1"></i>
                <div>
                    <p class="text-sm text-yellow-800 font-semibold mb-1">⚠️ Peringatan Penting:</p>
                    <ul class="text-sm text-yellow-700 space-y-1">
                        <li>• Perubahan email akan mempengaruhi login jika dosen ini memiliki akun</li>
                        <li>• Pastikan email yang baru valid dan dapat dihubungi</li>
                        <li>• Semua mata kuliah yang diampu akan tetap terkait dengan dosen ini</li>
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
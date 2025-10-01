<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Mata Kuliah</title>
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
                    <h1 class="text-xl font-bold text-white">Tambah Mata Kuliah</h1>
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
            <a href="{{ route('mata_kuliah.index') }}" class="text-green-600 hover:text-green-800 font-semibold mb-4 inline-flex items-center group">
                <i class="fas fa-arrow-left mr-2 group-hover:mr-3 transition-all"></i>
                Kembali ke Daftar Mata Kuliah
            </a>
            <h2 class="text-4xl font-bold text-gray-900 mt-4">Tambah Mata Kuliah Baru</h2>
            <p class="text-gray-600 mt-2">Isi formulir di bawah untuk menambah mata kuliah</p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-xl p-8 animate-fade-in">
            <form method="POST" action="{{ route('mata_kuliah.store') }}" id="mkForm">
                @csrf

                <!-- Nama Mata Kuliah Field -->
                <div class="mb-6">
                    <label for="nama" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-book-open text-green-500 mr-2"></i>
                        Nama Mata Kuliah <span class="text-red-500">*</span>
                    </label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama') }}" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition @error('nama') border-red-500 @enderror" 
                        placeholder="Contoh: Pemrograman Web">
                    @error('nama')
                    <div class="mt-2 flex items-center text-red-600">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <p class="text-sm font-medium">{{ $message }}</p>
                    </div>
                    @enderror
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="fas fa-info-circle mr-1"></i>
                        Minimal 3 karakter
                    </p>
                </div>

                <!-- SKS Field with Validation 2-4 -->
                <div class="mb-6">
                    <label for="sks" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-calculator text-green-500 mr-2"></i>
                        Jumlah SKS <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" id="sks" name="sks" value="{{ old('sks') }}" min="2" max="4"
                            class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition @error('sks') border-red-500 @enderror" 
                            placeholder="Masukkan jumlah SKS (2-4)">
                        <div class="absolute right-3 top-3 text-gray-400">
                            <i class="fas fa-award"></i>
                        </div>
                    </div>
                    @error('sks')
                    <div class="mt-2 flex items-center text-red-600">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <p class="text-sm font-medium">{{ $message }}</p>
                    </div>
                    @enderror
                    
                    <!-- SKS Visual Indicator -->
                    <div class="mt-3 grid grid-cols-3 gap-2" id="sksIndicator">
                        <button type="button" onclick="setSKS(2)" class="sks-btn px-4 py-2 border-2 border-gray-300 rounded-lg hover:border-green-500 transition text-sm font-semibold">
                            2 SKS
                        </button>
                        <button type="button" onclick="setSKS(3)" class="sks-btn px-4 py-2 border-2 border-gray-300 rounded-lg hover:border-green-500 transition text-sm font-semibold">
                            3 SKS
                        </button>
                        <button type="button" onclick="setSKS(4)" class="sks-btn px-4 py-2 border-2 border-gray-300 rounded-lg hover:border-green-500 transition text-sm font-semibold">
                            4 SKS
                        </button>
                    </div>
                    
                    <p class="mt-2 text-xs text-gray-500">
                        <i class="fas fa-exclamation-triangle mr-1 text-yellow-500"></i>
                        <strong>SKS hanya boleh antara 2-4</strong> (Standar mata kuliah umum)
                    </p>
                </div>

                <!-- Dosen Pengampu Field -->
                <div class="mb-6">
                    <label for="dosen_id" class="block text-sm font-bold text-gray-700 mb-2">
                        <i class="fas fa-chalkboard-teacher text-green-500 mr-2"></i>
                        Dosen Pengampu <span class="text-red-500">*</span>
                    </label>
                    <select id="dosen_id" name="dosen_id" 
                        class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500 transition @error('dosen_id') border-red-500 @enderror">
                        <option value="">-- Pilih Dosen --</option>
                        @foreach($dosens as $d)
                        <option value="{{ $d->id }}" {{ old('dosen_id') == $d->id ? 'selected' : '' }}>
                            {{ $d->nama }}
                        </option>
                        @endforeach
                    </select>
                    @error('dosen_id')
                    <div class="mt-2 flex items-center text-red-600">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <p class="text-sm font-medium">{{ $message }}</p>
                    </div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="flex gap-3 pt-6">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-4 rounded-lg shadow-lg transition duration-300 transform hover:scale-105">
                        <i class="fas fa-save mr-2"></i>
                        Simpan Data
                    </button>
                    <a href="{{ route('mata_kuliah.index') }}" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-4 rounded-lg text-center transition duration-300">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>

        <!-- Info Box -->
        <div class="mt-6 bg-gradient-to-r from-green-50 to-teal-100 border-l-4 border-green-500 p-4 rounded-lg shadow-md animate-fade-in">
            <div class="flex items-start">
                <i class="fas fa-lightbulb text-green-500 text-xl mr-3 mt-1"></i>
                <div>
                    <p class="text-sm text-green-800 font-semibold mb-1">Ketentuan SKS:</p>
                    <ul class="text-sm text-green-700 space-y-1">
                        <li>• <strong>2 SKS</strong> - Mata kuliah praktikum/seminar</li>
                        <li>• <strong>3 SKS</strong> - Mata kuliah teori standar</li>
                        <li>• <strong>4 SKS</strong> - Mata kuliah inti/wajib dengan lab</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        // SKS Quick Select Function
        function setSKS(value) {
            document.getElementById('sks').value = value;
            
            // Update visual indicator
            document.querySelectorAll('.sks-btn').forEach(btn => {
                btn.classList.remove('border-green-500', 'bg-green-50', 'text-green-700');
                btn.classList.add('border-gray-300');
            });
            
            event.target.classList.add('border-green-500', 'bg-green-50', 'text-green-700');
            event.target.classList.remove('border-gray-300');
        }

        // Real-time SKS validation
        document.getElementById('sks').addEventListener('input', function(e) {
            const value = parseInt(e.target.value);
            if (value >= 2 && value <= 4) {
                e.target.classList.add('border-green-500');
                e.target.classList.remove('border-red-500');
            } else if (value) {
                e.target.classList.add('border-red-500');
                e.target.classList.remove('border-green-500');
            } else {
                e.target.classList.remove('border-green-500', 'border-red-500');
            }
        });

        // Form validation before submit
        document.getElementById('mkForm').addEventListener('submit', function(e) {
            const sks = parseInt(document.getElementById('sks').value);
            if (sks < 2 || sks > 4) {
                e.preventDefault();
                alert('⚠️ SKS harus antara 2-4!\n\nSilakan masukkan nilai SKS yang valid.');
                document.getElementById('sks').focus();
            }
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - TiketEvent</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-purple-50 min-h-screen flex items-center justify-center p-4">
    
    <div class="w-full max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-0">
            
            <!-- Left Side - Branding & Info -->
            <div class="hidden lg:flex flex-col justify-center p-12 bg-gradient-to-br from-blue-600 to-purple-600 rounded-l-3xl text-white relative overflow-hidden">
                <!-- Background Pattern -->
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-10 left-10 w-20 h-20 bg-white rounded-full"></div>
                    <div class="absolute top-32 right-16 w-16 h-16 bg-white rounded-full"></div>
                    <div class="absolute bottom-20 left-20 w-12 h-12 bg-white rounded-full"></div>
                    <div class="absolute bottom-32 right-10 w-24 h-24 bg-white rounded-full"></div>
                </div>
                
                <div class="relative z-10">
                    <!-- Brand -->
                    <div class="flex items-center gap-3 mb-8">
                        <span class="text-4xl">🎫</span>
                        <span class="text-3xl font-bold">TiketEvent</span>
                    </div>

                    <!-- Welcome Message -->
                    <h1 class="text-4xl font-bold mb-6 leading-tight">
                        Bergabunglah dengan Kami!
                    </h1>
                    <p class="text-xl text-white/90 mb-8 leading-relaxed">
                        Daftar sekarang dan nikmati pengalaman booking tiket event yang tak terlupakan di seluruh Indonesia.
                    </p>

                    <!-- Features List -->
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                                <span class="text-white text-sm">✓</span>
                            </div>
                            <span class="text-white/90">Gratis mendaftar dan mudah digunakan</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                                <span class="text-white text-sm">✓</span>
                            </div>
                            <span class="text-white/90">Akses ke ribuan event menarik</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                                <span class="text-white text-sm">✓</span>
                            </div>
                            <span class="text-white/90">Pembayaran aman dan terpercaya</span>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center">
                                <span class="text-white text-sm">✓</span>
                            </div>
                            <span class="text-white/90">Notifikasi event dan promo terbaru</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Register Form -->
            <div class="flex flex-col justify-center p-8 lg:p-12 bg-white rounded-r-3xl lg:rounded-l-none rounded-3xl shadow-2xl">
                <!-- Header -->
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h2>
                    <p class="text-gray-600">Isi informasi di bawah untuk membuat akun Anda</p>
                </div>

                <!-- Error Messages -->
                @if ($errors->any())
                    <div class="alert alert-error mb-6">
                        <span class="text-xl">⚠️</span>
                        <div>
                            <h4 class="font-medium">Terjadi kesalahan!</h4>
                            <ul class="text-sm mt-1 space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <!-- Register Form -->
                <form method="POST" action="{{ route('register.store') }}" class="space-y-6">
                    @csrf
                    
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                            <span class="text-gray-400">👤</span>
                            Nama Lengkap
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors {{ $errors->has('name') ? 'border-red-500' : '' }}"
                            placeholder="Masukkan nama lengkap Anda"
                            required
                        >
                        @error('name')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                            <span class="text-gray-400">📧</span>
                            Email Address
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors {{ $errors->has('email') ? 'border-red-500' : '' }}"
                            placeholder="Masukkan email Anda"
                            required
                        >
                        @error('email')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="no_telepon" class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                            <span class="text-gray-400">📱</span>
                            No. Telepon (Opsional)
                        </label>
                        <input 
                            type="tel" 
                            id="no_telepon" 
                            name="no_telepon" 
                            value="{{ old('no_telepon') }}"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                            placeholder="Masukkan nomor telepon Anda"
                        >
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                            <span class="text-gray-400">🔒</span>
                            Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors {{ $errors->has('password') ? 'border-red-500' : '' }}"
                            placeholder="Masukkan password Anda"
                            required
                        >
                        @error('password')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2 flex items-center gap-2">
                            <span class="text-gray-400">🔒</span>
                            Konfirmasi Password
                        </label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation"
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-colors"
                            placeholder="Konfirmasi password Anda"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary w-full">
                        <span class="mr-2">👤</span>
                        Daftar Sekarang
                    </button>
                </form>

                <!-- Divider -->
                <div class="relative my-8">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-200"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500">atau</span>
                    </div>
                </div>

                <!-- Login Link -->
                <div class="text-center">
                    <p class="text-gray-600">
                        Sudah punya akun? 
                        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-700 font-medium">
                            Masuk sekarang
                        </a>
                    </p>
                </div>

                <!-- Back to Home -->
                <div class="text-center mt-6">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-gray-500 hover:text-gray-700 text-sm transition-colors">
                        <span>←</span>
                        Kembali ke beranda
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
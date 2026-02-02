<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiket Event - Platform Event Terbaik Indonesia</title>
    <meta name="description" content="Platform terpercaya untuk booking tiket event, konser, seminar, dan acara menarik lainnya di Indonesia.">
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-purple-50 overflow-x-hidden">
    
    <!-- Modern Navigation -->
    <nav class="fixed top-0 w-full bg-white/95 backdrop-blur-lg border-b border-gray-200/50 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Brand -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                        <span class="text-white text-xl font-bold">🎫</span>
                    </div>
                    <span class="text-xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">TiketEvent</span>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#home" class="text-blue-600 font-semibold relative after:absolute after:bottom-0 after:left-0 after:w-full after:h-0.5 after:bg-blue-600 after:rounded-full">Beranda</a>
                    <a href="#events" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Event</a>
                    <a href="#features" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Fitur</a>
                    <a href="#about" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Tentang</a>
                    <a href="#contact" class="text-gray-600 hover:text-blue-600 transition-colors font-medium">Kontak</a>
                </div>

                <!-- Auth Buttons -->
                <div class="hidden md:flex items-center gap-3">
                    <a href="/login" class="text-gray-600 hover:text-blue-600 font-medium transition-colors px-4 py-2">Masuk</a>
                    <a href="/register" class="bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white px-6 py-2.5 rounded-xl font-semibold transition-all transform hover:scale-105 shadow-lg">Daftar</a>
                </div>

                <!-- Mobile Menu Button -->
                <button class="md:hidden p-2 rounded-lg hover:bg-gray-100 transition-colors" id="mobile-menu-btn">
                    <div class="w-6 h-6 flex flex-col justify-center space-y-1">
                        <span class="w-full h-0.5 bg-gray-600 rounded-full transition-all"></span>
                        <span class="w-full h-0.5 bg-gray-600 rounded-full transition-all"></span>
                        <span class="w-full h-0.5 bg-gray-600 rounded-full transition-all"></span>
                    </div>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div class="md:hidden hidden" id="mobile-menu">
                <div class="py-4 space-y-2 border-t border-gray-200">
                    <a href="#home" class="block px-4 py-3 text-blue-600 font-semibold bg-blue-50 rounded-lg">Beranda</a>
                    <a href="#events" class="block px-4 py-3 text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-lg transition-colors">Event</a>
                    <a href="#features" class="block px-4 py-3 text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-lg transition-colors">Fitur</a>
                    <a href="#about" class="block px-4 py-3 text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-lg transition-colors">Tentang</a>
                    <a href="#contact" class="block px-4 py-3 text-gray-600 hover:text-blue-600 hover:bg-gray-50 rounded-lg transition-colors">Kontak</a>
                    <div class="px-4 py-2 space-y-3">
                        <a href="/login" class="block w-full text-center py-3 text-gray-600 hover:text-blue-600 border border-gray-300 rounded-lg transition-colors">Masuk</a>
                        <a href="/register" class="block w-full text-center bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 rounded-lg font-semibold">Daftar</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center overflow-hidden pt-16">
        <!-- Animated Background -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-700"></div>
        
        <!-- Floating Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 left-10 w-20 h-20 bg-white/10 rounded-full blur-xl animate-float"></div>
            <div class="absolute top-40 right-20 w-32 h-32 bg-yellow-300/20 rounded-full blur-2xl animate-float-delayed"></div>
            <div class="absolute bottom-40 left-20 w-24 h-24 bg-pink-300/20 rounded-full blur-xl animate-float-slow"></div>
            <div class="absolute bottom-20 right-10 w-16 h-16 bg-green-300/20 rounded-full blur-xl animate-float"></div>
        </div>
        
        <!-- Grid Pattern -->
        <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle, rgba(255,255,255,0.3) 1px, transparent 1px); background-size: 50px 50px;"></div>
        
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="animate-fade-in-up">
                <!-- Hero Badge -->
                <div class="inline-flex items-center gap-3 px-6 py-3 bg-white/20 backdrop-blur-md rounded-full text-white/95 text-sm font-semibold mb-8 border border-white/30 shadow-lg">
                    <span class="text-yellow-300 text-lg animate-pulse">⭐</span>
                    <span>Platform Event Terpercaya #1 di Indonesia</span>
                </div>

                <!-- Hero Title -->
                <h1 class="text-5xl md:text-7xl lg:text-8xl font-black text-white mb-8 leading-tight">
                    Temukan Event
                    <span class="block bg-gradient-to-r from-yellow-300 via-orange-300 to-pink-300 bg-clip-text text-transparent animate-gradient">
                        Impianmu
                    </span>
                </h1>

                <!-- Hero Subtitle -->
                <p class="text-xl md:text-2xl text-white/90 mb-12 max-w-4xl mx-auto leading-relaxed font-medium">
                    Booking tiket event, konser, seminar, dan acara menarik lainnya dengan mudah, aman, dan terpercaya di seluruh Indonesia.
                </p>

                <!-- Hero CTA -->
                <div class="flex flex-col sm:flex-row gap-6 justify-center items-center mb-16">
                    <a href="#events" class="group inline-flex items-center gap-3 bg-white text-blue-700 hover:bg-gray-50 px-10 py-5 rounded-2xl font-bold text-lg shadow-2xl transition-all transform hover:scale-105 hover:shadow-3xl">
                        <span class="text-2xl group-hover:animate-bounce">🔍</span>
                        <span>Jelajahi Event</span>
                        <span class="text-blue-500 group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                    <a href="/register" class="group inline-flex items-center gap-3 bg-white/20 backdrop-blur-md text-white border-2 border-white/40 hover:bg-white/30 hover:border-white/60 px-10 py-5 rounded-2xl font-bold text-lg transition-all transform hover:scale-105">
                        <span class="text-2xl group-hover:animate-bounce">👤</span>
                        <span>Daftar Sekarang</span>
                    </a>
                </div>

                <!-- Hero Stats -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-8 max-w-5xl mx-auto">
                    <div class="text-center group">
                        <div class="text-4xl md:text-5xl font-black text-white mb-3 group-hover:scale-110 transition-transform">10K+</div>
                        <div class="text-white/80 text-sm font-medium">Event Tersedia</div>
                    </div>
                    <div class="text-center group">
                        <div class="text-4xl md:text-5xl font-black text-white mb-3 group-hover:scale-110 transition-transform">50K+</div>
                        <div class="text-white/80 text-sm font-medium">Pengguna Aktif</div>
                    </div>
                    <div class="text-center group">
                        <div class="text-4xl md:text-5xl font-black text-white mb-3 group-hover:scale-110 transition-transform">100+</div>
                        <div class="text-white/80 text-sm font-medium">Kota di Indonesia</div>
                    </div>
                    <div class="text-center group">
                        <div class="text-4xl md:text-5xl font-black text-white mb-3 group-hover:scale-110 transition-transform">99%</div>
                        <div class="text-white/80 text-sm font-medium">Kepuasan Pengguna</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <div class="w-6 h-10 border-2 border-white/50 rounded-full flex justify-center">
                <div class="w-1 h-3 bg-white/70 rounded-full mt-2 animate-pulse"></div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-24 bg-gradient-to-b from-gray-50 to-white relative">
        <!-- Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-20 right-10 w-40 h-40 bg-blue-100 rounded-full blur-3xl opacity-60"></div>
            <div class="absolute bottom-20 left-10 w-32 h-32 bg-purple-100 rounded-full blur-3xl opacity-60"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <!-- Section Header -->
            <div class="text-center mb-20">
                <div class="inline-flex items-center gap-2 px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-sm font-semibold mb-6">
                    <span>✨</span>
                    <span>Mengapa Memilih Kami</span>
                </div>
                <h2 class="text-4xl md:text-5xl font-black text-gray-900 mb-6">
                    Mengapa Memilih 
                    <span class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">TiketEvent?</span>
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                    Kami menyediakan pengalaman booking tiket yang mudah, aman, dan menyenangkan untuk semua jenis event di seluruh Indonesia.
                </p>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-6xl mx-auto">
                <!-- Feature 1 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:-translate-y-4 hover:border-blue-200">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-blue-500 to-blue-600 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg">
                            <span class="text-3xl text-white">🎫</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-blue-600 transition-colors">Booking Mudah & Cepat</h3>
                        <p class="text-gray-600 leading-relaxed text-lg">
                            Proses booking yang simpel dan intuitif. Dapatkan tiket impianmu hanya dalam 3 langkah mudah dan cepat.
                        </p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:-translate-y-4 hover:border-green-200">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-green-500 to-green-600 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg">
                            <span class="text-3xl text-white">🔒</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-green-600 transition-colors">Pembayaran Aman</h3>
                        <p class="text-gray-600 leading-relaxed text-lg">
                            Sistem pembayaran yang aman dengan berbagai metode: transfer bank, e-wallet, dan kartu kredit terpercaya.
                        </p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:-translate-y-4 hover:border-purple-200">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-purple-600 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg">
                            <span class="text-3xl text-white">🎭</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-purple-600 transition-colors">Event Beragam</h3>
                        <p class="text-gray-600 leading-relaxed text-lg">
                            Ribuan event menarik dari berbagai kategori: musik, olahraga, edukasi, hiburan, dan masih banyak lagi.
                        </p>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:-translate-y-4 hover:border-red-200 lg:col-start-1 lg:col-end-3">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-red-500 to-red-600 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg">
                            <span class="text-3xl text-white">🎧</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-red-600 transition-colors">Customer Support 24/7</h3>
                        <p class="text-gray-600 leading-relaxed text-lg">
                            Tim support yang siap membantu kapan saja. Hubungi kami melalui chat, email, atau telepon setiap saat.
                        </p>
                    </div>
                </div>

                <!-- Feature 5 -->
                <div class="group bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border border-gray-100 hover:-translate-y-4 hover:border-indigo-200">
                    <div class="text-center">
                        <div class="w-20 h-20 bg-gradient-to-br from-indigo-500 to-purple-500 rounded-3xl flex items-center justify-center mx-auto mb-6 group-hover:scale-110 group-hover:rotate-6 transition-all duration-300 shadow-lg">
                            <span class="text-3xl text-white">🎁</span>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-4 group-hover:text-indigo-600 transition-colors">Reward & Promo</h3>
                        <p class="text-gray-600 leading-relaxed text-lg">
                            Dapatkan poin reward setiap pembelian dan nikmati promo menarik untuk event favorit sepanjang tahun.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-24 bg-gradient-to-r from-blue-600 via-purple-600 to-indigo-600 relative overflow-hidden">
        <!-- Background Elements -->
        <div class="absolute inset-0">
            <div class="absolute top-10 left-10 w-32 h-32 bg-white/10 rounded-full blur-2xl animate-float"></div>
            <div class="absolute bottom-10 right-10 w-40 h-40 bg-yellow-300/20 rounded-full blur-3xl animate-float-delayed"></div>
            <div class="absolute top-1/2 left-1/4 w-24 h-24 bg-pink-300/20 rounded-full blur-xl animate-float-slow"></div>
        </div>
        
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
            <div class="animate-fade-in-up">
                <h2 class="text-4xl md:text-6xl font-black text-white mb-8 leading-tight">
                    Siap Menemukan Event 
                    <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">Impianmu?</span>
                </h2>
                <p class="text-xl md:text-2xl text-white/90 mb-12 max-w-3xl mx-auto leading-relaxed font-medium">
                    Bergabunglah dengan ribuan pengguna lainnya dan nikmati pengalaman booking tiket yang tak terlupakan di seluruh Indonesia.
                </p>
                <div class="flex flex-col sm:flex-row gap-6 justify-center">
                    <a href="/register" class="group inline-flex items-center gap-3 bg-white text-blue-700 hover:bg-gray-50 px-10 py-5 rounded-2xl font-bold text-xl shadow-2xl transition-all transform hover:scale-105">
                        <span class="text-2xl group-hover:animate-bounce"></span>
                        <span>Daftar Gratis Sekarang</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="flex items-center justify-center space-x-3 mb-6">
                <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <span class="text-white text-xl font-bold">🎫</span>
                </div>
                <span class="text-2xl font-bold bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">TiketEvent</span>
            </div>
            <p class="text-gray-400 text-lg">&copy; 2025 TiketEvent. All rights reserved.</p>
        </div>
    </footer>

    <!-- JavaScript -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });

        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('nav');
            if (window.scrollY > 100) {
                navbar.classList.add('shadow-xl');
                navbar.classList.remove('shadow-sm');
            } else {
                navbar.classList.remove('shadow-xl');
                navbar.classList.add('shadow-sm');
            }
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-fade-in-up');
                }
            });
        }, observerOptions);

        // Observe all feature cards
        document.querySelectorAll('.group').forEach(card => {
            observer.observe(card);
        });
    </script>

    <style>
        @keyframes fade-in-up {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-20px) rotate(5deg);
            }
        }

        @keyframes float-delayed {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-30px) rotate(-5deg);
            }
        }

        @keyframes float-slow {
            0%, 100% {
                transform: translateY(0px) rotate(0deg);
            }
            50% {
                transform: translateY(-15px) rotate(3deg);
            }
        }

        @keyframes gradient {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        .animate-fade-in-up {
            animation: fade-in-up 0.8s ease-out forwards;
        }

        .animate-float {
            animation: float 6s ease-in-out infinite;
        }

        .animate-float-delayed {
            animation: float-delayed 8s ease-in-out infinite;
        }

        .animate-float-slow {
            animation: float-slow 10s ease-in-out infinite;
        }

        .animate-gradient {
            background-size: 200% 200%;
            animation: gradient 3s ease infinite;
        }

        .shadow-3xl {
            box-shadow: 0 35px 60px -12px rgba(0, 0, 0, 0.25);
        }
    </style>
</body>
</html>
<?php /**PATH D:\tiket-event-backend\resources\views/landing.blade.php ENDPATH**/ ?>
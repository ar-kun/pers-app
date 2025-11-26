<x-filament-panels::page.simple>
    @push('styles')
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @endpush

    <style>
        /* Override Filament container */
        .fi-simple-page {
            max-width: 100% !important;
            padding: 0 !important;
        }
        
        body {
            font-family: 'Inter', sans-serif;
        }

        .login-container {
            position: fixed;
            inset: 0;
            background-color: #e0f2fe;
            background-image: radial-gradient(circle at 25% 25%, rgba(14, 165, 233, 0.1) 0%, transparent 50%),
                radial-gradient(circle at 75% 75%, rgba(14, 165, 233, 0.08) 0%, transparent 50%);
        }

        .smooth-fade {
            animation: smoothFade 0.7s ease-out;
        }

        @keyframes smoothFade {
            from {
                opacity: 0;
                transform: translateY(15px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .sky-gradient {
            background: linear-gradient(135deg, #0ea5e9 0%, #0369a1 100%);
        }

        .card-hover {
            transition: all 0.3s ease;
        }
        
        .card-hover:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(14, 165, 233, 0.15);
        }

        .float-animation {
            animation: floating 3s ease-in-out infinite;
        }

        @keyframes floating {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-15px);
            }
        }

        .wave-bg {
            position: relative;
            overflow: hidden;
        }

        .wave-bg::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 200%;
            height: 100%;
            background: linear-gradient(to right, rgba(255, 255, 255, 0.1) 0%, rgba(255, 255, 255, 0.2) 50%, rgba(255, 255, 255, 0.1) 100%);
            animation: wave 10s linear infinite;
        }

        @keyframes wave {
            0% {
                transform: translateX(0);
            }
            100% {
                transform: translateX(-50%);
            }
        }

        /* Scroll Styles */
        .left-section-scroll {
            max-height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .left-section-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .left-section-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .left-section-scroll::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .left-section-scroll::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>

    <div class="login-container">
        <div class="min-h-screen flex">
            <!-- Left Section - Login Card -->
            <div class="flex-1 left-section-scroll p-4 md:p-8">
                <div class="max-w-md w-full mx-auto smooth-fade py-8">
                    <!-- Logo -->
                    <div class="text-center mb-6">
                        <div class="w-16 h-16 bg-sky-500 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                            <img src="{{ asset('assets/images/logo-ummi.png') }}" alt="Logo UMMI" class="h-12 w-12 object-contain">
                        </div>
                        <h1 class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">UPM UMMI</h1>
                        <p class="text-gray-600 dark:text-gray-400 mt-2 text-sm">Unit Pers Mahasiswa</p>
                    </div>

                    <!-- Login Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 md:p-8 card-hover">
                        <div class="mb-6">
                            <h2 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white mb-2">Selamat Datang</h2>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Masuk ke akun pers Anda</p>
                        </div>

                        {{-- Filament Login Form --}}
                        <div class="space-y-4">
                            {{ $this->content }}
                        </div>

                        {{-- Registration Link --}}
                        @if (filament()->hasRegistration())
                            <div class="mt-4 text-center">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Belum punya akun?</span>
                                <a href="{{ filament()->getRegistrationUrl() }}" class="text-sm font-semibold text-sky-500 hover:text-sky-600 dark:text-sky-400 dark:hover:text-sky-300 ml-1">
                                    Daftar sekarang
                                </a>
                            </div>
                        @endif

                        {{-- Footer inside card --}}
                        <p class="mt-6 text-center text-xs text-gray-600 dark:text-gray-400">
                            &copy; {{ date('Y') }} UPM UMMI. All rights reserved.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Right Section - Visual -->
            <div class="hidden lg:flex flex-1 sky-gradient wave-bg items-center justify-center p-8 relative sticky top-0 h-screen">
                <div class="text-center text-white max-w-lg relative z-10">
                    <!-- Main Visual -->
                    <div class="mb-8 relative">
                        <!-- News Hub Illustration -->
                        <div class="relative w-64 h-64 mx-auto">
                            <!-- Central Hub -->
                            <div class="absolute inset-0 flex items-center justify-center float-animation">
                                <div class="w-40 h-40 bg-white/20 rounded-3xl backdrop-blur-md flex items-center justify-center shadow-2xl border-4 border-white/30">
                                    <div class="text-center">
                                        <i class="fas fa-newspaper text-white text-4xl mb-2"></i>
                                        <div class="text-white font-bold text-xs">PERS MAHASISWA</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Floating Elements -->
                            <div class="absolute top-0 left-1/2 -translate-x-1/2 -translate-y-2">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-xl float-animation" style="animation-delay: 0.5s">
                                    <i class="fas fa-pen-fancy text-sky-500 text-lg"></i>
                                </div>
                            </div>

                            <div class="absolute bottom-0 left-1/2 -translate-x-1/2 translate-y-2">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-xl float-animation" style="animation-delay: 1s">
                                    <i class="fas fa-camera text-red-400 text-lg"></i>
                                </div>
                            </div>

                            <div class="absolute left-0 top-1/2 -translate-y-1/2 -translate-x-2">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-xl float-animation" style="animation-delay: 1.5s">
                                    <i class="fas fa-book text-sky-500 text-lg"></i>
                                </div>
                            </div>

                            <div class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-2">
                                <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center shadow-xl float-animation" style="animation-delay: 2s">
                                    <i class="fas fa-microphone text-red-400 text-lg"></i>
                                </div>
                            </div>

                            <!-- Corner Elements -->
                            <div class="absolute top-4 left-4">
                                <div class="w-8 h-8 bg-white/20 rounded-lg backdrop-blur-sm"></div>
                            </div>
                            <div class="absolute top-4 right-4">
                                <div class="w-8 h-8 bg-white/20 rounded-lg backdrop-blur-sm"></div>
                            </div>
                            <div class="absolute bottom-4 left-4">
                                <div class="w-8 h-8 bg-white/20 rounded-lg backdrop-blur-sm"></div>
                            </div>
                            <div class="absolute bottom-4 right-4">
                                <div class="w-8 h-8 bg-white/20 rounded-lg backdrop-blur-sm"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="mb-6">
                        <h2 class="text-3xl font-bold mb-3">Platform Jurnalistik Mahasiswa</h2>
                        <p class="text-lg text-white text-opacity-95 leading-relaxed">
                            Bergabung dengan komunitas jurnalis mahasiswa yang menyampaikan berita dari berbagai sudut kampus.
                        </p>
                    </div>

                    <!-- Features -->
                    <div class="space-y-2 mb-6">
                        <div class="flex items-center justify-center space-x-3">
                            <div class="w-7 h-7 bg-white/25 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <span class="text-white/95 text-sm">Liputan berita kampus real-time</span>
                        </div>
                        <div class="flex items-center justify-center space-x-3">
                            <div class="w-7 h-7 bg-white/25 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <span class="text-white/95 text-sm">Jaringan jurnalis terpercaya</span>
                        </div>
                        <div class="flex items-center justify-center space-x-3">
                            <div class="w-7 h-7 bg-white/25 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check text-white text-xs"></i>
                            </div>
                            <span class="text-white/95 text-sm">Publikasi konten berkualitas</span>
                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="grid grid-cols-3 gap-4">
                        <div class="bg-white/15 bg-opacity-15 backdrop-blur-sm rounded-xl p-4">
                            <div class="text-2xl font-bold">1000+</div>
                            <div class="text-xs text-white text-opacity-80">Pembaca</div>
                        </div>
                        <div class="bg-white/15 backdrop-blur-sm rounded-xl p-4">
                            <div class="text-2xl font-bold">50+</div>
                            <div class="text-xs text-white text-opacity-80">Artikel</div>
                        </div>
                        <div class="bg-white/15 backdrop-blur-sm rounded-xl p-4">
                            <div class="text-2xl font-bold">24/7</div>
                            <div class="text-xs text-white text-opacity-80">Aktif</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-filament-panels::page.simple>
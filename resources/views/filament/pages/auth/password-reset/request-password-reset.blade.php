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
            <!-- Left Section - Password Reset Request Card -->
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

                    <!-- Password Reset Card -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 md:p-8 card-hover">
                        <div class="mb-6">
                            <h2 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white mb-2">Lupa Kata Sandi?</h2>
                            <p class="text-gray-600 dark:text-gray-400 text-sm">Masukkan email Anda untuk mengatur ulang kata sandi</p>
                        </div>

                        {{-- Filament Password Reset Form --}}
                        <div class="space-y-4">
                            {{ $this->content }}
                        </div>

                        {{-- Login Link --}}
                        <div class="mt-4 text-center">
                            <span class="text-sm text-gray-600 dark:text-gray-400">Ingat kata sandi Anda?</span>
                            <a href="{{ filament()->getLoginUrl() }}" class="text-sm font-semibold text-sky-500 hover:text-sky-600 dark:text-sky-400 dark:hover:text-sky-300 ml-1">
                                Masuk sekarang
                            </a>
                        </div>

                        {{-- Footer inside card --}}
                        <p class="mt-6 text-center text-xs text-gray-600 dark:text-gray-400">
                            &copy; {{ date('Y') }} UPM UMMI by <a href="https://github.com/ar-kun" class="underline text-blue-500">@arkun</a>. All rights reserved.
                        </p>
                    </div>
                </div>
            </div>

            <x-auth-visual-section 
                title="Keamanan Akun Anda Prioritas Kami"
                description="Kami akan mengirimkan link reset kata sandi ke email Anda. Proses aman dan mudah."
                icon="lock"
                iconLabel="KEAMANAN"
                :features="[
                    'Reset kata sandi dalam hitungan menit',
                    'Link aman dikirim ke email Anda',
                    'Perlindungan data terjamin'
                ]"
                :stats="[
                    ['value' => '100%', 'label' => 'Aman'],
                    ['value' => '<5min', 'label' => 'Proses'],
                    ['value' => '24/7', 'label' => 'Support']
                ]"
            />
        </div>
    </div>
</x-filament-panels::page.simple>

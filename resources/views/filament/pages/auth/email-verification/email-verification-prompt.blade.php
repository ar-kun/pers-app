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

        /* Email Verification Specific Styles */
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

        .info-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 0.75rem;
            padding: 1rem;
            margin-bottom: 1rem;
        }

        .info-box-dark {
            background: #1e3a5f;
            border-color: #2563eb;
        }

        .email-badge {
            background: #dbeafe;
            color: #1e40af;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            word-break: break-all;
            margin: 0.75rem 0;
            display: inline-block;
        }

        .email-badge-dark {
            background: #1e3a5f;
            color: #93c5fd;
        }

        .steps-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 1.5rem 0;
        }

        .step {
            flex: 1;
            text-align: center;
        }

        .step-circle {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .step-completed {
            background: #22c55e;
            color: white;
        }

        .step-active {
            background: #3b82f6;
            color: white;
        }

        .step-pending {
            background: #e5e7eb;
            color: #6b7280;
        }

        .step-pending-dark {
            background: #374151;
            color: #9ca3af;
        }

        .step-line {
            flex: 1;
            height: 2px;
            background: #e5e7eb;
            margin: 0 0.5rem;
        }

        .step-line-active {
            background: #3b82f6;
        }

        .step-line-dark {
            background: #374151;
        }

        .tips-list {
            list-style: none;
            padding: 0;
            margin: 1rem 0 0 0;
        }

        .tips-list li {
            display: flex;
            align-items: start;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
            font-size: 0.875rem;
            color: #4b5563;
        }

        .tips-list-dark li {
            color: #9ca3af;
        }

        .tips-list li i {
            color: #3b82f6;
            margin-top: 0.125rem;
        }

        .resend-section {
            background: #f9fafb;
            border-radius: 0.75rem;
            padding: 1rem;
            margin-top: 1rem;
        }

        .resend-section-dark {
            background: #1f2937;
        }
    </style>

    @if (filament()->hasEmailVerification() && ! filament()->auth()->user()->hasVerifiedEmail())
        <div class="login-container">
            <div class="min-h-screen flex">
                <!-- Left Section - Email Verification Card -->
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

                        <!-- Email Verification Card -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 md:p-8 card-hover">
                            <div class="mb-6">
                                <h2 class="text-xl md:text-2xl font-bold text-gray-900 dark:text-white mb-2">Verifikasi Email Anda</h2>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">Langkah terakhir untuk mengaktifkan akun</p>
                            </div>

                            <div class="verification-content space-y-4">
                                <!-- Info Message -->
                                <div class="info-box dark:info-box-dark">
                                    <p class="text-sm text-gray-700 dark:text-gray-300">
                                        Kami telah mengirimkan email verifikasi ke:
                                    </p>
                                    <div class="email-badge dark:email-badge-dark text-sm">
                                        <i class="fas fa-envelope mr-2"></i>{{ filament()->auth()->user()->getEmailForVerification() }}
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-400">
                                        Silakan periksa inbox Anda dan klik link verifikasi untuk mengaktifkan akun.
                                    </p>
                                </div>

                                <!-- Progress Steps -->
                                <div class="steps-container">
                                    <div class="step">
                                        <div class="step-circle step-completed">
                                            <i class="fas fa-check"></i>
                                        </div>
                                        <div class="text-xs font-medium text-gray-700 dark:text-gray-300">Email Terkirim</div>
                                    </div>
                                    <div class="step-line step-line-active dark:step-line-dark"></div>
                                    <div class="step">
                                        <div class="step-circle step-active">
                                            2
                                        </div>
                                        <div class="text-xs font-medium text-gray-700 dark:text-gray-300">Verifikasi</div>
                                    </div>
                                    <div class="step-line dark:step-line-dark"></div>
                                    <div class="step">
                                        <div class="step-circle step-pending dark:step-pending-dark">
                                            3
                                        </div>
                                        <div class="text-xs font-medium text-gray-700 dark:text-gray-300">Selesai</div>
                                    </div>
                                </div>

                                <!-- Resend Section -->
                                <div class="resend-section dark:resend-section-dark">
                                    <div class="flex items-center justify-between gap-4">
                                        <div>
                                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">Belum menerima email?</p>
                                            <p class="text-xs text-gray-500 dark:text-gray-400">Periksa folder spam atau kirim ulang</p>
                                        </div>
                                        <div>
                                            {{ $this->resendNotificationAction }}
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Logout Button -->
                                <div class="pt-2">
                                    <form method="POST" action="{{ filament()->getLogoutUrl() }}">
                                        @csrf
                                        <button type="submit" class="w-full bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300 font-semibold py-2.5 px-4 rounded-lg transition-colors duration-200 flex items-center justify-center gap-2">
                                            <i class="fas fa-sign-out-alt"></i>
                                            <span>Keluar dari Akun</span>
                                        </button>
                                    </form>
                                </div>

                                <!-- Tips -->
                                <div>
                                    <div class="flex items-center gap-2 mb-3">
                                        <i class="fas fa-lightbulb text-sky-500"></i>
                                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">Tips Verifikasi</span>
                                    </div>
                                    <ul class="tips-list dark:tips-list-dark">
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Periksa folder spam/junk email Anda</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Tunggu beberapa menit untuk email masuk</span>
                                        </li>
                                        <li>
                                            <i class="fas fa-check-circle"></i>
                                            <span>Pastikan email address sudah benar</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            {{-- Footer inside card --}}
                            <p class="mt-6 text-center text-xs text-gray-600 dark:text-gray-400">
                                &copy; {{ date('Y') }} UPM UMMI by <a href="https://github.com/ar-kun" class="underline text-blue-500">@arkun</a>. All rights reserved.
                            </p>
                        </div>
                    </div>
                </div>

                <x-auth-visual-section 
                    title="Satu Langkah Lagi!"
                    description="Verifikasi email Anda untuk mulai mengakses semua fitur platform pers mahasiswa."
                    icon="envelope-open-text"
                    iconLabel="VERIFIKASI"
                    :features="[
                        'Akses penuh ke platform',
                        'Keamanan akun terjamin',
                        'Mulai publikasikan artikel'
                    ]"
                    :stats="[
                        ['value' => '1 min', 'label' => 'Verifikasi'],
                        ['value' => '100%', 'label' => 'Aman'],
                        ['value' => '24/7', 'label' => 'Support']
                    ]"
                />
            </div>
        </div>
    @endif
</x-filament-panels::page.simple>
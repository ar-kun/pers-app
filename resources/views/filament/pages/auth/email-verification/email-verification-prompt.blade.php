<x-filament-panels::page.simple>
    @push('styles')
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @endpush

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
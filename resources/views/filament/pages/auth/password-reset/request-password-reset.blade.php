<x-filament-panels::page.simple>
    @push('styles')
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @endpush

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

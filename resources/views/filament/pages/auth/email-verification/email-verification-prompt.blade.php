<x-filament-panels::page.simple>
    @if (filament()->hasEmailVerification() && ! filament()->auth()->user()->hasVerifiedEmail())
        <div class="email-verification-container">
            <!-- Animated Email Icon -->
            <div class="email-verification-icon-wrapper">
                <div class="email-icon-pulse">
                    <svg class="email-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                    <div class="email-envelope-animation">
                        <svg class="envelope-check" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Title Section -->
            <div class="email-verification-title">
                <h2 class="verification-main-title">Verifikasi Email Anda</h2>
                <p class="verification-subtitle">Langkah terakhir untuk mengaktifkan akun Anda</p>
            </div>

            <!-- Message Card -->
            <div class="email-verification-message-card">
                <div class="message-card-content">
                    <div class="message-icon-wrapper">
                        <svg class="message-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                        </svg>
                    </div>
                    <div class="message-text-wrapper">
                        <p class="message-text">
                            Kami telah mengirimkan email verifikasi ke
                        </p>
                        <div class="email-address-badge">
                            <svg class="email-badge-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 9v.906a2.25 2.25 0 01-1.183 1.981l-6.478 3.488M2.25 9v.906a2.25 2.25 0 001.183 1.981l6.478 3.488m8.839 2.51l-4.66-2.51m0 0l-1.023-.55a2.25 2.25 0 00-2.134 0l-1.022.55m0 0l-4.661 2.51m16.5 1.615a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V8.844a2.25 2.25 0 011.183-1.98l7.5-4.04a2.25 2.25 0 012.134 0l7.5 4.04a2.25 2.25 0 011.183 1.98V19.5z" />
                            </svg>
                            <span class="email-address-text">{{ filament()->auth()->user()->getEmailForVerification() }}</span>
                        </div>
                        <p class="message-instruction">
                            Silakan periksa inbox Anda dan klik link verifikasi untuk mengaktifkan akun.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Progress Steps -->
            <div class="verification-steps-wrapper">
                <div class="verification-step completed">
                    <div class="step-icon-wrapper">
                        <svg class="step-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                        </svg>
                    </div>
                    <span class="step-label">Email Terkirim</span>
                </div>
                <div class="step-connector active"></div>
                <div class="verification-step active">
                    <div class="step-icon-wrapper">
                        <span class="step-number">2</span>
                    </div>
                    <span class="step-label">Verifikasi</span>
                </div>
                <div class="step-connector"></div>
                <div class="verification-step">
                    <div class="step-icon-wrapper">
                        <span class="step-number">3</span>
                    </div>
                    <span class="step-label">Selesai</span>
                </div>
            </div>

            <!-- Resend Section -->
            <div class="email-resend-section">
                <div class="resend-card">
                    <div class="resend-content">
                        <svg class="resend-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div class="resend-text-wrapper">
                            <p class="resend-question">Belum menerima email?</p>
                            <p class="resend-hint">Periksa folder spam atau kirim ulang</p>
                        </div>
                    </div>
                    <div class="resend-action-wrapper">
                        {{ $this->resendNotificationAction }}
                    </div>
                </div>
            </div>

            <!-- Help Tips -->
            <div class="verification-tips">
                <div class="tips-header">
                    <svg class="tips-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                    </svg>
                    <span class="tips-title">Tips Verifikasi</span>
                </div>
                <ul class="tips-list">
                    <li class="tip-item">
                        <svg class="tip-check-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Periksa folder spam/junk email Anda</span>
                    </li>
                    <li class="tip-item">
                        <svg class="tip-check-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Tunggu beberapa menit untuk email masuk</span>
                    </li>
                    <li class="tip-item">
                        <svg class="tip-check-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Pastikan email address sudah benar</span>
                    </li>
                </ul>
            </div>
        </div>
    @endif
</x-filament-panels::page.simple>
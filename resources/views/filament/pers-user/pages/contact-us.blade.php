<x-filament-panels::page class="contact-page-full-width">
    <div class="contact-page-wrapper">
        <!-- Hero Section -->
        <section class="contact-hero">
            <div class="contact-hero-content">
                <div class="contact-hero-text">
                    <h1 class="contact-hero-title">{{ __('Get in Touch') }}</h1>
                    <p class="contact-hero-subtitle">
                        {{ __('We\'d love to hear from you. Send us a message and we\'ll respond as soon as possible.') }}
                    </p>
                </div>
                <div class="contact-hero-visual">
                    <div class="contact-hero-circle circle-1"></div>
                    <div class="contact-hero-circle circle-2"></div>
                    <div class="contact-hero-circle circle-3"></div>
                </div>
            </div>
        </section>

        <!-- Main Contact Content -->
        <div class="contact-main-grid">
            <div class="contact-company-info">
                @php
                    $company = $this->getCompany();
                    $company_bio = app()->getLocale() === 'en' ? $company->about_en : $company->about;
                @endphp

                <div class="company-header">
                    <div class="company-logo-wrapper">
                        <div class="company-logo-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    </div>
                    <div class="company-name-section">
                        <h2 class="company-name">{{ $company->name }}</h2>
                        <p class="company-bio">{{ $company_bio }}</p>
                    </div>
                </div>

                <div class="company-details-grid">
                    <div class="company-detail-item">
                        <div class="detail-icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div class="detail-content">
                            <span class="detail-label">{{ __('Address') }}</span>
                            <span class="detail-value">{{ $company->address }}</span>
                        </div>
                    </div>

                    <div class="company-detail-item">
                        <div class="detail-icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                        </div>
                        <div class="detail-content">
                            <span class="detail-label">{{ __('Phone') }}</span>
                            <span class="detail-value">{{ $company->phone }}</span>
                        </div>
                    </div>

                    <div class="company-detail-item">
                        <div class="detail-icon-wrapper">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="detail-content">
                            <span class="detail-label">{{ __('Email') }}</span>
                            <span class="detail-value">{{ $company->email }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Organization Info Section -->
        <section class="org-info-section">
            <div class="org-info-container">
                <div class="org-info-header">
                    <h2 class="org-info-title">{{ __('Visi & Misi UPM UMMI') }}</h2>
                </div>

                <div class="org-info-grid">
                    @forelse ($this->getVisions() as $item)
                        <div class="org-info-card">
                            <div class="org-info-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                                </svg>
                            </div>
                            <h3 class="org-info-card-title">{{ __('Our Mission') }}</h3>
                            <p class="org-info-card-text">
                                {{ $item->content }}
                            </p>
                        </div>
                    @empty
                    @endforelse


                    @forelse ($this->getMissions() as $item)
                        <div class="org-info-card">
                            <div class="org-info-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </div>
                            <h3 class="org-info-card-title">{{ __('Our Vision') }}</h3>
                            <p class="org-info-card-text">
                                {{ $item->content }}
                            </p>
                        </div>
                    @empty
                    @endforelse


                </div>
            </div>
        </section>

        <!-- Map Section -->
        <section class="map-section">
            <div class="map-container">
                <div class="map-wrapper">
                    <div class="map-container fade-in" style="animation-delay: 0.6s;">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.7643442645253!2d106.93151787587594!3d-6.918751867719516!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e683633fcd15215%3A0x261f558445241e0c!2sUniversitas%20Muhammadiyah%20Sukabumi!5e0!3m2!1sid!2sid!4v1764924667386!5m2!1sid!2sid"
                            width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <div class="map-overlay">
                        <div class="map-info">
                            <h3 class="map-info-title">Universitas Muhammadiyah Sukabumi</h3>
                            <p class="map-info-address">Jl. R. Syamsudin S.H. No.50, Cikole, Sukabumi, Jawa Barat 43113
                            </p>
                            <div class="map-actions">
                                <a href="https://maps.google.com/?q=-6.9175,106.9344" target="_blank"
                                    class="map-btn">
                                    {{ __('Open in Google Maps') }}
                                </a>
                                <button class="map-btn secondary" onclick="getDirections()">
                                    {{ __('Get Directions') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Section -->
        <section id="faq" class="my-10 w-full max-w-9/10 2xl:max-w-7/10 mx-auto">
            <div class="flex flex-col items-center justify-center mb-8 faq-container">
                <div class="faq-header text-center w-full">
                    <h2 class="faq-title">{{ __('Frequently Asked Questions') }}</h2>
                    <p class="faq-subtitle">{{ __('Find answers to common questions about UPM UMMI') }}
                    </p>
                </div>
            </div>
            <div class="flex flex-col lg:flex-row gap-8">
                <!-- FAQ Accordion -->
                <div class="w-full lg:w-1/2 flex flex-col gap-4" x-data="{ openFaq: 1 }">
                    <!-- FAQ Item 1 -->
                    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md"
                        :class="{ 'ring-2 ring-[#2F4D65]/20': openFaq === 1 }">
                        <button @click="openFaq = openFaq === 1 ? null : 1"
                            class="w-full px-6 py-4 flex items-center justify-between text-left transition-colors"
                            :class="openFaq === 1 ? 'bg-[#D5EEF0]/30' : 'hover:bg-gray-50'">
                            <span class="text-[#2F4D65] font-semibold pr-4">Figma ipsum component variant main layer
                                ?</span>
                            <svg class="w-5 h-5 text-[#2F4D65] transition-transform duration-300 flex-shrink-0"
                                :class="{ 'rotate-180': openFaq === 1 }" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openFaq === 1" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 max-h-0" x-transition:enter-end="opacity-100 max-h-96"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 max-h-96" x-transition:leave-end="opacity-0 max-h-0"
                            class="overflow-hidden">
                            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor
                                incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                exercitation ullamco laboris.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 2 -->
                    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md"
                        :class="{ 'ring-2 ring-[#2F4D65]/20': openFaq === 2 }">
                        <button @click="openFaq = openFaq === 2 ? null : 2"
                            class="w-full px-6 py-4 flex items-center justify-between text-left transition-colors"
                            :class="openFaq === 2 ? 'bg-[#D5EEF0]/30' : 'hover:bg-gray-50'">
                            <span class="text-[#2F4D65] font-semibold pr-4">Slice vertical frame component scrolling
                                ?</span>
                            <svg class="w-5 h-5 text-[#2F4D65] transition-transform duration-300 flex-shrink-0"
                                :class="{ 'rotate-180': openFaq === 2 }" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openFaq === 2" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 max-h-0" x-transition:enter-end="opacity-100 max-h-96"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 max-h-96" x-transition:leave-end="opacity-0 max-h-0"
                            class="overflow-hidden">
                            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor
                                incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                exercitation ullamco laboris.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 3 -->
                    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md"
                        :class="{ 'ring-2 ring-[#2F4D65]/20': openFaq === 3 }">
                        <button @click="openFaq = openFaq === 3 ? null : 3"
                            class="w-full px-6 py-4 flex items-center justify-between text-left transition-colors"
                            :class="openFaq === 3 ? 'bg-[#D5EEF0]/30' : 'hover:bg-gray-50'">
                            <span class="text-[#2F4D65] font-semibold pr-4">Pen bold content mask device ipsum inspect
                                ?</span>
                            <svg class="w-5 h-5 text-[#2F4D65] transition-transform duration-300 flex-shrink-0"
                                :class="{ 'rotate-180': openFaq === 3 }" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openFaq === 3" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 max-h-0" x-transition:enter-end="opacity-100 max-h-96"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 max-h-96" x-transition:leave-end="opacity-0 max-h-0"
                            class="overflow-hidden">
                            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor
                                incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                exercitation ullamco laboris.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ Item 4 -->
                    <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md"
                        :class="{ 'ring-2 ring-[#2F4D65]/20': openFaq === 4 }">
                        <button @click="openFaq = openFaq === 4 ? null : 4"
                            class="w-full px-6 py-4 flex items-center justify-between text-left transition-colors"
                            :class="openFaq === 4 ? 'bg-[#D5EEF0]/30' : 'hover:bg-gray-50'">
                            <span class="text-[#2F4D65] font-semibold pr-4">Ellipse line share asset prototype ?</span>
                            <svg class="w-5 h-5 text-[#2F4D65] transition-transform duration-300 flex-shrink-0"
                                :class="{ 'rotate-180': openFaq === 4 }" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 9l-7 7-7-7" />
                            </svg>
                        </button>
                        <div x-show="openFaq === 4" x-transition:enter="transition ease-out duration-300"
                            x-transition:enter-start="opacity-0 max-h-0" x-transition:enter-end="opacity-100 max-h-96"
                            x-transition:leave="transition ease-in duration-200"
                            x-transition:leave-start="opacity-100 max-h-96" x-transition:leave-end="opacity-0 max-h-0"
                            class="overflow-hidden">
                            <div class="px-6 pb-4 text-gray-600 leading-relaxed">
                                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor
                                incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud
                                exercitation ullamco laboris.
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="w-full lg:w-1/2">
                    <div class="rounded-3xl p-8 shadow-lg backdrop-blur-sm"
                        style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
                        <form x-data="{
                            email: '',
                            message: '',
                            submitted: false,
                            submitForm() {
                                // Simulasi pengiriman form
                                this.submitted = true;
                                setTimeout(() => {
                                    this.submitted = false;
                                    this.email = '';
                                    this.message = '';
                                }, 3000);
                            }
                        }" @submit.prevent="submitForm" class="space-y-5">

                            <!-- Email Input -->
                            <div>
                                <label for="email"
                                    class="block text-sm font-medium text-[#2F4D65] mb-2">Email</label>
                                <input type="email" id="email" x-model="email" required
                                    placeholder="Masukkan email Anda"
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/80 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-[#2F4D65] focus:border-transparent transition-all duration-300 placeholder-gray-400">
                            </div>

                            <!-- Message Textarea -->
                            <div>
                                <label for="message"
                                    class="block text-sm font-medium text-[#2F4D65] mb-2">Message</label>
                                <textarea id="message" x-model="message" required rows="5" placeholder="Tulis pesan Anda di sini..."
                                    class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/80 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-[#2F4D65] focus:border-transparent transition-all duration-300 placeholder-gray-400 resize-none"></textarea>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit"
                                class="text-md py-2 px-5 bg-[#D5EEF0] rounded-xl border border-[#2F4D65] custom-button-shadow text-[#2F4D65] w-full"
                                :class="{ 'opacity-75 cursor-not-allowed': submitted }" :disabled="submitted">
                                <span x-show="!submitted">Kirim</span>
                                <span x-show="submitted" class="flex items-center gap-2">
                                    <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10"
                                            stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                        </path>
                                    </svg>
                                    Mengirim...
                                </span>
                            </button>

                            <!-- Success Message -->
                            <div x-show="submitted" x-transition.opacity.duration.500ms
                                class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl text-center">
                                <p class="font-medium">Pesan berhasil dikirim! Terima kasih.</p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>

    @push('styles')
        <style>
            /* Override Filament default padding */
            .contact-page-full-width {
                padding: 0 !important;
                margin: 0 !important;
            }

            .contact-page-full-width>div {
                max-width: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            /* Force full width on all screen sizes */
            .fi-section-content-ctn,
            .fi-page {
                padding: 0 !important;
                margin: 0 !important;
            }

            .contact-page-wrapper {
                min-height: 100vh;
                background: linear-gradient(135deg, #f9f8fd 0%, #f0f4f8 100%);
                padding: 0;
                margin: 0;
                width: 100vw;
                margin-left: calc(-50vw + 50%);
                margin-right: calc(-50vw + 50%);
            }

            /* Hero Section */
            .contact-hero {
                background: linear-gradient(135deg, #2f4d65 0%, #1a2f3d 100%);
                color: white;
                padding: 4rem 2rem;
                position: relative;
                overflow: hidden;
            }

            .contact-hero-content {
                max-width: 1200px;
                margin: 0 auto;
                display: grid;
                grid-template-columns: 1fr 300px;
                gap: 3rem;
                align-items: center;
                position: relative;
                z-index: 10;
            }

            .contact-hero-title {
                font-size: 3.5rem;
                font-weight: 800;
                margin-bottom: 1.5rem;
                font-family: "Playfair", serif;
                line-height: 1.2;
            }

            .contact-hero-subtitle {
                font-size: 1.25rem;
                opacity: 0.9;
                line-height: 1.6;
                max-width: 500px;
            }

            .contact-hero-visual {
                position: relative;
                height: 250px;
            }

            .contact-hero-circle {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                animation: float 6s ease-in-out infinite;
            }

            .circle-1 {
                width: 100px;
                height: 100px;
                top: 0;
                right: 0;
                animation-delay: 0s;
            }

            .circle-2 {
                width: 150px;
                height: 150px;
                top: 50px;
                right: 50px;
                animation-delay: 2s;
            }

            .circle-3 {
                width: 80px;
                height: 80px;
                top: 120px;
                right: 20px;
                animation-delay: 4s;
            }

            @keyframes float {

                0%,
                100% {
                    transform: translateY(0px) rotate(0deg);
                }

                50% {
                    transform: translateY(-20px) rotate(10deg);
                }
            }

            /* Main Grid */
            .contact-main-grid {
                max-width: 1200px;
                margin: -5rem auto 0;
                padding: 0 2rem;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
                position: relative;
                z-index: 20;
            }

            .contact-company-info {
                background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
                border-radius: 24px;
                padding: 3rem;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
                /* border: 1px solid rgba(47, 77, 101, 0.1); */
                grid-column: span 2;
                position: relative;
                overflow: hidden;
            }

            @keyframes gradientShift {

                0%,
                100% {
                    background-position: 0% 50%;
                }

                50% {
                    background-position: 100% 50%;
                }
            }

            .company-header {
                display: flex;
                gap: 2rem;
                align-items: flex-start;
                margin-bottom: 3rem;
                padding-bottom: 2rem;
                border-bottom: 2px solid #e2e8f0;
            }

            .company-logo-wrapper {
                flex-shrink: 0;
            }

            .company-logo-icon {
                width: 80px;
                height: 80px;
                background: linear-gradient(135deg, #2f4d65 0%, #1a2f3d 100%);
                border-radius: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                box-shadow: 0 10px 30px rgba(47, 77, 101, 0.3);
            }

            .company-logo-icon svg {
                width: 40px;
                height: 40px;
            }

            .company-name-section {
                flex: 1;
            }

            .company-name {
                font-size: 2.25rem;
                font-weight: 800;
                color: #2f4d65;
                margin-bottom: 1rem;
                font-family: "Playfair", serif;
                line-height: 1.2;
            }

            .company-bio {
                font-size: 1.1rem;
                color: #4a5568;
                line-height: 1.7;
                margin: 0;
            }

            .company-details-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 1.5rem;
            }

            .company-detail-item {
                background: white;
                padding: 1.75rem;
                border-radius: 16px;
                display: flex;
                align-items: flex-start;
                gap: 1.25rem;
                transition: all 0.3s ease;
                border: 1px solid #e2e8f0;
                position: relative;
                overflow: hidden;
            }

            .company-detail-item::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                width: 4px;
                height: 100%;
                background: linear-gradient(180deg, #2f4d65, #1a2f3d);
                transform: scaleY(0);
                transition: transform 0.3s ease;
            }

            .company-detail-item:hover {
                transform: translateY(-5px);
                box-shadow: 0 15px 40px rgba(47, 77, 101, 0.15);
                border-color: #2f4d65;
            }

            .company-detail-item:hover::before {
                transform: scaleY(1);
            }

            .detail-icon-wrapper {
                width: 48px;
                height: 48px;
                background: linear-gradient(135deg, #f0f4f8, #e2e8f0);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: #2f4d65;
                flex-shrink: 0;
                transition: all 0.3s ease;
            }

            .detail-icon-wrapper svg {
                width: 24px;
                height: 24px;
            }

            .company-detail-item:hover .detail-icon-wrapper {
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                color: white;
                transform: scale(1.1) rotate(5deg);
            }

            .detail-content {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
                flex: 1;
            }

            .detail-label {
                font-size: 0.875rem;
                font-weight: 600;
                color: #718096;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .detail-value {
                font-size: 1.05rem;
                font-weight: 600;
                color: #2d3748;
                line-height: 1.5;
                word-break: break-word;
            }

            /* Contact Info Card */
            .contact-info-card {
                background: white;
                border-radius: 24px;
                padding: 3rem;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(47, 77, 101, 0.1);
            }

            .contact-info-header {
                margin-bottom: 2.5rem;
            }

            .contact-info-title {
                font-size: 2rem;
                font-weight: 700;
                color: #2f4d65;
                margin-bottom: 0.75rem;
                font-family: "Playfair", serif;
            }

            .contact-info-subtitle {
                color: #718096;
                font-size: 1.1rem;
                line-height: 1.6;
            }

            .contact-info-items {
                display: flex;
                flex-direction: column;
                gap: 2rem;
                margin-bottom: 3rem;
            }

            .contact-info-item {
                display: flex;
                gap: 1.5rem;
                align-items: flex-start;
                padding: 1.5rem;
                border-radius: 16px;
                transition: all 0.3s ease;
                cursor: pointer;
            }

            .contact-info-item:hover {
                background: #f8fafc;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            }

            .contact-info-icon {
                width: 50px;
                height: 50px;
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                flex-shrink: 0;
                transition: all 0.3s ease;
            }

            .contact-info-icon svg {
                width: 24px;
                height: 24px;
            }

            .contact-info-item:hover .contact-info-icon {
                transform: scale(1.1);
            }

            .contact-info-label {
                font-size: 1rem;
                font-weight: 600;
                color: #2f4d65;
                margin-bottom: 0.5rem;
            }

            .contact-info-text {
                color: #4a5568;
                line-height: 1.6;
            }

            /* Social Media */
            .contact-social-section {
                border-top: 1px solid #e2e8f0;
                padding-top: 2rem;
            }

            .contact-social-title {
                font-size: 1.25rem;
                font-weight: 600;
                color: #2f4d65;
                margin-bottom: 1.5rem;
            }

            .contact-social-links {
                display: flex;
                gap: 1rem;
            }

            .contact-social-link {
                width: 50px;
                height: 50px;
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                text-decoration: none;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
            }

            .contact-social-link svg {
                width: 24px;
                height: 24px;
                position: relative;
                z-index: 2;
            }

            .contact-social-link:hover {
                transform: translateY(-3px);
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            }

            .contact-social-link.instagram {
                background: linear-gradient(45deg, #f09433 0%, #e6683c 25%, #dc2743 50%, #cc2366 75%, #bc1888 100%);
            }

            .contact-social-link.facebook {
                background: #1877f2;
            }

            .contact-social-link.twitter {
                background: #1da1f2;
            }

            .contact-social-link.youtube {
                background: #ff0000;
            }

            /* Contact Form Card */
            .contact-form-card {
                background: white;
                border-radius: 24px;
                padding: 3rem;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
                border: 1px solid rgba(47, 77, 101, 0.1);
            }

            .contact-form-header {
                margin-bottom: 2.5rem;
            }

            .contact-form-title {
                font-size: 2rem;
                font-weight: 700;
                color: #2f4d65;
                margin-bottom: 0.75rem;
                font-family: "Playfair", serif;
            }

            .contact-form-subtitle {
                color: #718096;
                font-size: 1.1rem;
                line-height: 1.6;
            }

            /* Form Styles */
            .contact-form {
                display: flex;
                flex-direction: column;
                gap: 1.5rem;
            }

            .form-grid {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1.5rem;
            }

            .form-group {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
            }

            .form-label {
                font-weight: 600;
                color: #2d3748;
                font-size: 0.95rem;
            }

            .form-input,
            .form-select,
            .form-textarea {
                padding: 1rem 1.25rem;
                border: 2px solid #e2e8f0;
                border-radius: 12px;
                font-size: 1rem;
                transition: all 0.3s ease;
                background: white;
            }

            .form-input:focus,
            .form-select:focus,
            .form-textarea:focus {
                outline: none;
                border-color: #2f4d65;
                box-shadow: 0 0 0 3px rgba(47, 77, 101, 0.1);
            }

            .form-textarea {
                resize: vertical;
                min-height: 120px;
                font-family: inherit;
            }

            .submit-btn {
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                color: white;
                border: none;
                padding: 1.25rem 2rem;
                border-radius: 12px;
                font-size: 1.1rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                position: relative;
                overflow: hidden;
                margin-top: 1rem;
            }

            .submit-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 15px 35px rgba(47, 77, 101, 0.3);
            }

            .submit-btn:active {
                transform: translateY(0);
            }

            .submit-btn-loading {
                display: none;
                align-items: center;
                gap: 0.75rem;
            }

            .submit-spinner {
                width: 20px;
                height: 20px;
                animation: spin 1s linear infinite;
            }

            @keyframes spin {
                from {
                    transform: rotate(0deg);
                }

                to {
                    transform: rotate(360deg);
                }
            }

            /* Organization Info Section */
            .org-info-section {
                padding: 5rem 2rem;
            }

            .org-info-container {
                max-width: 1200px;
                margin: 0 auto;
            }

            .org-info-header {
                text-align: center;
                margin-bottom: 4rem;
            }

            .org-info-title {
                font-size: 2.5rem;
                font-weight: 800;
                color: #2f4d65;
                margin-bottom: 1rem;
                font-family: "Playfair", serif;
            }

            .org-info-subtitle {
                font-size: 1.25rem;
                color: #718096;
                max-width: 600px;
                margin: 0 auto;
                line-height: 1.6;
            }

            .org-info-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
                gap: 2rem;
            }

            .org-info-card {
                background: #f0f4f8;
                padding: 2.5rem;
                border-radius: 20px;
                text-align: center;
                transition: all 0.3s ease;
                border: 1px solid #e2e8f0;
            }

            .org-info-card:hover {
                background: #f9f8fd;
                transform: translateY(-8px);
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            }

            .org-info-icon {
                width: 80px;
                height: 80px;
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                border-radius: 20px;
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                margin: 0 auto 1.5rem;
                transition: all 0.3s ease;
            }

            .org-info-icon svg {
                width: 40px;
                height: 40px;
            }

            .org-info-card:hover .org-info-icon {
                transform: scale(1.1);
            }

            .org-info-card-title {
                font-size: 1.5rem;
                font-weight: 700;
                color: #2f4d65;
                margin-bottom: 1rem;
                font-family: "Playfair", serif;
            }

            .org-info-card-text {
                color: #4a5568;
                line-height: 1.7;
            }

            /* Map Section */
            .map-section {
                padding: 5rem 2rem;
                position: relative;
                overflow: hidden;
                /* background: #f8fafc; */
            }

            .map-section::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-image: url('{{ asset('assets/images/default.png') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                z-index: 0;
            }

            .map-section::after {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(to bottom, rgba(0, 0, 0, 0.5) 0%, rgba(0, 0, 0, 0.2) 50%, rgba(0, 0, 0, 0.5) 100%);
                z-index: 1;
            }

            .map-container {
                max-width: 1200px;
                margin: 0 auto;
                position: relative;
                z-index: 2;
            }

            .map-header {
                text-align: center;
                margin-bottom: 3rem;
            }

            .map-title {
                font-size: 2.5rem;
                font-weight: 800;
                color: #2f4d65;
                margin-bottom: 1rem;
                font-family: "Playfair", serif;
            }

            .map-subtitle {
                font-size: 1.25rem;
                color: #718096;
                line-height: 1.6;
            }

            .map-wrapper {
                position: relative;
                border-radius: 24px;
                overflow: visible;
                z-index: 3;
            }

            .interactive-map {
                width: 100%;
                height: 450px;
                background: #e2e8f0;
                position: relative;
                border-radius: 24px;
                overflow: hidden;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.3);
            }

            .map-wrapper iframe {
                width: 100%;
                height: 450px;
                border: 0;
                border-radius: 24px;
            }

            .map-overlay {
                position: absolute;
                top: 2rem;
                left: 2rem;
                background: white;
                padding: 2rem;
                border-radius: 16px;
                box-shadow: 0 15px 35px rgba(0, 0, 0, 0.4);
                max-width: 350px;
                backdrop-filter: blur(10px);
                z-index: 10;
            }

            .map-info-title {
                font-size: 1.25rem;
                font-weight: 700;
                color: #2f4d65;
                margin-bottom: 0.75rem;
            }

            .map-info-address {
                color: #4a5568;
                margin-bottom: 1.5rem;
                line-height: 1.6;
            }

            .map-actions {
                display: flex;
                flex-direction: column;
                gap: 0.75rem;
            }

            .map-btn {
                padding: 0.75rem 1.5rem;
                border-radius: 8px;
                text-decoration: none;
                text-align: center;
                font-weight: 600;
                transition: all 0.3s ease;
                border: none;
                cursor: pointer;
            }

            .map-btn:not(.secondary) {
                background: linear-gradient(135deg, #bbd6d8, #d0eff1);
                color: #2f4d65;
            }

            .map-btn.secondary {
                background: rgb(241, 243, 244);
                color: #2f4d65;
                border: 2px solid #2f4d65;
            }

            .map-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            }

            /* FAQ Section */
            .faq-section {
                padding: 5rem 2rem;
            }

            .faq-container {
                max-width: 800px;
                margin: 0 auto;
            }

            .faq-header {
                text-align: center;
                margin-bottom: 4rem;
            }

            .faq-title {
                font-size: 2.5rem;
                font-weight: 800;
                color: #2f4d65;
                margin-bottom: 1rem;
                font-family: "Playfair", serif;
            }

            .faq-subtitle {
                font-size: 1.25rem;
                color: #718096;
                line-height: 1.6;
            }

            .faq-list {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }

            .faq-item {
                border: 1px solid #e2e8f0;
                border-radius: 16px;
                overflow: hidden;
                transition: all 0.3s ease;
            }

            .faq-item:hover {
                border-color: #cbd5e0;
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            }

            .faq-question {
                width: 100%;
                padding: 1.5rem 2rem;
                background: white;
                border: none;
                text-align: left;
                font-size: 1.1rem;
                font-weight: 600;
                color: #2d3748;
                cursor: pointer;
                display: flex;
                justify-content: space-between;
                align-items: center;
                gap: 1rem;
                transition: all 0.3s ease;
            }

            .faq-question:hover {
                background: #f8fafc;
            }

            .faq-icon {
                width: 20px;
                height: 20px;
                color: #718096;
                transition: transform 0.3s ease;
                flex-shrink: 0;
            }

            .faq-item.active .faq-icon {
                transform: rotate(180deg);
            }

            .faq-answer {
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
            }

            .faq-item.active .faq-answer {
                max-height: 200px;
            }

            .faq-answer p {
                padding: 0 2rem 1.5rem;
                color: #4a5568;
                line-height: 1.7;
                margin: 0;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .contact-page-wrapper {
                    margin: 0;
                    width: 100vw;
                    margin-left: calc(-50vw + 50%);
                    margin-right: calc(-50vw + 50%);
                }

                .contact-hero {
                    padding: 3rem 1.5rem;
                    margin: 0;
                }

                .contact-hero-content {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                    text-align: center;
                }

                .contact-hero-title {
                    font-size: 2.5rem;
                }

                .contact-main-grid {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                    padding: 0 1rem;
                    margin-top: -3rem;
                    margin-left: 0;
                    margin-right: 0;
                }

                .contact-company-info {
                    padding: 2rem 1.5rem;
                }

                .company-header {
                    flex-direction: column;
                    text-align: center;
                    align-items: center;
                }

                .company-name {
                    font-size: 1.75rem;
                }

                .company-details-grid {
                    grid-template-columns: 1fr;
                }

                .contact-info-card,
                .contact-form-card {
                    padding: 2rem;
                }

                .form-grid {
                    grid-template-columns: 1fr;
                }

                .org-info-grid {
                    grid-template-columns: 1fr;
                }

                .map-section {
                    padding: 3rem 1rem;
                    margin: 0;
                }

                .map-wrapper {
                    border-radius: 16px;
                }

                .map-wrapper iframe {
                    height: 300px;
                    border-radius: 16px;
                }

                .map-overlay {
                    position: relative;
                    top: auto;
                    left: auto;
                    margin: 1rem auto 0;
                    max-width: 100%;
                    padding: 1.5rem;
                }

                .org-info-section,
                .faq-section {
                    padding: 3rem 1rem;
                    margin: 0;
                }

                .org-info-container,
                .map-container,
                .faq-container {
                    padding: 0;
                }
            }

            @media (max-width: 480px) {
                .contact-hero {
                    padding: 2.5rem 1rem;
                }

                .contact-hero-title {
                    font-size: 2rem;
                }

                .contact-main-grid {
                    padding: 0 0.75rem;
                }

                .contact-company-info {
                    padding: 1.5rem 1rem;
                }

                .company-logo-icon {
                    width: 64px;
                    height: 64px;
                }

                .company-logo-icon svg {
                    width: 32px;
                    height: 32px;
                }

                .company-name {
                    font-size: 1.5rem;
                }

                .company-bio {
                    font-size: 1rem;
                }

                .company-detail-item {
                    padding: 1.25rem;
                }

                .detail-icon-wrapper {
                    width: 40px;
                    height: 40px;
                }

                .detail-icon-wrapper svg {
                    width: 20px;
                    height: 20px;
                }

                .detail-value {
                    font-size: 0.95rem;
                }

                .contact-info-card,
                .contact-form-card {
                    padding: 1.5rem;
                }

                .contact-social-links {
                    justify-content: center;
                }

                .faq-question {
                    padding: 1rem 1.5rem;
                    font-size: 1rem;
                }

                .faq-answer p {
                    padding: 0 1.5rem 1rem;
                }

                .org-info-section,
                .faq-section {
                    padding: 2.5rem 0.75rem;
                }

                .map-section {
                    padding: 2.5rem 0.5rem;
                }

                .map-wrapper {
                    border-radius: 12px;
                }

                .map-wrapper iframe {
                    height: 250px;
                    border-radius: 12px;
                }

                .map-overlay {
                    padding: 1.25rem;
                    max-width: 100%;
                    margin: 0.75rem auto 0;
                }

                .map-info-title {
                    font-size: 1.1rem;
                }

                .map-info-address {
                    font-size: 0.9rem;
                }

                .map-btn {
                    padding: 0.65rem 1.25rem;
                    font-size: 0.9rem;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Initialize map
            function initMap() {
                // UMMI coordinates
                const ummiLocation = {
                    lat: -6.9175,
                    lng: 106.9344
                };

                // Check if Google Maps is available
                if (typeof google !== 'undefined' && google.maps) {
                    const map = new google.maps.Map(document.getElementById("map"), {
                        zoom: 15,
                        center: ummiLocation,
                        styles: [{
                            featureType: "poi",
                            elementType: "labels",
                            stylers: [{
                                visibility: "off"
                            }]
                        }]
                    });

                    const marker = new google.maps.Marker({
                        position: ummiLocation,
                        map: map,
                        title: "Universitas Muhammadiyah Sukabumi",
                        animation: google.maps.Animation.DROP
                    });

                    const infoWindow = new google.maps.InfoWindow({
                        content: `
                            <div style="padding: 10px;">
                                <h3 style="margin: 0 0 10px 0; color: #2f4d65;">Universitas Muhammadiyah Sukabumi</h3>
                                <p style="margin: 0; color: #666;">Jl. R. Syamsudin S.H. No.50<br>Cikole, Sukabumi, Jawa Barat 43113</p>
                            </div>
                        `
                    });

                    marker.addListener("click", () => {
                        infoWindow.open(map, marker);
                    });
                } else {
                    // Fallback for when Google Maps is not available
                    const mapElement = document.getElementById("map");
                    mapElement.innerHTML = `
                        <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; background: linear-gradient(135deg, #2f4d65, #1a2f3d); color: white; text-align: center; padding: 2rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="80" height="80" fill="currentColor" viewBox="0 0 24 24" style="margin-bottom: 1rem; opacity: 0.8;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <h3 style="margin: 0 0 1rem 0; font-size: 1.5rem;">Universitas Muhammadiyah Sukabumi</h3>
                            <p style="margin: 0; opacity: 0.9;">Jl. R. Syamsudin S.H. No.50, Cikole, Sukabumi, Jawa Barat 43113</p>
                            <a href="https://maps.google.com/?q=-6.9175,106.9344" target="_blank" style="display: inline-block; margin-top: 1.5rem; padding: 0.75rem 1.5rem; background: rgba(255,255,255,0.2); color: white; text-decoration: none; border-radius: 8px; backdrop-filter: blur(10px); transition: all 0.3s ease;">
                                {{ __('Open in Google Maps') }}
                            </a>
                        </div>
                    `;
                }
            }

            // Get directions function
            function getDirections() {
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function(position) {
                        const origin = position.coords.latitude + ',' + position.coords.longitude;
                        const destination = '-6.9175,106.9344';
                        const url = `https://maps.google.com/maps?saddr=${origin}&daddr=${destination}`;
                        window.open(url, '_blank');
                    }, function() {
                        // Fallback if geolocation is not available
                        const url = 'https://maps.google.com/maps?daddr=-6.9175,106.9344';
                        window.open(url, '_blank');
                    });
                } else {
                    // Fallback for browsers that don't support geolocation
                    const url = 'https://maps.google.com/maps?daddr=-6.9175,106.9344';
                    window.open(url, '_blank');
                }
            }

            // FAQ toggle function
            function toggleFaq(button) {
                const faqItem = button.closest('.faq-item');
                const isActive = faqItem.classList.contains('active');

                // Close all FAQ items
                document.querySelectorAll('.faq-item').forEach(item => {
                    item.classList.remove('active');
                });

                // Open clicked FAQ item if it wasn't active
                if (!isActive) {
                    faqItem.classList.add('active');
                }
            }

            // Contact form submission
            document.getElementById('contactForm').addEventListener('submit', function(e) {
                e.preventDefault();

                const submitBtn = this.querySelector('.submit-btn');
                const submitBtnText = submitBtn.querySelector('.submit-btn-text');
                const submitBtnLoading = submitBtn.querySelector('.submit-btn-loading');

                // Show loading state
                submitBtnText.style.display = 'none';
                submitBtnLoading.style.display = 'flex';
                submitBtn.disabled = true;

                // Simulate form submission (replace with actual form handling)
                setTimeout(function() {
                    // Reset form
                    document.getElementById('contactForm').reset();

                    // Show success message
                    alert('{{ __("Thank you for your message! We\'ll get back to you soon.") }}');

                    // Reset button state
                    submitBtnText.style.display = 'block';
                    submitBtnLoading.style.display = 'none';
                    submitBtn.disabled = false;
                }, 2000);
            });

            // Initialize map when page loads
            document.addEventListener('DOMContentLoaded', function() {
                initMap();
            });

            // Add smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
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
        </script>

        <!-- Google Maps API (Optional - add your API key) -->
        <!--<script async defer src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap"></script>-->
    @endpush
</x-filament-panels::page>

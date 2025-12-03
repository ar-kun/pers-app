<x-filament-panels::page>
    <section id="heading" class="lg:h-160 lg:-mt-16 flex justify-between items-center text-[#2F4D65] gap-10 border-b-2 border-[#2F4D65] py-10">
        <div class="w-full md:w-1/2 flex flex-col gap-5">
            <h1 class="text-5xl font-bold">Jelajahi Berita Terkini dengan Mudah!</h1>
            <p class="text-lg">Dapatkan berita terbaru dan terupdate di ujung jari Anda! dan temukan berbagai artikel inspiratif, tips bermanfaat, dan cerita menarik yang akan menemani hari-hari Anda.  Unduh aplikasi kami sekarang untuk menikmati pengalaman membaca yang lebih cepat dan lebih nyaman.</p>
            <div class="" x-data="{ open: false }" @keydown.escape.window="open = false">
                <a href="#" @click.prevent="open = true" class="text-lg py-3 px-8 bg-[#D5EEF0] rounded-full border border-[#2F4D65] custom-button-shadow">Unduh Sekarang</a>

                <!-- Modal -->
                <div
                    x-show="open"
                    x-transition.opacity
                    class="fixed inset-0 z-50 flex items-center justify-center"
                    aria-labelledby="modal-title"
                    role="dialog"
                    aria-modal="true"
                >
                    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="open = false"></div>

                    <div
                        x-show="open"
                        x-transition.scale.origin-center
                        class="relative z-10 w-full max-w-md rounded-2xl bg-white shadow-2xl ring-1 ring-slate-200"
                    >
                        <div class="flex items-center gap-4 rounded-t-2xl bg-linear-to-r from-[#D5EEF0] to-white px-6 py-5 border-b border-slate-100">
                            <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D5EEF0] border border-[#2F4D65]/20">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" class="h-6 w-6 text-[#2F4D65]">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 106.803 6.803a7.5 7.5 0 008.999 8.999z" />
                                </svg>
                            </div>
                            <h3 id="modal-title" class="text-xl font-semibold text-[#2F4D65]">Aplikasi Belum Tersedia</h3>
                        </div>

                        <div class="px-6 py-5 text-slate-600">
                            <p class="leading-relaxed">
                                Fitur unduhan saat ini belum tersedia dan masih dalam tahap pengembangan. Kami sedang bekerja untuk menghadirkannya secepatnya. Terima kasih atas kesabaran Anda!
                            </p>
                        </div>

                        <div class="flex items-center justify-end gap-3 px-6 pb-6">
                            <button
                                type="button"
                                @click="open = false"
                                class="inline-flex items-center justify-center rounded-full border border-[#2F4D65] px-5 py-2.5 text-[#2F4D65] hover:bg-[#D5EEF0]/60 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#2F4D65]"
                            >
                                Mengerti
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="w-1/2 hidden md:block">
            <img src="assets/images/Group 58.png" alt="">
        </div>
    </section>

    <!-- News Carousel Section -->
    <section id="news" class="w-full">
        <div class="flex flex-col md:flex-row items-center justify-between mb-4">
            <div class="">
                <h2 class="text-xl md:text-2xl font-bold text-[#2F4D65]"><span class="border-b-2 border-[#b1f0f5]">Berita</span> Terbaru</h2>
                <p class="text-sm text-gray-600">Dapatkan informasi terkini seputar berita dan artikel menarik.</p>
            </div>
            <a href="#" class="text-md py-2 px-5 bg-[#D5EEF0] rounded-full border border-[#2F4D65] custom-button-shadow text-[#2F4D65]">Lihat Semua Berita</a>
        </div>
        <div x-data="{
            currentSlide: 1,
            slides: [
                {
                    image: 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?w=400&h=300&fit=crop',
                    date: 'Des, 25 2023',
                    title: 'Figma ipsum component variant main layer.',
                    description: 'Prototype variant overflow thumbnail edit follower comment style library. Effect union.'
                },
                {
                    image: 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=300&fit=crop',
                    date: 'Des, 25 2023',
                    title: 'Figma ipsum component variant main layer.',
                    description: 'Prototype variant overflow thumbnail edit follower comment style library. Effect union.'
                },
                {
                    image: 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=400&h=300&fit=crop',
                    date: 'Des, 25 2023',
                    title: 'Figma ipsum component variant main layer.',
                    description: 'Prototype variant overflow thumbnail edit follower comment style library. Effect union.'
                },
            ],
            get totalSlides() {
                return this.slides.length;
            },
            nextSlide() {
                if (this.currentSlide < this.totalSlides - 1) {
                    this.currentSlide++;
                }
            },
            prevSlide() {
                if (this.currentSlide > 0) {
                    this.currentSlide--;
                }
            },
            goToSlide(index) {
                this.currentSlide = index;
            },
            isCenter(index) {
                return index === this.currentSlide;
            },
            isSide(index) {
                return index === this.currentSlide - 1 || index === this.currentSlide + 1;
            }
        }" class="relative">
            
            <!-- Carousel Container -->
            <div class="relative">
                <!-- Mobile: Single Card -->
                <div class="md:hidden flex items-center justify-center transition-all duration-500">
                    <template x-for="(slide, index) in slides" :key="index">
                        <div 
                            x-show="index === currentSlide"
                            class="w-full max-w-sm transition-all duration-500 ease-out">
                            <div class="bg-white rounded-2xl overflow-hidden shadow-xl cursor-pointer group">
                                <!-- Image Container with overlay icons -->
                                <div class="relative h-48 overflow-hidden">
                                    <img 
                                        :src="slide.image" 
                                        :alt="slide.title"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    
                                    <!-- Date Badge -->
                                    <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm px-3 py-1.5 rounded-lg shadow-md">
                                        <span class="text-xs font-medium text-gray-700" x-text="slide.date"></span>
                                    </div>
                                    
                                    <!-- Top Right Icons -->
                                    <div class="absolute top-3 right-3 flex gap-2">
                                        <button class="w-8 h-8 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:bg-white transition-colors">
                                            <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                            </svg>
                                        </button>
                                        <button class="w-8 h-8 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:bg-white transition-colors">
                                            <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Content -->
                                <div class="p-5">
                                    <h3 
                                        class="text-base font-semibold text-gray-800 mb-2 line-clamp-2 group-hover:text-[#2F4D65] transition-colors"
                                        x-text="slide.title">
                                    </h3>
                                    <p 
                                        class="text-sm text-gray-600 line-clamp-2 leading-relaxed"
                                        x-text="slide.description">
                                    </p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>

                <!-- Tablet & Desktop: 3 Cards with Center Focus -->
                <div class="hidden md:flex items-center justify-center gap-4 transition-all duration-500">
                    
                    <template x-for="(slide, index) in slides" :key="index">
                        <div 
                            x-show="index >= currentSlide - 1 && index <= currentSlide + 1"
                            class="transition-all duration-500 ease-out"
                            :class="{
                                'w-[450px] md:w-[500px] lg:w-[550px] 2xl:w-[700px] opacity-100 scale-105 z-20': isCenter(index),
                                'w-[320px] md:w-[350px] lg:w-[380px] 2xl:w-[500px] opacity-50 scale-90 z-10': isSide(index),
                                'hidden': !isSide(index) && !isCenter(index)
                            }">
                            <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-xl transition-all duration-300 cursor-pointer group"
                                :class="{'shadow-2xl': isCenter(index)}">
                                <!-- Image Container with overlay icons -->
                                <div class="relative h-48 md:h-56 lg:h-64 overflow-hidden 2xl:h-80">
                                    <img 
                                        :src="slide.image" 
                                        :alt="slide.title"
                                        class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                    
                                    <!-- Date Badge -->
                                    <div class="absolute top-3 left-3 bg-white/95 backdrop-blur-sm px-3 py-1.5 rounded-lg shadow-md">
                                        <span class="text-xs font-medium text-gray-700" x-text="slide.date"></span>
                                    </div>
                                    
                                    <!-- Top Right Icons -->
                                    <div class="absolute top-3 right-3 flex gap-2">
                                        <button class="w-8 h-8 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:bg-white transition-colors">
                                            <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                            </svg>
                                        </button>
                                        <button class="w-8 h-8 bg-white/95 backdrop-blur-sm rounded-full flex items-center justify-center shadow-md hover:bg-white transition-colors">
                                            <svg class="w-4 h-4 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                
                                <!-- Content -->
                                <div class="p-5 lg:p-6">
                                    <h3 
                                        class="text-base lg:text-lg font-semibold text-gray-800 mb-2 lg:mb-3 line-clamp-2 group-hover:text-[#2F4D65] transition-colors"
                                        x-text="slide.title">
                                    </h3>
                                    <p 
                                        class="text-sm lg:text-base text-gray-600 line-clamp-3 leading-relaxed"
                                        x-text="slide.description">
                                    </p>
                                </div>
                            </div>
                        </div>
                    </template>
                    
                </div>
            </div>

            <!-- Navigation Dots -->
            <div class="flex justify-center gap-2 mt-8">
                <template x-for="(slide, index) in slides" :key="index">
                    <button 
                        @click="goToSlide(index)"
                        class="transition-all duration-300 rounded-full"
                        :class="currentSlide === index ? 'w-8 h-2 bg-gray-800' : 'w-2 h-2 bg-gray-300 hover:bg-gray-400'">
                    </button>
                </template>
            </div>
        </div>
    </section>

    <!-- Write Work -->
    <section id="write-work" class="mb-10 w-full bg-[#D5EEF0]/50 rounded-3xl p-10 flex flex-col md:flex-row items-center justify-between gap-10">
        <div class="w-1/2 hidden md:block">
            <img src="assets/images/write-work.png" alt="">
        </div>
        <div class="w-full md:w-1/2 flex flex-col gap-5">
            <h2 class="text-3xl font-bold text-[#2F4D65]">Bagikan Karya, Sebarkan Inspirasi</h2>
            <p class="text-lg text-gray-700">Apakah kamu seorang penulis yang ingin karyamu dibaca oleh lebih banyak orang? Di sini, kamu bisa membagikan puisi, cerpen, atau karya tulis lainnya dengan mudah. Kami menyediakan platform untuk mengekspresikan kreativitasmu. Jangan ragu untuk mengunggah karyamu dan tunjukkan bakatmu sekarang!</p>
            <div class="">
                <a href="#" class="text-md py-2 px-5 bg-[#D5EEF0] rounded-full border border-[#2F4D65] custom-button-shadow text-[#2F4D65]">Kirim Sekarang</a>
                {{-- <a href="#" class="text-lg py-3 px-8 bg-[#2F4D65] rounded-full border border-[#2F4D65] text-white custom-button-shadow">Kirim Sekarang</a> --}}
            </div>
        </div>
    </section>

    <!-- Faq -->
    <section id="faq" class="mb-10 w-full">
        <div class="flex flex-col md:flex-row items-center justify-between mb-4">
            <div class="">
                <h2 class="text-xl md:text-2xl font-bold text-[#2F4D65]"><span class="border-b-2 border-[#b1f0f5]">Hubungi</span> kami untuk pertanyaan lainnya!</h2>
            </div>
        </div>
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- FAQ Accordion -->
            <div class="w-full lg:w-1/2 flex flex-col gap-4" x-data="{ openFaq: 1 }">
                <div class="mb-4">
                    {{-- <h2 class="text-3xl font-bold text-[#2F4D65] mb-2">Faq</h2> --}}
                    <p class="text-gray-600">FAQ : Pertanyaan yang sering diajukan</p>
                </div>

                <!-- FAQ Item 1 -->
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md"
                     :class="{ 'ring-2 ring-[#2F4D65]/20': openFaq === 1 }">
                    <button @click="openFaq = openFaq === 1 ? null : 1" 
                            class="w-full px-6 py-4 flex items-center justify-between text-left transition-colors"
                            :class="openFaq === 1 ? 'bg-[#D5EEF0]/30' : 'hover:bg-gray-50'">
                        <span class="text-[#2F4D65] font-semibold pr-4">Figma ipsum component variant main layer ?</span>
                        <svg class="w-5 h-5 text-[#2F4D65] transition-transform duration-300 flex-shrink-0" 
                             :class="{ 'rotate-180': openFaq === 1 }"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openFaq === 1" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 max-h-0"
                         x-transition:enter-end="opacity-100 max-h-96"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 max-h-96"
                         x-transition:leave-end="opacity-0 max-h-0"
                         class="overflow-hidden">
                        <div class="px-6 pb-4 text-gray-600 leading-relaxed">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.
                        </div>
                    </div>
                </div>

                <!-- FAQ Item 2 -->
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md"
                     :class="{ 'ring-2 ring-[#2F4D65]/20': openFaq === 2 }">
                    <button @click="openFaq = openFaq === 2 ? null : 2" 
                            class="w-full px-6 py-4 flex items-center justify-between text-left transition-colors"
                            :class="openFaq === 2 ? 'bg-[#D5EEF0]/30' : 'hover:bg-gray-50'">
                        <span class="text-[#2F4D65] font-semibold pr-4">Slice vertical frame component scrolling ?</span>
                        <svg class="w-5 h-5 text-[#2F4D65] transition-transform duration-300 flex-shrink-0" 
                             :class="{ 'rotate-180': openFaq === 2 }"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openFaq === 2" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 max-h-0"
                         x-transition:enter-end="opacity-100 max-h-96"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 max-h-96"
                         x-transition:leave-end="opacity-0 max-h-0"
                         class="overflow-hidden">
                        <div class="px-6 pb-4 text-gray-600 leading-relaxed">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.
                        </div>
                    </div>
                </div>

                <!-- FAQ Item 3 -->
                <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden transition-all duration-300 hover:shadow-md"
                     :class="{ 'ring-2 ring-[#2F4D65]/20': openFaq === 3 }">
                    <button @click="openFaq = openFaq === 3 ? null : 3" 
                            class="w-full px-6 py-4 flex items-center justify-between text-left transition-colors"
                            :class="openFaq === 3 ? 'bg-[#D5EEF0]/30' : 'hover:bg-gray-50'">
                        <span class="text-[#2F4D65] font-semibold pr-4">Pen bold content mask device ipsum inspect ?</span>
                        <svg class="w-5 h-5 text-[#2F4D65] transition-transform duration-300 flex-shrink-0" 
                             :class="{ 'rotate-180': openFaq === 3 }"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openFaq === 3" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 max-h-0"
                         x-transition:enter-end="opacity-100 max-h-96"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 max-h-96"
                         x-transition:leave-end="opacity-0 max-h-0"
                         class="overflow-hidden">
                        <div class="px-6 pb-4 text-gray-600 leading-relaxed">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.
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
                             :class="{ 'rotate-180': openFaq === 4 }"
                             fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="openFaq === 4" 
                         x-transition:enter="transition ease-out duration-300"
                         x-transition:enter-start="opacity-0 max-h-0"
                         x-transition:enter-end="opacity-100 max-h-96"
                         x-transition:leave="transition ease-in duration-200"
                         x-transition:leave-start="opacity-100 max-h-96"
                         x-transition:leave-end="opacity-0 max-h-0"
                         class="overflow-hidden">
                        <div class="px-6 pb-4 text-gray-600 leading-relaxed">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="w-full lg:w-1/2">
                <div class="bg-[#D5EEF0]/40 rounded-3xl p-8 shadow-lg backdrop-blur-sm">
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
                            <label for="email" class="block text-sm font-medium text-[#2F4D65] mb-2">Email</label>
                            <input 
                                type="email" 
                                id="email"
                                x-model="email"
                                required
                                placeholder="Masukkan email Anda"
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/80 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-[#2F4D65] focus:border-transparent transition-all duration-300 placeholder-gray-400">
                        </div>

                        <!-- Message Textarea -->
                        <div>
                            <label for="message" class="block text-sm font-medium text-[#2F4D65] mb-2">Message</label>
                            <textarea 
                                id="message"
                                x-model="message"
                                required
                                rows="5"
                                placeholder="Tulis pesan Anda di sini..."
                                class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white/80 backdrop-blur-sm focus:outline-none focus:ring-2 focus:ring-[#2F4D65] focus:border-transparent transition-all duration-300 placeholder-gray-400 resize-none"></textarea>
                        </div>

                        <!-- Submit Button -->
                        <button 
                            type="submit"
                            class="text-md py-2 px-5 bg-[#D5EEF0] rounded-xl border border-[#2F4D65] custom-button-shadow text-[#2F4D65] w-full"
                            :class="{ 'opacity-75 cursor-not-allowed': submitted }"
                            :disabled="submitted">
                            <span x-show="!submitted">Kirim</span>
                            <span x-show="submitted" class="flex items-center gap-2">
                                <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                Mengirim...
                            </span>
                        </button>

                        <!-- Success Message -->
                        <div 
                            x-show="submitted"
                            x-transition.opacity.duration.500ms
                            class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl text-center">
                            <p class="font-medium">Pesan berhasil dikirim! Terima kasih.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-filament-panels::page>

<x-filament-panels::page>
    <section id="heading"
        class="lg:h-160 lg:-mt-16 flex justify-between items-center text-[#2F4D65] gap-10 border-b-2 border-[#2F4D65] py-10">
        <div class="w-full md:w-1/2 flex flex-col gap-5">
            <h1 class="text-5xl font-bold">Jelajahi Berita Terkini dengan Mudah!</h1>
            <p class="text-lg">Dapatkan berita terbaru dan terupdate di ujung jari Anda! dan temukan berbagai artikel
                inspiratif, tips bermanfaat, dan cerita menarik yang akan menemani hari-hari Anda. Unduh aplikasi kami
                sekarang untuk menikmati pengalaman membaca yang lebih cepat dan lebih nyaman.</p>
            <div class="" x-data="{ open: false }" @keydown.escape.window="open = false">
                <a href="#" @click.prevent="open = true"
                    class="text-lg py-3 px-8 rounded-full border border-[#2F4D65] text-white custom-button-shadow"
                    style="background: linear-gradient(135deg, #2f4d65, #1a2f3d);">Unduh
                    Sekarang</a>

                <!-- Modal -->
                <div x-show="open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center"
                    aria-labelledby="modal-title" role="dialog" aria-modal="true">
                    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="open = false"></div>

                    <div x-show="open" x-transition.scale.origin-center
                        class="relative z-10 w-full max-w-md rounded-2xl bg-white shadow-2xl ring-1 ring-slate-200">
                        <div
                            class="flex items-center gap-4 rounded-t-2xl bg-linear-to-r from-[#D5EEF0] to-white px-6 py-5 border-b border-slate-100">
                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#D5EEF0] border border-[#2F4D65]/20">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" class="h-6 w-6 text-[#2F4D65]">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 106.803 6.803a7.5 7.5 0 008.999 8.999z" />
                                </svg>
                            </div>
                            <h3 id="modal-title" class="text-xl font-semibold text-[#2F4D65]">Aplikasi Belum Tersedia
                            </h3>
                        </div>

                        <div class="px-6 py-5 text-slate-600">
                            <p class="leading-relaxed">
                                Fitur unduhan saat ini belum tersedia dan masih dalam tahap pengembangan. Kami sedang
                                bekerja untuk menghadirkannya secepatnya. Terima kasih atas kesabaran Anda!
                            </p>
                        </div>

                        <div class="flex items-center justify-end gap-3 px-6 pb-6">
                            <button type="button" @click="open = false"
                                class="inline-flex items-center justify-center rounded-full border border-[#2F4D65] px-5 py-2.5 text-[#2F4D65] hover:bg-[#D5EEF0]/60 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#2F4D65]">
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

    <x-news-carousel :news="$this->getLatestNews()" />

    <section id="write-work"
        class="mb-10 w-full rounded-3xl p-10 flex flex-col md:flex-row items-center justify-between gap-10"
        style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
        <div class="w-1/2 hidden md:block">
            <img src="assets/images/write-work.png" alt="">
        </div>
        <div class="w-full md:w-1/2 flex flex-col gap-5">
            <h2 class="text-3xl font-bold text-[#2F4D65]">Bagikan Karya, Sebarkan Inspirasi</h2>
            <p class="text-lg text-gray-700">Apakah kamu seorang penulis yang ingin karyamu dibaca oleh lebih banyak
                orang? Di sini, kamu bisa membagikan puisi, cerpen, atau karya tulis lainnya dengan mudah. Kami
                menyediakan platform untuk mengekspresikan kreativitasmu. Jangan ragu untuk mengunggah karyamu dan
                tunjukkan bakatmu sekarang!</p>
            <div class="">
                <a target="_blank" href="{{ route('filament.manage.resources.writtens.index') }}"
                    class="text-md py-2 px-5 rounded-full border border-[#2F4D65] custom-button-shadow text-white"
                    style="background: linear-gradient(135deg, #2f4d65, #1a2f3d);">Kirim
                    Sekarang</a>
                {{-- <a href="#" class="text-lg py-3 px-8 bg-[#2F4D65] rounded-full border border-[#2F4D65] text-white custom-button-shadow">Kirim Sekarang</a> --}}
            </div>
        </div>
    </section>

    <!-- Faq -->
    <section id="faq" class="mb-10 w-full">
        <div class="flex flex-col md:flex-row items-center justify-between mb-4">
            <div class="">
                <h2 class="text-xl md:text-2xl font-bold text-[#2F4D65]"><span
                        class="border-b-2 border-[#2f4d65]">Hubungi</span> kami untuk pertanyaan lainnya!</h2>
            </div>
        </div>
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- FAQ Accordion -->
            <x-public-faq />

                <!-- Contact Form -->
            <div class="w-full lg:w-1/2">
                <div class="rounded-3xl p-8 shadow-lg backdrop-blur-sm"
                    style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);">
                    <x-contact-form source="home" />
                </div>
            </div>
        </div>
    </section>

    <!-- Instagram Integration Section -->
    <section id="instagram" class="mb-10 w-full" x-data="{
        posts: [],
        loading: false,
        error: null,
        currentLimit: 10,
        maxLimit: 50,
        profileUrl: '',
        username: '',
    
        async fetchPosts(limit = null) {
            if (limit === null) limit = this.currentLimit;
    
            this.loading = true;
            this.error = null;
    
            try {
                const response = await fetch(`/api/instagram/posts?limit=${limit}`);
                const data = await response.json();
    
                if (data.success) {
                    this.posts = data.data;
                    this.profileUrl = data.profile_url;
                    this.username = data.username;
                    this.currentLimit = limit;
                } else {
                    this.error = 'Gagal memuat postingan Instagram';
                }
            } catch (e) {
                this.error = 'Terjadi kesalahan saat memuat postingan';
                console.error(e);
            } finally {
                this.loading = false;
            }
        },
    
        loadMore() {
            if (this.currentLimit >= this.maxLimit) {
                window.open(this.profileUrl, '_blank');
                return;
            }
    
            const newLimit = Math.min(this.currentLimit + 10, this.maxLimit);
            this.fetchPosts(newLimit);
        },
    
        init() {
            this.fetchPosts(10);
        },
    
        openInstagram(url) {
            window.open(url, '_blank');
        }
    }">
        <!-- Section Header -->
        <div class="flex flex-col md:flex-row items-center justify-between mb-6">
            <div>
                <h2 class="text-xl md:text-2xl font-bold text-[#2F4D65]">
                    <span class="border-b-2 border-[#2f4d65]">Instagram</span> Kami
                </h2>
                <p class="text-sm text-gray-600">Ikuti journey kami di Instagram dan lihat konten terbaru!</p>
            </div>

            <!-- Follow Button -->
            <a :href="profileUrl" target="_blank"
                class="mt-4 md:mt-0 group relative inline-flex items-center gap-2 px-6 py-3 bg-linear-to-r from-purple-500 via-pink-500 to-orange-500 text-white rounded-full font-semibold shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 overflow-hidden">
                <!-- Animated background -->
                <span
                    class="absolute inset-0 bg-linear-to-r from-orange-500 via-pink-500 to-purple-500 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></span>

                <!-- Instagram Icon -->
                <svg class="w-5 h-5 relative z-10" fill="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                </svg>

                <span class="relative z-10">Follow @<span x-text="username"></span></span>

                <!-- Shine effect -->
                <span
                    class="absolute inset-0 -translate-x-full group-hover:translate-x-full transition-transform duration-1000 bg-gradient-to-r from-transparent via-white/20 to-transparent"></span>
            </a>
        </div>

        <!-- Loading State -->
        <div x-show="loading && posts.length === 0" class="flex justify-center items-center py-20">
            <div class="flex flex-col items-center gap-4">
                <div class="relative w-20 h-20">
                    <div class="absolute inset-0 border-4 border-[#D5EEF0] rounded-full"></div>
                    <div
                        class="absolute inset-0 border-4 border-[#2F4D65] rounded-full border-t-transparent animate-spin">
                    </div>
                </div>
                <p class="text-[#2F4D65] font-medium">Memuat postingan Instagram...</p>
            </div>
        </div>

        <!-- Error State -->
        <div x-show="error" x-transition
            class="bg-red-50 border border-red-200 text-red-700 px-6 py-4 rounded-2xl mb-6">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span x-text="error"></span>
            </div>
        </div>

        <!-- Instagram Posts Grid -->
        <div x-show="posts.length > 0 && !loading" x-transition.opacity.duration.500ms
            class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 mb-8">
            <template x-for="(post, index) in posts" :key="post.id">
                <div class="group relative aspect-square rounded-2xl overflow-hidden cursor-pointer bg-gray-100 shadow-md hover:shadow-2xl transition-all duration-300 transform hover:scale-105"
                    @click="openInstagram(post.permalink)" x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 scale-90" x-transition:enter-end="opacity-100 scale-100"
                    :style="`transition-delay: ${index * 50}ms`">

                    <!-- Image -->
                    <img :src="post.media_url" :alt="post.caption || 'Instagram post'"
                        class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                        loading="lazy">

                    <!-- Overlay -->
                    <div
                        class="absolute inset-0 bg-linear-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                        <div class="absolute inset-0 flex flex-col justify-end p-4">
                            <!-- Caption -->
                            <p class="text-white text-xs md:text-sm line-clamp-3 mb-3"
                                x-text="post.caption || 'Lihat postingan ini di Instagram'">
                            </p>

                            <!-- Instagram Icon -->
                            <div class="flex items-center gap-2 text-white">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                    <path
                                        d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                </svg>
                                <span class="text-xs">Lihat di Instagram</span>
                            </div>
                        </div>
                    </div>

                    <!-- Media Type Badge -->
                    <div x-show="post.media_type !== 'IMAGE'"
                        class="absolute top-3 right-3 bg-white/90 backdrop-blur-sm rounded-full p-2 shadow-lg">
                        <svg class="w-4 h-4 text-[#2F4D65]" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </template>
        </div>

        <!-- Load More / Visit Instagram Button -->
        <div x-show="posts.length > 0" x-transition class="flex justify-center">
            <button @click="loadMore()" :disabled="loading"
                class="group relative inline-flex items-center gap-3 transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none  text-md py-2 px-5 rounded-xl border border-[#2F4D65] custom-button-shadow text-white"
                style="background: linear-gradient(135deg, #2f4d65, #1a2f3d);">

                <!-- Loading Spinner -->
                <svg x-show="loading" class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                        stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                    </path>
                </svg>

                <!-- Button Text -->
                <span x-show="!loading">
                    <template x-if="currentLimit >= maxLimit">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                            Kunjungi Instagram Kami
                        </span>
                    </template>
                    <template x-if="currentLimit < maxLimit">
                        <span>Lihat Lebih Banyak</span>
                    </template>
                </span>

                <span x-show="loading">Memuat...</span>
            </button>
        </div>

        <!-- Empty State -->
        <div x-show="posts.length === 0 && !loading && !error" class="text-center py-20">
            <div class="flex flex-col items-center gap-4">
                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-gray-700 mb-2">Belum Ada Postingan</h3>
                    <p class="text-gray-500">Follow kami di Instagram untuk melihat konten terbaru!</p>
                </div>
            </div>
        </div>
    </section>

</x-filament-panels::page>

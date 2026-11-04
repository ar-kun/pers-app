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

    <x-instagram-feed />

</x-filament-panels::page>

@props([
    'title' => 'Platform Jurnalistik Mahasiswa',
    'description' => 'Bergabung dengan komunitas jurnalis mahasiswa yang menyampaikan berita dari berbagai sudut kampus.',
    'icon' => 'newspaper',
    'iconLabel' => 'PERS MAHASISWA',
    'features' => [
        'Liputan berita kampus real-time',
        'Jaringan jurnalis terpercaya',
        'Publikasi konten berkualitas'
    ],
    'stats' => [
        ['value' => '1000+', 'label' => 'Pembaca'],
        ['value' => '50+', 'label' => 'Artikel'],
        ['value' => '24/7', 'label' => 'Aktif']
    ]
])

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
                            <i class="fas fa-{{ $icon }} text-white text-4xl mb-2"></i>
                            <div class="text-white font-bold text-xs">{{ $iconLabel }}</div>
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
            <h2 class="text-3xl font-bold mb-3">{{ $title }}</h2>
            <p class="text-lg text-white text-opacity-95 leading-relaxed">
                {{ $description }}
            </p>
        </div>

        <!-- Features -->
        <div class="space-y-2 mb-6">
            @foreach($features as $feature)
                <div class="flex items-center justify-center space-x-3">
                    <div class="w-7 h-7 bg-white/25 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-white text-xs"></i>
                    </div>
                    <span class="text-white/95 text-sm">{{ $feature }}</span>
                </div>
            @endforeach
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-3 gap-4">
            @foreach($stats as $stat)
                <div class="bg-white/15 backdrop-blur-sm rounded-xl p-4">
                    <div class="text-2xl font-bold">{{ $stat['value'] }}</div>
                    <div class="text-xs text-white text-opacity-80">{{ $stat['label'] }}</div>
                </div>
            @endforeach
        </div>
    </div>
</div>

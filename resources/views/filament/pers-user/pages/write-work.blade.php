<x-filament-panels::page class="write-work-page-full-width">
    <div class="write-work-page-wrapper">
        <!-- Hero Section -->
        <section class="write-work-hero">
            <div class="write-work-hero-content">
                <div class="write-work-hero-text">
                    <h1 class="write-work-hero-title">{{ __('Write for Us') }}</h1>
                    <p class="write-work-hero-subtitle">
                        {{ __('Contribute your written works to our platform and share your voice with a wider audience. Whether it\'s articles, essays, or stories, we welcome your creativity and insights.') }}
                    </p>
                </div>
                <div class="write-work-hero-visual">
                    <div class="write-work-hero-circle circle-1"></div>
                    <div class="write-work-hero-circle circle-2"></div>
                    <div class="write-work-hero-circle circle-3"></div>
                </div>
            </div>
        </section>

        <!-- Write work head -->
        <div class="write-work-main-grid">
            <div class="write-work-content">
                <div class="w-1/2 hidden md:block">
                    <img src="assets/images/write-work.png" alt="">
                </div>
                <div class="w-full md:w-1/2 flex flex-col gap-5">
                    <h2 class="text-3xl font-bold text-[#2F4D65]">Bagikan Karya, Sebarkan Inspirasi</h2>
                    <p class="text-lg text-gray-700">Apakah kamu seorang penulis yang ingin karyamu dibaca oleh lebih
                        banyak
                        orang? Di sini, kamu bisa membagikan puisi, cerpen, atau karya tulis lainnya dengan mudah. Kami
                        menyediakan platform untuk mengekspresikan kreativitasmu. Jangan ragu untuk mengunggah karyamu
                        dan
                        tunjukkan bakatmu sekarang!</p>
                    <div class="">
                        <a target="_blank" href="{{ route('filament.manage.resources.writtens.index') }}"
                            class="text-md py-2 px-5 rounded-full border border-[#2F4D65] custom-button-shadow text-white"
                            style="background: linear-gradient(135deg, #2f4d65, #1a2f3d);">Kirim
                            Sekarang</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Write work list -->
        <section class="write-work-list-section">
            <div class="write-work-list-container">
                <!-- Search and Filter Bar -->
                <div class="search-filter-bar">
                    <div class="search-filter-wrapper">
                        <!-- Search Input -->
                        <div class="search-input-wrapper">
                            <div class="search-input-container">
                                <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <input type="text" wire:model.live.debounce.300ms="search" class="search-input"
                                    placeholder="{{ __('Search written works...') }}" />
                                @if ($search)
                                    <button wire:click="$set('search', '')" class="search-clear">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </div>

                        <!-- Sort Dropdown -->
                        <div class="sort-dropdown-wrapper">
                            <div class="sort-dropdown-container">
                                <svg class="sort-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4h13M3 8h9m-9 4h6m4 0l4-4m0 0l4 4m-4-4v12"></path>
                                </svg>
                                <select wire:model.live="sortBy" class="sort-select">
                                    <option value="latest">{{ __('Latest First') }}</option>
                                    <option value="oldest">{{ __('Oldest First') }}</option>
                                    <option value="title_asc">{{ __('Title A-Z') }}</option>
                                    <option value="title_desc">{{ __('Title Z-A') }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Filter Results Info -->
                    <div class="filter-info">
                        @php $posts = $this->getPosts(); @endphp
                        <p class="filter-text">
                            {{ __('Showing') }} <span class="filter-count">{{ $posts->count() }}</span>
                            {{ __('of') }} <span class="filter-total">{{ $posts->total() }}</span>
                            {{ __('written works') }}
                            @if ($search)
                                {{ __('for') }} "<span class="search-term">{{ $search }}</span>"
                            @endif
                        </p>
                        @if ($search)
                            <button wire:click="resetFilters" class="reset-filters-btn">
                                {{ __('Clear filters') }}
                            </button>
                        @endif
                    </div>
                </div>

                <!-- Main Content Grid -->
                <div class="write-work-main-content">
                    <!-- Posts Grid -->
                    <div class="posts-grid">
                        @forelse($posts as $post)
                            @php
                                $translation = $post->postTranslation;
                                $readingTime = $this->getReadingTime($translation?->content);
                            @endphp
                            <article class="post-card">
                                <div class="wrapper-post-card">
                                    <div class="post-card-header">
                                        @if ($post->image)
                                            <div class="post-image-wrapper">
                                                <img src="{{ \App\Support\MediaStorage::url($post->image) }}"
                                                    alt="{{ $translation?->title }}" class="post-image" loading="lazy">
                                                <div class="post-image-overlay">
                                                    <div class="post-type-badge">
                                                        {{ $post->type?->name ?? 'Karya Tulis' }}
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            <div class="post-image-placeholder">
                                                <div class="placeholder-icon">
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="post-type-badge">
                                                    {{ $post->type?->name ?? 'Karya Tulis' }}
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="post-card-content">
                                        <div class="post-meta">
                                            <span
                                                class="post-date">{{ $this->getFormattedDate($post->published_at) }}</span>
                                            <span class="post-reading-time">{{ $readingTime }}
                                                {{ __('min read') }}</span>
                                        </div>

                                        <h3 class="post-title">
                                            <a wire:navigate href="{{ \App\Filament\PersUser\Pages\ShowPost::getUrl(['slug' => $post->slug]) }}">
                                                {{ $translation?->title ?? 'Untitled' }}
                                            </a>
                                        </h3>

                                        <p class="post-excerpt">
                                            {{ Str::limit($translation?->excerpt ?? strip_tags($translation?->content ?? ''), 120) }}
                                        </p>

                                        <div class="post-footer">
                                            <div class="post-author">
                                                <div class="author-avatar">
                                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <span
                                                    class="author-name">{{ $post->creator->name ?? 'Anonymous' }}</span>
                                            </div>

                                            <a wire:navigate href="{{ \App\Filament\PersUser\Pages\ShowPost::getUrl(['slug' => $post->slug]) }}" class="read-more-btn">
                                                {{ __('Read More') }}
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <div class="no-posts-found">
                                <div class="no-posts-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg>
                                </div>
                                <h3>{{ __('No Written Works Found') }}</h3>
                                <p>
                                    @if ($search)
                                        {{ __('No written works match your search criteria.') }}
                                    @else
                                        {{ __('No written works have been published yet.') }}
                                    @endif
                                </p>
                                @if ($search)
                                    <button wire:click="resetFilters" class="reset-btn">
                                        {{ __('Show All Works') }}
                                    </button>
                                @endif
                            </div>
                        @endforelse
                    </div>

                    <!-- Sidebar with Ads -->
                    <div class="write-work-sidebar">
                        <!-- Banner Ad -->
                        <div class="ad-widget banner-ad">
                            <div class="ad-header">
                                <span class="ad-label">{{ __('Sponsored') }}</span>
                            </div>
                            <div class="ad-content">
                                <div class="ad-placeholder">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1">
                                        </path>
                                    </svg>
                                    <p>{{ __('Banner Ad Space') }}</p>
                                    <span class="ad-size">300x250</span>
                                </div>
                            </div>
                        </div>

                        <!-- Writing Tips Widget -->
                        <div class="tips-widget">
                            <div class="widget-header">
                                <h3 class="widget-title">{{ __('Writing Tips') }}</h3>
                            </div>
                            <div class="widget-content">
                                <div class="tips-list">
                                    <div class="tip-item">
                                        <div class="tip-icon">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                                </path>
                                            </svg>
                                        </div>
                                        <p>{{ __('Start with a compelling hook to grab readers\' attention') }}</p>
                                    </div>
                                    <div class="tip-item">
                                        <div class="tip-icon">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                                </path>
                                            </svg>
                                        </div>
                                        <p>{{ __('Use clear and concise language throughout your work') }}</p>
                                    </div>
                                    <div class="tip-item">
                                        <div class="tip-icon">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                                </path>
                                            </svg>
                                        </div>
                                        <p>{{ __('Write from the heart to create emotional connections') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Vertical Ad -->
                        <div class="ad-widget vertical-ad">
                            <div class="ad-header">
                                <span class="ad-label">{{ __('Advertisement') }}</span>
                            </div>
                            <div class="ad-content">
                                <div class="ad-placeholder vertical">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                    <p>{{ __('Vertical Ad Space') }}</p>
                                    <span class="ad-size">160x600</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pagination -->
                @if ($this->getPosts()->hasPages())
                    <div class="pagination-wrapper">
                        {{ $this->getPosts()->links('custom-pagination') }}
                    </div>
                @endif
            </div>
        </section>
    </div>

    @push('styles')
        <style>
            /* Override Filament default padding */
            .write-work-page-full-width {
                padding: 0 !important;
                margin: 0 !important;
            }

            .write-work-page-full-width>div {
                max-width: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .write-work-page-wrapper {
                min-height: 100vh;
                background: linear-gradient(135deg, #f9f8fd 0%, #f0f4f8 100%);
                padding: 0;
                margin: 0;
                width: 100vw;
                margin-left: calc(-50vw + 50%);
                margin-right: calc(-50vw + 50%);
            }

            /* Hero Section */
            .write-work-hero {
                background: linear-gradient(135deg, #2f4d65 0%, #1a2f3d 100%);
                color: white;
                padding: 4rem 2rem;
                position: relative;
                overflow: hidden;
            }

            .write-work-hero-content {
                max-width: 1400px;
                margin: 0 auto;
                display: grid;
                grid-template-columns: 1fr 300px;
                gap: 3rem;
                align-items: center;
                position: relative;
                z-index: 10;
            }

            .write-work-hero-title {
                font-size: 3.5rem;
                font-weight: 800;
                margin-bottom: 1.5rem;
                font-family: "Playfair", serif;
                line-height: 1.2;
            }

            .write-work-hero-subtitle {
                font-size: 1.25rem;
                opacity: 0.9;
                line-height: 1.6;
                max-width: 500px;
            }

            .write-work-hero-visual {
                position: relative;
                height: 250px;
            }

            .write-work-hero-circle {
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
            .write-work-main-grid {
                max-width: 1400px;
                margin: -5rem auto 0;
                padding: 0 2rem;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
                position: relative;
                z-index: 20;
            }

            .write-work-content {
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
                border-radius: 24px;
                padding: 3rem;
                box-shadow: 0 20px 50px rgba(0, 0, 0, 0.1);
                /* border: 1px solid rgba(47, 77, 101, 0.1); */
                grid-column: span 2;
                position: relative;
                overflow: hidden;
            }

            /* Responsive Design */
            @media (max-width: 768px) {
                .write-work-page-wrapper {
                    margin: 0;
                    width: 100vw;
                    margin-left: calc(-50vw + 50%);
                    margin-right: calc(-50vw + 50%);
                }

                .write-work-hero {
                    padding: 3rem 1.5rem;
                    margin: 0;
                }

                .write-work-hero-content {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                    text-align: center;
                }

                .write-work-hero-title {
                    font-size: 2.5rem;
                }

                .write-work-main-grid {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                    padding: 0 1rem;
                    margin-top: -3rem;
                    margin-left: 0;
                    margin-right: 0;
                }

                .write-work-content {
                    padding: 2rem 1.5rem;
                }
            }

            @media (max-width: 480px) {
                .write-work-hero {
                    padding: 2.5rem 1rem;
                }

                .write-work-hero-title {
                    font-size: 2rem;
                }

                .write-work-main-grid {
                    padding: 0 0.75rem;
                }

                .write-work-content {
                    padding: 1.5rem 1rem;
                }
            }

            /* Write Work List Section */
            .write-work-list-section {
                padding: 4rem 0;
                background: linear-gradient(135deg, #f9f8fd 0%, #f0f4f8 100%);
            }

            .write-work-list-container {
                max-width: 1400px;
                margin: 0 auto;
                padding: 0 2rem;
            }

            /* Search and Filter Bar */
            .search-filter-bar {
                background: white;
                border-radius: 20px;
                padding: 2rem;
                margin-bottom: 3rem;
                box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.1);
                border: 1px solid #f1f5f9;
            }

            .search-filter-wrapper {
                display: grid;
                grid-template-columns: 1fr auto;
                gap: 1rem;
                align-items: center;
                margin-bottom: 1.5rem;
            }

            /* Search Input */
            .search-input-wrapper {
                position: relative;
            }

            .search-input-container {
                position: relative;
                display: flex;
                align-items: center;
            }

            .search-icon {
                position: absolute;
                left: 1rem;
                top: 50%;
                transform: translateY(-50%);
                width: 1.25rem;
                height: 1.25rem;
                color: #6b7280;
                z-index: 10;
            }

            .search-input {
                width: 100%;
                padding: 1rem 1rem 1rem 3rem;
                border: 2px solid #e5e7eb;
                border-radius: 12px;
                font-size: 1rem;
                transition: all 0.3s ease;
                background: #f9fafb;
                font-family: "Inter", sans-serif;
            }

            .search-input:focus {
                outline: none;
                border-color: #2f4d65;
                background: white;
                box-shadow: 0 0 0 3px rgba(47, 77, 101, 0.1);
            }

            .search-input::placeholder {
                color: #9ca3af;
            }

            .search-clear {
                position: absolute;
                right: 1rem;
                top: 50%;
                transform: translateY(-50%);
                width: 1.5rem;
                height: 1.5rem;
                background: #ef4444;
                color: white;
                border: none;
                border-radius: 50%;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
                z-index: 10;
            }

            .search-clear:hover {
                background: #dc2626;
                transform: translateY(-50%) scale(1.1);
            }

            .search-clear svg {
                width: 0.75rem;
                height: 0.75rem;
            }

            /* Sort Dropdown */
            .sort-dropdown-wrapper {
                position: relative;
            }

            .sort-dropdown-container {
                position: relative;
                display: flex;
                align-items: center;
            }

            .sort-icon {
                position: absolute;
                left: 1rem;
                top: 50%;
                transform: translateY(-50%);
                width: 1.25rem;
                height: 1.25rem;
                color: #6b7280;
                z-index: 10;
                pointer-events: none;
            }

            .sort-select {
                padding: 1rem 1rem 1rem 3rem;
                border: 2px solid #e5e7eb;
                border-radius: 12px;
                font-size: 1rem;
                font-weight: 600;
                background: #f9fafb;
                color: #374151;
                cursor: pointer;
                transition: all 0.3s ease;
                appearance: none;
                background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='currentColor'%3e%3cpolyline points='6,9 12,15 18,9'%3e%3c/polyline%3e%3c/svg%3e");
                background-repeat: no-repeat;
                background-position: right 1rem center;
                background-size: 1rem;
                padding-right: 3rem;
                min-width: 200px;
            }

            .sort-select:focus {
                outline: none;
                border-color: #2f4d65;
                background: white;
                box-shadow: 0 0 0 3px rgba(47, 77, 101, 0.1);
            }

            /* Filter Info */
            .filter-info {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .filter-text {
                color: #6b7280;
                font-size: 0.875rem;
                margin: 0;
            }

            .filter-count,
            .filter-total {
                font-weight: 700;
                color: #2f4d65;
            }

            .search-term {
                font-weight: 600;
                color: #ef4444;
            }

            .reset-filters-btn {
                padding: 0.5rem 1rem;
                background: #ef4444;
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 0.875rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .reset-filters-btn:hover {
                background: #dc2626;
                transform: translateY(-1px);
            }

            /* Main Content Grid */
            .write-work-main-content {
                display: grid;
                grid-template-columns: 1fr 320px;
                gap: 3rem;
            }

            /* Posts Grid */
            .posts-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1rem;
            }

            /* Post Card */
            .wrapper-post-card {
                background: white;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                border: 1px solid #f1f5f9;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
            }

            .wrapper-post-card:hover {
                transform: translateY(-8px) scale(1.02);
                box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.15);
                border-color: #2f4d65;
            }

            .post-card-header {
                position: relative;
                height: 200px;
                overflow: hidden;
            }

            .post-image-wrapper {
                position: relative;
                width: 100%;
                height: 100%;
            }

            .post-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.4s ease;
            }

            .post-card:hover .post-image {
                transform: scale(1.1) rotate(1deg);
            }

            .post-image-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: linear-gradient(135deg, rgba(47, 77, 101, 0.8), rgba(26, 47, 61, 0.9));
                opacity: 0;
                transition: all 0.3s ease;
                display: flex;
                align-items: flex-start;
                justify-content: flex-end;
                padding: 1rem;
            }

            .post-card:hover .post-image-overlay {
                opacity: 1;
            }

            .post-image-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100%;
                background: linear-gradient(135deg, #f9f8fd 0%, #f0f4f8 100%);
                position: relative;
            }

            .placeholder-icon {
                padding: 2rem;
                background: rgba(47, 77, 101, 0.1);
                border-radius: 50%;
                backdrop-filter: blur(10px);
            }

            .placeholder-icon svg {
                width: 3rem;
                height: 3rem;
                color: #6b7280;
            }

            .post-type-badge {
                position: absolute;
                top: 1rem;
                right: 1rem;
                padding: 0.5rem 1rem;
                background: rgba(47, 77, 101, 0.9);
                color: white;
                border-radius: 20px;
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }

            .post-card-content {
                padding: 1.5rem;
            }

            .post-meta {
                display: flex;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1rem;
                font-size: 0.875rem;
                color: #6b7280;
            }

            .post-date {
                font-weight: 600;
                color: #2f4d65;
            }

            .post-reading-time::before {
                content: '•';
                margin-right: 0.5rem;
                color: #d1d5db;
            }

            .post-title {
                margin: 0 0 1rem;
                font-size: 1.25rem;
                font-weight: 700;
                line-height: 1.3;
                color: #1f2937;
                font-family: "Inter", sans-serif;
            }

            .post-title a {
                color: inherit;
                text-decoration: none;
                transition: color 0.3s ease;
            }

            .post-title a:hover {
                color: #2f4d65;
            }

            .post-excerpt {
                color: #6b7280;
                line-height: 1.6;
                margin-bottom: 1.5rem;
                font-size: 0.875rem;
            }

            .post-footer {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding-top: 1rem;
                border-top: 1px solid #f1f5f9;
            }

            .post-author {
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .author-avatar {
                width: 2rem;
                height: 2rem;
                border-radius: 50%;
                background: rgba(47, 77, 101, 0.1);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .author-avatar svg {
                width: 1rem;
                height: 1rem;
                color: #6b7280;
            }

            .author-name {
                font-size: 0.875rem;
                font-weight: 600;
                color: #374151;
            }

            .read-more-btn {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.5rem 1rem;
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                color: white;
                text-decoration: none;
                border-radius: 8px;
                font-size: 0.875rem;
                font-weight: 600;
                transition: all 0.3s ease;
            }

            .read-more-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(47, 77, 101, 0.3);
            }

            .read-more-btn svg {
                width: 1rem;
                height: 1rem;
                transition: transform 0.3s ease;
            }

            .read-more-btn:hover svg {
                transform: translateX(2px);
            }

            /* No Posts Found */
            .no-posts-found {
                grid-column: 1 / -1;
                text-align: center;
                padding: 4rem 2rem;
                background: white;
                border-radius: 20px;
                border: 2px dashed #e5e7eb;
                color: #6b7280;
            }

            .no-posts-icon {
                width: 4rem;
                height: 4rem;
                margin: 0 auto 1.5rem;
                background: rgba(107, 114, 128, 0.1);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .no-posts-icon svg {
                width: 2rem;
                height: 2rem;
                color: #6b7280;
            }

            .no-posts-found h3 {
                margin: 0 0 1rem;
                font-size: 1.5rem;
                font-weight: 700;
                color: #374151;
            }

            .no-posts-found p {
                margin-bottom: 1.5rem;
                line-height: 1.6;
            }

            .reset-btn {
                padding: 0.875rem 1.5rem;
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                color: white;
                border: none;
                border-radius: 12px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .reset-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(47, 77, 101, 0.3);
            }

            /* Sidebar */
            .write-work-sidebar {
                display: flex;
                flex-direction: column;
                gap: 2rem;
                position: sticky;
                top: 2rem;
                height: fit-content;
            }

            /* Ad Widgets */
            .ad-widget {
                background: white;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                border: 1px solid #f1f5f9;
                transition: all 0.3s ease;
            }

            .ad-widget:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px -5px rgba(0, 0, 0, 0.15);
            }

            .ad-header {
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                padding: 0.5rem 1rem;
                text-align: center;
            }

            .ad-label {
                color: white;
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.1em;
            }

            .ad-content {
                padding: 1.5rem;
            }

            .ad-placeholder {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #f9f8fd, #f0f4f8);
                border: 2px dashed #e5e7eb;
                border-radius: 12px;
                padding: 2rem 1rem;
                text-align: center;
                color: #6b7280;
                min-height: 200px;
                position: relative;
            }

            .ad-placeholder.vertical {
                min-height: 400px;
            }

            .ad-placeholder svg {
                width: 3rem;
                height: 3rem;
                margin-bottom: 1rem;
                opacity: 0.5;
            }

            .ad-placeholder p {
                font-weight: 600;
                margin: 0 0 0.5rem;
            }

            .ad-size {
                font-size: 0.75rem;
                opacity: 0.7;
                position: absolute;
                bottom: 0.5rem;
                right: 0.5rem;
                background: rgba(107, 114, 128, 0.1);
                padding: 0.25rem 0.5rem;
                border-radius: 4px;
            }

            /* Tips Widget */
            .tips-widget {
                background: white;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                border: 1px solid #f1f5f9;
            }

            .widget-header {
                background: linear-gradient(135deg, #059669, #047857);
                padding: 1rem 1.5rem;
            }

            .widget-title {
                color: white;
                font-size: 1.125rem;
                font-weight: 700;
                margin: 0;
                font-family: "Inter", sans-serif;
            }

            .widget-content {
                padding: 1.5rem;
            }

            .tips-list {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }

            .tip-item {
                display: flex;
                gap: 1rem;
                padding: 1rem;
                background: #f8fafc;
                border-radius: 12px;
                transition: all 0.3s ease;
            }

            .tip-item:hover {
                background: #e5f7ff;
                transform: translateX(4px);
            }

            .tip-icon {
                width: 2.5rem;
                height: 2.5rem;
                border-radius: 50%;
                background: linear-gradient(135deg, #059669, #047857);
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
            }

            .tip-icon svg {
                width: 1.25rem;
                height: 1.25rem;
                color: white;
            }

            .tip-item p {
                margin: 0;
                color: #374151;
                line-height: 1.5;
                font-size: 0.875rem;
                font-weight: 500;
                display: flex;
                align-items: center;
            }

            /* Pagination */
            .pagination-wrapper {
                margin-top: 3rem;
                display: flex;
                justify-content: center;
            }

            /* Responsive Design for List Section */
            @media (max-width: 1024px) {
                .write-work-main-content {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                }

                .write-work-sidebar {
                    position: static;
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                    gap: 2rem;
                }

                .posts-grid {
                    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                }
            }

            @media (max-width: 768px) {
                .write-work-list-container {
                    padding: 0 1rem;
                }

                .search-filter-wrapper {
                    grid-template-columns: 1fr;
                    gap: 1rem;
                }

                .sort-select {
                    min-width: 100%;
                }

                .filter-info {
                    flex-direction: column;
                    align-items: stretch;
                }

                .posts-grid {
                    grid-template-columns: 1fr;
                }

                .write-work-sidebar {
                    grid-template-columns: 1fr;
                }

                .search-filter-bar {
                    padding: 1.5rem;
                    border-radius: 16px;
                }
            }

            @media (max-width: 480px) {
                .write-work-list-container {
                    padding: 0 0.75rem;
                }

                .search-filter-bar {
                    padding: 1rem;
                    margin-bottom: 2rem;
                }

                .post-card-content {
                    padding: 1rem;
                }

                .no-posts-found {
                    padding: 2rem 1rem;
                }
            }

            /* Animation Enhancements */
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(30px);
                }

                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .post-card {
                animation: fadeInUp 0.6s ease-out both;
            }

            .post-card:nth-child(2) {
                animation-delay: 0.1s;
            }

            .post-card:nth-child(3) {
                animation-delay: 0.2s;
            }

            .post-card:nth-child(4) {
                animation-delay: 0.3s;
            }

            .post-card:nth-child(5) {
                animation-delay: 0.4s;
            }

            .post-card:nth-child(6) {
                animation-delay: 0.5s;
            }

            .ad-widget {
                animation: fadeInUp 0.6s ease-out 0.2s both;
            }

            .tips-widget {
                animation: fadeInUp 0.6s ease-out 0.4s both;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            // Mobile filter toggle
            function toggleMobileFilters() {
                const filterSection = document.getElementById('filterSection');
                filterSection.classList.toggle('show');
            }

            // Enhanced interactivity
            document.addEventListener('DOMContentLoaded', function() {
                // Add stagger animation to filter buttons
                const filterButtons = document.querySelectorAll('.filter-btn');
                filterButtons.forEach((btn, index) => {
                    btn.style.animationDelay = `${index * 0.1}s`;
                });

                // Add loading states
                document.addEventListener('livewire:start', function() {
                    document.querySelector('.posts-grid')?.classList.add('loading');
                });

                document.addEventListener('livewire:finish', function() {
                    document.querySelector('.posts-grid')?.classList.remove('loading');
                });

                // Intersection Observer for card animations
                const observerOptions = {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                };

                const cardObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }
                    });
                }, observerOptions);

                // Observe all cards
                function observeCards() {
                    document.querySelectorAll('.modern-post-card').forEach(card => {
                        if (!card.hasAttribute('data-observed')) {
                            card.style.opacity = '0';
                            card.style.transform = 'translateY(30px)';
                            card.style.transition = 'all 0.6s ease';
                            card.setAttribute('data-observed', 'true');
                            cardObserver.observe(card);
                        }
                    });
                }

                observeCards();

                // Re-observe new cards after Livewire updates
                document.addEventListener('livewire:updated', observeCards);

                // Enhanced keyboard navigation
                document.addEventListener('keydown', function(e) {
                    if (e.key === '/' && !e.ctrlKey && !e.metaKey && document.activeElement.tagName !==
                        'INPUT') {
                        e.preventDefault();
                        document.querySelector('.search-input')?.focus();
                    }
                });

                // Add ripple effect to buttons
                function createRipple(e) {
                    const button = e.currentTarget;
                    const ripple = document.createElement('span');
                    const rect = button.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;

                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        background-color: rgba(255, 255, 255, 0.3);
                        left: ${x}px;
                        top: ${y}px;
                        width: ${size}px;
                        height: ${size}px;
                        pointer-events: none;
                    `;

                    button.style.position = 'relative';
                    button.style.overflow = 'hidden';
                    button.appendChild(ripple);

                    setTimeout(() => ripple.remove(), 600);
                }

                // Add ripple to filter buttons
                document.querySelectorAll('.filter-btn, .reset-btn, .newsletter-btn, .read-more-button').forEach(
                    btn => {
                        btn.addEventListener('click', createRipple);
                    });

                // Add CSS for ripple animation
                const style = document.createElement('style');
                style.textContent = `
                    @keyframes ripple {
                        to {
                            transform: scale(4);
                            opacity: 0;
                        }
                    }
                `;
                document.head.appendChild(style);
            });

            // Love functionality
            function toggleLove(button) {
                const countSpan = button.querySelector('.action-count');
                const currentCount = parseInt(countSpan.textContent);

                if (button.classList.contains('loved')) {
                    button.classList.remove('loved');
                    countSpan.textContent = currentCount - 1;

                    // Show feedback
                    showToast('{{ __('Removed from favorites') }}', 'info');
                } else {
                    button.classList.add('loved');
                    countSpan.textContent = currentCount + 1;

                    // Add heart particles effect
                    createHeartParticles(button);

                    // Show feedback
                    showToast('{{ __('Added to favorites') }}', 'success');
                }
            }

            // Share functionality
            function sharePost(button) {
                const postCard = button.closest('.modern-post-card');
                const title = postCard.querySelector('.card-title').textContent;
                const excerpt = postCard.querySelector('.card-excerpt').textContent;

                // Check if Web Share API is supported
                if (navigator.share) {
                    navigator.share({
                        title: title,
                        text: excerpt,
                        url: window.location.href
                    }).then(() => {
                        button.classList.add('shared');
                        const countSpan = button.querySelector('.action-count');
                        const currentCount = parseInt(countSpan.textContent);
                        countSpan.textContent = currentCount + 1;

                        showToast('{{ __('Post shared successfully') }}', 'success');

                        // Remove shared class after animation
                        setTimeout(() => {
                            button.classList.remove('shared');
                        }, 1000);
                    }).catch((error) => {
                        console.log('Error sharing:', error);
                        fallbackShare(title, excerpt);
                    });
                } else {
                    fallbackShare(title, excerpt);
                }
            }

            // Fallback share function
            function fallbackShare(title, text) {
                const url = window.location.href;
                const shareText = `${title}\n\n${text}\n\n${url}`;

                if (navigator.clipboard) {
                    navigator.clipboard.writeText(shareText).then(() => {
                        showToast('{{ __('Link copied to clipboard') }}', 'success');
                    }).catch(() => {
                        showShareModal(title, text, url);
                    });
                } else {
                    showShareModal(title, text, url);
                }
            }

            // Show share modal
            function showShareModal(title, text, url) {
                const modal = document.createElement('div');
                modal.className = 'share-modal';
                modal.innerHTML = `
                    <div class="share-modal-content">
                        <div class="share-modal-header">
                            <h3>{{ __('Share this post') }}</h3>
                            <button class="share-modal-close" onclick="this.parentElement.parentElement.parentElement.remove()">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                        <div class="share-options">
                            <a href="https://twitter.com/intent/tweet?text=${encodeURIComponent(title)}&url=${encodeURIComponent(url)}" 
                               target="_blank" class="share-option twitter">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>
                                Twitter
                            </a>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}" 
                               target="_blank" class="share-option facebook">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>
                                Facebook
                            </a>
                            <a href="https://wa.me/?text=${encodeURIComponent(title + ' ' + url)}" 
                               target="_blank" class="share-option whatsapp">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.085"/>
                                </svg>
                                WhatsApp
                            </a>
                            <button class="share-option copy" onclick="copyToClipboard('${url}', this)">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                                </svg>
                                {{ __('Copy Link') }}
                            </button>
                        </div>
                    </div>
                `;

                document.body.appendChild(modal);
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) {
                        modal.remove();
                    }
                });
            }

            // Copy to clipboard function
            function copyToClipboard(text, button) {
                navigator.clipboard.writeText(text).then(() => {
                    const originalText = button.innerHTML;
                    button.innerHTML = `
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        {{ __('Copied!') }}
                    `;
                    button.style.background = '#10b981';

                    setTimeout(() => {
                        button.innerHTML = originalText;
                        button.style.background = '';
                        button.closest('.share-modal').remove();
                    }, 1500);
                });
            }

            // Create heart particles effect
            function createHeartParticles(button) {
                const rect = button.getBoundingClientRect();
                const particleCount = 6;

                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.style.cssText = `
                        position: fixed;
                        left: ${rect.left + rect.width/2}px;
                        top: ${rect.top + rect.height/2}px;
                        width: 8px;
                        height: 8px;
                        background: #ef4444;
                        border-radius: 50%;
                        pointer-events: none;
                        z-index: 9999;
                        animation: heartParticle 1s ease-out forwards;
                    `;

                    const angle = (i / particleCount) * Math.PI * 2;
                    const velocity = 50 + Math.random() * 30;
                    particle.style.setProperty('--dx', Math.cos(angle) * velocity + 'px');
                    particle.style.setProperty('--dy', Math.sin(angle) * velocity + 'px');

                    document.body.appendChild(particle);

                    setTimeout(() => particle.remove(), 1000);
                }
            }

            // Toast notification function
            function showToast(message, type = 'info') {
                const toast = document.createElement('div');
                toast.className = `toast toast-${type}`;
                toast.textContent = message;

                const toastContainer = document.querySelector('.toast-container') || (() => {
                    const container = document.createElement('div');
                    container.className = 'toast-container';
                    document.body.appendChild(container);
                    return container;
                })();

                toastContainer.appendChild(toast);

                // Trigger animation
                setTimeout(() => toast.classList.add('show'), 100);

                // Remove toast
                setTimeout(() => {
                    toast.classList.remove('show');
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }
        </script>
    @endpush
</x-filament-panels::page>

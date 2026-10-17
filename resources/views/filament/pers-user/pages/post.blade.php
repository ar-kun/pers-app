<x-filament-panels::page class="post-page-full-width">
    <div class="post-page-wrapper">
        <!-- Hero Section -->
        <section class="post-hero">
            <div class="post-hero-content">
                <div class="post-hero-text">
                    <h1 class="post-hero-title">{{ __('Get news and updates') }}</h1>
                    <p class="post-hero-subtitle">
                        {{ __('Stay informed with the latest articles, insights, and updates from our team. Explore our blog for in-depth content on various topics that matter to you.') }}
                    </p>
                </div>
                <div class="post-hero-visual">
                    <div class="post-hero-circle circle-1"></div>
                    <div class="post-hero-circle circle-2"></div>
                    <div class="post-hero-circle circle-3"></div>
                </div>
            </div>
        </section>

        <!-- Post Section -->
        <section class="post-content-section">
            <div class="post-container">
                <!-- Main Content Area -->
                <div class="main-content">
                    <!-- Search Bar -->
                    <div class="search-section">
                        <div class="search-wrapper">
                            <div class="search-box">
                                <svg class="search-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                                <input type="text" wire:model.live.debounce.500ms="search"
                                    placeholder="{{ __('Search articles, tutorials, news...') }}" class="search-input">
                                @if ($search)
                                    <button wire:click="$set('search', '')" class="clear-btn">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>

                            <!-- Filter Toggle for Mobile -->
                            <button class="mobile-filter-toggle" onclick="toggleMobileFilters()">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z">
                                    </path>
                                </svg>
                                {{ __('Filters') }}
                            </button>
                        </div>
                    </div>

                    <!-- Filter Buttons Section -->
                    <div class="filter-section" id="filterSection">
                        <!-- Categories -->
                        <div class="filter-group">
                            <h4 class="filter-title">{{ __('Categories') }}</h4>
                            <div class="filter-buttons">
                                <button wire:click="$set('selectedCategory', '')"
                                    class="filter-btn {{ $selectedCategory == '' ? 'active' : '' }}">
                                    {{ __('All') }}
                                </button>
                                @foreach ($this->getCategories() as $category)
                                    <button wire:click="$set('selectedCategory', '{{ $category->id }}')"
                                        class="filter-btn {{ $selectedCategory == $category->id ? 'active' : '' }}">
                                        {{ app()->getLocale() === 'id' ? $category->name : $category->name_en ?? $category->name }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Types -->
                        <div class="filter-group">
                            <h4 class="filter-title">{{ __('Types') }}</h4>
                            <div class="filter-buttons">
                                <button wire:click="$set('selectedType', '')"
                                    class="filter-btn {{ $selectedType == '' ? 'active' : '' }}">
                                    {{ __('All') }}
                                </button>
                                @foreach ($this->getTypes() as $type)
                                    <button wire:click="$set('selectedType', '{{ $type->id }}')"
                                        class="filter-btn {{ $selectedType == $type->id ? 'active' : '' }}">
                                        {{ app()->getLocale() === 'id' ? $type->name : $type->name_en ?? $type->name }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <!-- Sort Options -->
                        <div class="filter-group">
                            <h4 class="filter-title">{{ __('Sort By') }}</h4>
                            <div class="filter-buttons">
                                <button wire:click="$set('sortBy', 'latest')"
                                    class="filter-btn {{ $sortBy == 'latest' ? 'active' : '' }}">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="btn-icon">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ __('Latest') }}
                                </button>
                                <button wire:click="$set('sortBy', 'oldest')"
                                    class="filter-btn {{ $sortBy == 'oldest' ? 'active' : '' }}">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="btn-icon">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    {{ __('Oldest') }}
                                </button>
                                <button wire:click="$set('sortBy', 'title')"
                                    class="filter-btn {{ $sortBy == 'title' ? 'active' : '' }}">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" class="btn-icon">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16M4 18h7"></path>
                                    </svg>
                                    {{ __('A-Z') }}
                                </button>
                            </div>
                        </div>

                        <!-- Reset Button -->
                        <div class="filter-actions">
                            <button wire:click="resetFilters" class="reset-btn">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                    </path>
                                </svg>
                                {{ __('Reset All') }}
                            </button>
                        </div>
                    </div>

                    <!-- Posts Grid -->
                    <div class="posts-grid" wire:loading.class="loading">
                        @forelse($this->getPosts() as $post)
                            <article class="modern-post-card" wire:key="post-{{ $post->id }}">
                                <div class="card-image-wrapper">
                                    @if ($post->image)
                                        <img src="{{ \App\Support\MediaStorage::url($post->image) }}"
                                            alt="{{ $post->postTranslation->title ?? '' }}" class="card-image"
                                            loading="lazy">
                                    @else
                                        <div class="image-placeholder">
                                            <div class="placeholder-icon">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 002 2v12a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </div>
                                        </div>
                                    @endif
                                    <div class="card-overlay">
                                        <span class="post-badge category-badge">
                                            {{ app()->getLocale() === 'id' ? $post->category->name : $post->category->name_en ?? $post->category->name }}
                                        </span>

                                        {{-- love and share --}}
                                        <div class="card-actions">
                                            <button class="action-btn love-btn" onclick="toggleLove(this)"
                                                title="{{ __('Like this post') }}">
                                                <svg class="heart-icon" fill="none" stroke="currentColor"
                                                    viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                                    </path>
                                                </svg>
                                                <span class="action-count">12</span>
                                            </button>
                                            <button class="action-btn share-btn" onclick="sharePost(this)"
                                                title="{{ __('Share this post') }}">
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z">
                                                    </path>
                                                </svg>
                                                <span class="action-count">5</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-content">
                                    @php
                                        $typeName =
                                            app()->getLocale() === 'id'
                                                ? $post->type->name
                                                : $post->type->name_en ?? $post->type->name;
                                        $isNews =
                                            str_contains(strtolower($typeName), 'news') ||
                                            str_contains(strtolower($typeName), 'berita');
                                        $isAnnouncement =
                                            str_contains(strtolower($typeName), 'announcement') ||
                                            str_contains(strtolower($typeName), 'pengumuman');
                                    @endphp
                                    <span
                                        class="post-badge {{ $isNews ? 'news' : ($isAnnouncement ? 'announcement' : 'default') }}">{{ $typeName }}</span>

                                    <div class="card-meta">
                                        <time class="post-date">{{ $post->published_at->format('M d, Y') }}</time>
                                        <span class="read-time">{{ __('5 min read') }}</span>
                                    </div>

                                    <h3 class="card-title">{{ $post->postTranslation->title ?? '' }}</h3>

                                    <p class="card-excerpt">
                                        {{ Str::limit(strip_tags($post->postTranslation->content ?? ''), 100) }}
                                    </p>

                                    {{-- <button class="read-more-button" onclick="window.location.href='#'">
                                        {{ __('Read Article') }}
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                        </svg>
                                    </button> --}}
                                    <x-filament::link :href="\App\Filament\PersUser\Pages\ShowPost::getUrl([
                                        'slug' => $post->slug,
                                    ])" class="read-more-button">
                                        {{ __('Read Article') }}
                                        <svg class="inline w-4 h-4 transition-transform duration-300 group-hover:translate-x-1"
                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                    </x-filament::link>
                                </div>
                            </article>
                        @empty
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10">
                                        </path>
                                    </svg>
                                </div>
                                <h3 class="empty-title">{{ __('No posts found') }}</h3>
                                <p class="empty-text">
                                    {{ __('We couldn\'t find any posts matching your criteria. Try adjusting your filters or search terms.') }}
                                </p>
                                @if ($search || $selectedCategory || $selectedType)
                                    <button wire:click="resetFilters" class="empty-action">
                                        {{ __('Clear All Filters') }}
                                    </button>
                                @endif
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if ($this->getPosts()->hasPages())
                        <div class="pagination-wrapper">
                            {{ $this->getPosts()->links('custom-pagination') }}
                        </div>
                    @endif
                </div>

                <!-- Sidebar -->
                <div class="sidebar">
                    <!-- Sponsor/Ad Space 1 -->
                    <div class="ad-space">
                        <div class="ad-header">
                            <span class="ad-label">{{ __('Sponsored') }}</span>
                        </div>
                        <div class="ad-content">
                            <div class="ad-placeholder">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z">
                                    </path>
                                </svg>
                                <p>{{ __('Your Ad Here') }}</p>
                                <span class="ad-size">300x250</span>
                            </div>
                        </div>
                    </div>

                    <!-- Featured Posts -->
                    <div class="widget trending-widget">
                        <h3 class="widget-title">{{ __('Trending Posts') }}</h3>
                        <div class="trending-list">
                            @foreach ($this->getPosts()->take(3) as $trending)
                                <div class="trending-item">
                                    <div class="trending-image">
                                        @if ($trending->image)
                                            <img src="{{ \App\Support\MediaStorage::url($trending->image) }}"
                                                alt="{{ $trending->postTranslation->title ?? '' }}">
                                        @else
                                            <div class="trending-placeholder"></div>
                                        @endif
                                    </div>
                                    <div class="trending-content">
                                        <h4 class="trending-title">
                                            {{ Str::limit($trending->postTranslation->title ?? '', 60) }}</h4>
                                        <time
                                            class="trending-date">{{ $trending->published_at->format('M d') }}</time>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Sponsor/Ad Space 2 -->
                    <div class="ad-space">
                        <div class="ad-header">
                            <span class="ad-label">{{ __('Advertisement') }}</span>
                        </div>
                        <div class="ad-content">
                            <div class="ad-placeholder vertical">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p>{{ __('Banner Ad') }}</p>
                                <span class="ad-size">300x600</span>
                            </div>
                        </div>
                    </div>

                    <!-- Newsletter Signup -->
                    <div class="widget newsletter-widget">
                        <h3 class="widget-title">{{ __('Stay Updated') }}</h3>
                        <p class="widget-desc">
                            {{ __('Subscribe to get the latest posts delivered directly to your inbox.') }}</p>
                        <form class="newsletter-form">
                            <input type="email" placeholder="{{ __('Enter your email') }}"
                                class="newsletter-input">
                            <button type="submit" class="newsletter-btn">{{ __('Subscribe') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </div>
    @push('styles')
        <style>
            /* Reset and base styles */
            .post-page-full-width {
                padding: 0 !important;
                margin: 0 !important;
            }

            .post-page-full-width>div {
                max-width: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .post-page-wrapper {
                min-height: 100vh;
                background: linear-gradient(135deg, #f9f8fd 0%, #f0f4f8 100%);
                padding: 0;
                margin: 0;
                width: 100vw;
                margin-left: calc(-50vw + 50%);
                margin-right: calc(-50vw + 50%);
            }

            /* Hero Section */
            .post-hero {
                background: linear-gradient(135deg, #2f4d65 0%, #1a2f3d 100%);
                color: white;
                padding: 4rem 2rem;
                position: relative;
                overflow: hidden;
            }

            .post-hero-content {
                max-width: 1200px;
                margin: 0 auto;
                display: grid;
                grid-template-columns: 1fr 300px;
                gap: 3rem;
                align-items: center;
                position: relative;
                z-index: 10;
            }

            .post-hero-title {
                font-size: 4rem;
                font-weight: 900;
                margin-bottom: 1.5rem;
                font-family: "Inter", sans-serif;
                line-height: 1.1;
                background: linear-gradient(135deg, #ffffff 0%, #f9f8fd 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }

            .post-hero-subtitle {
                font-size: 1.25rem;
                opacity: 0.9;
                line-height: 1.6;
                max-width: 500px;
                color: #f0f4f8;
            }

            .post-hero-visual {
                position: relative;
                height: 250px;
            }

            .post-hero-circle {
                position: absolute;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                animation: post-float 6s ease-in-out infinite;
                border: 1px solid rgba(255, 255, 255, 0.2);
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

            @keyframes post-float {

                0%,
                100% {
                    transform: translateY(0px) rotate(0deg);
                }

                50% {
                    transform: translateY(-20px) rotate(10deg);
                }
            }

            /* Post Content Section */
            .post-content-section {
                padding: 3rem 2rem;
            }

            .post-container {
                max-width: 1400px;
                margin: 0 auto;
                display: grid;
                grid-template-columns: 1fr 320px;
                gap: 3rem;
            }

            .main-content {
                width: 100%;
            }

            /* Search Section */
            .search-section {
                margin-bottom: 2rem;
            }

            .search-wrapper {
                display: flex;
                gap: 1rem;
                align-items: center;
                flex-wrap: wrap;
            }

            .search-box {
                position: relative;
                flex: 1;
                min-width: 300px;
            }

            .search-icon {
                position: absolute;
                left: 1.25rem;
                top: 50%;
                transform: translateY(-50%);
                width: 1.25rem;
                height: 1.25rem;
                color: #64748b;
                z-index: 2;
            }

            .search-input {
                width: 100%;
                padding: 1rem 1.25rem 1rem 3.5rem;
                border: 2px solid #e2e8f0;
                border-radius: 16px;
                font-size: 1rem;
                transition: all 0.3s ease;
                background: white;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }

            .search-input:focus {
                outline: none;
                border-color: #2f4d65;
                box-shadow: 0 0 0 3px rgba(47, 77, 101, 0.1), 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }

            .clear-btn {
                position: absolute;
                right: 1rem;
                top: 50%;
                transform: translateY(-50%);
                padding: 0.5rem;
                background: #ef4444;
                color: white;
                border: none;
                border-radius: 8px;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .clear-btn:hover {
                background: #dc2626;
                transform: translateY(-50%) scale(1.1);
            }

            .clear-btn svg {
                width: 1rem;
                height: 1rem;
            }

            .mobile-filter-toggle {
                display: none;
                align-items: center;
                gap: 0.5rem;
                padding: 1rem 1.5rem;
                background: #2f4d65;
                color: white;
                border: none;
                border-radius: 12px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
            }

            .mobile-filter-toggle:hover {
                background: #1a2f3d;
                transform: translateY(-2px);
            }

            .mobile-filter-toggle svg {
                width: 1.25rem;
                height: 1.25rem;
            }

            /* Filter Section */
            .filter-section {
                background: white;
                border-radius: 20px;
                padding: 2rem;
                margin-bottom: 2rem;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                border: 1px solid #e2e8f0;
            }

            .filter-group {
                margin-bottom: 2rem;
            }

            .filter-group:last-child {
                margin-bottom: 0;
            }

            .filter-title {
                font-size: 1.1rem;
                font-weight: 700;
                color: #2d3748;
                margin-bottom: 1rem;
                display: flex;
                align-items: center;
                gap: 0.5rem;
            }

            .filter-title:before {
                content: '';
                width: 4px;
                height: 20px;
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                border-radius: 2px;
            }

            .filter-buttons {
                display: flex;
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .filter-btn {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.75rem 1.25rem;
                background: #f9f8fd;
                border: 2px solid #e2e8f0;
                border-radius: 12px;
                color: #718096;
                font-size: 0.875rem;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
                overflow: hidden;
            }

            .filter-btn:before {
                content: '';
                position: absolute;
                top: 0;
                left: -100%;
                width: 100%;
                height: 100%;
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
                transition: left 0.5s;
            }

            .filter-btn:hover:before {
                left: 100%;
            }

            .filter-btn:hover {
                border-color: #2f4d65;
                color: #2f4d65;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(47, 77, 101, 0.2);
            }

            .filter-btn.active {
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                border-color: #2f4d65;
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 8px 25px rgba(47, 77, 101, 0.3);
            }

            .btn-icon {
                width: 1rem;
                height: 1rem;
            }

            .filter-actions {
                text-align: center;
                padding-top: 1rem;
                border-top: 1px solid #e2e8f0;
            }

            .reset-btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.875rem 2rem;
                background: linear-gradient(135deg, #ef4444, #dc2626);
                color: white;
                border: none;
                border-radius: 12px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2);
            }

            .reset-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
            }

            .reset-btn svg {
                width: 1rem;
                height: 1rem;
            }

            /* Posts Grid */
            .posts-grid {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
                gap: 1rem;
                margin-bottom: 2rem;
            }

            .posts-grid.loading {
                opacity: 0.6;
                pointer-events: none;
            }

            .modern-post-card {
                background: white;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                border: 1px solid #e2e8f0;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                position: relative;
            }

            .modern-post-card:hover {
                transform: translateY(-8px) scale(1.02);
                box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.15);
                border-color: #2f4d65;
            }

            .card-image-wrapper {
                position: relative;
                height: 220px;
                overflow: hidden;
                background: linear-gradient(135deg, #f9f8fd 0%, #f0f4f8 100%);
            }

            .card-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.4s ease;
            }

            .modern-post-card:hover .card-image {
                transform: scale(1.1) rotate(1deg);
            }

            .image-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100%;
                background: linear-gradient(135deg, #f9f8fd 0%, #f0f4f8 100%);
                position: relative;
            }

            .placeholder-icon {
                padding: 2rem;
                background: rgba(113, 128, 150, 0.1);
                border-radius: 50%;
                backdrop-filter: blur(10px);
            }

            .placeholder-icon svg {
                width: 3rem;
                height: 3rem;
                color: #718096;
            }

            .card-overlay {
                position: absolute;
                top: 1rem;
                left: 1rem;
                right: 1rem;
                display: flex;
                justify-content: space-between;
                align-items: flex-start;
                gap: 0.5rem;
                z-index: 2;
            }

            .post-badge {
                padding: 0.5rem 1rem;
                border-radius: 10px;
                font-size: 0.75rem;
                font-weight: 700;
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.3);
                text-transform: uppercase;
                letter-spacing: 0.05em;
                transition: all 0.3s ease;
            }

            .category-badge {
                background: rgba(47, 77, 101, 0.6);
                color: white;
            }

            .modern-post-card:hover .category-badge {
                background: rgba(47, 77, 101, 0.95);
            }

            /* Card Actions (Love & Share) */
            .card-actions {
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
                align-items: flex-end;
            }

            .action-btn {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.25rem;
                padding: 0.5rem;
                background: rgba(255, 255, 255, 0.9);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.3);
                border-radius: 12px;
                cursor: pointer;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                min-width: 50px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .action-btn:hover {
                transform: translateY(-2px) scale(1.05);
                box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
                background: rgba(255, 255, 255, 0.95);
            }

            .action-btn svg {
                width: 1.25rem;
                height: 1.25rem;
                transition: all 0.3s ease;
            }

            .action-count {
                font-size: 0.75rem;
                font-weight: 700;
                color: #2d3748;
                line-height: 1;
            }

            /* Love Button Styles */
            .love-btn {
                color: #64748b;
            }

            .love-btn:hover {
                color: #ef4444;
                border-color: rgba(239, 68, 68, 0.3);
            }

            .love-btn.loved {
                color: #ef4444;
                background: rgba(239, 68, 68, 0.1);
                border-color: rgba(239, 68, 68, 0.3);
            }

            .love-btn.loved .heart-icon {
                fill: currentColor;
                animation: heartBeat 0.6s ease-in-out;
            }

            .love-btn.loved .action-count {
                color: #ef4444;
            }

            @keyframes heartBeat {

                0%,
                100% {
                    transform: scale(1);
                }

                25% {
                    transform: scale(1.2);
                }

                50% {
                    transform: scale(1.1);
                }

                75% {
                    transform: scale(1.15);
                }
            }

            /* Share Button Styles */
            .share-btn {
                color: #64748b;
            }

            .share-btn:hover {
                color: #3b82f6;
                border-color: rgba(59, 130, 246, 0.3);
            }

            .share-btn.shared {
                color: #3b82f6;
                background: rgba(59, 130, 246, 0.1);
                border-color: rgba(59, 130, 246, 0.3);
            }

            .share-btn:hover svg,
            .share-btn.shared svg {
                animation: shareRotate 0.5s ease-in-out;
            }

            .share-btn.shared .action-count {
                color: #3b82f6;
            }

            @keyframes shareRotate {
                0% {
                    transform: rotate(0deg);
                }

                50% {
                    transform: rotate(15deg);
                }

                100% {
                    transform: rotate(0deg);
                }
            }

            .type-badge {
                background: rgba(26, 47, 61, 0.9);
                color: white;
            }

            .card-content {
                padding: 1.5rem;
            }

            .card-meta {
                display: flex;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1rem;
                font-size: 0.875rem;
                color: #718096;
                flex-wrap: wrap;
            }

            .post-date {
                font-weight: 600;
                color: #2f4d65;
            }

            .read-time {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .read-time:before {
                content: '•';
                color: #cbd5e1;
            }

            .card-title {
                font-size: 1.375rem;
                font-weight: 800;
                color: #2d3748;
                margin-bottom: 0.75rem;
                line-height: 1.3;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
                font-family: "Inter", sans-serif;
            }

            .card-excerpt {
                color: #718096;
                line-height: 1.6;
                margin-bottom: 1.5rem;
                display: -webkit-box;
                -webkit-line-clamp: 3;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .read-more-button {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.875rem 1.5rem;
                background: linear-gradient(135deg, #2f4d65 0%, #1a2f3d 100%);
                color: white;
                border: none;
                border-radius: 12px;
                font-size: 0.875rem;
                font-weight: 700;
                cursor: pointer;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .read-more-button:hover {
                transform: translateX(4px) translateY(-2px);
                box-shadow: 0 8px 20px rgba(47, 77, 101, 0.4);
            }

            .read-more-button svg {
                width: 1rem;
                height: 1rem;
                transition: transform 0.3s ease;
            }

            .read-more-button:hover svg {
                transform: translateX(4px);
            }

            /* Empty State */
            .empty-state {
                grid-column: 1 / -1;
                text-align: center;
                padding: 4rem 2rem;
                background: linear-gradient(135deg, #f9f8fd 0%, #f0f4f8 100%);
                border-radius: 20px;
                border: 2px dashed #e2e8f0;
            }

            .empty-icon {
                margin: 0 auto 2rem;
                width: 5rem;
                height: 5rem;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #f9f8fd, #f0f4f8);
                border-radius: 50%;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }

            .empty-icon svg {
                width: 2.5rem;
                height: 2.5rem;
                color: #718096;
            }

            .empty-title {
                font-size: 1.75rem;
                font-weight: 800;
                color: #2d3748;
                margin-bottom: 1rem;
                font-family: "Inter", sans-serif;
            }

            .empty-text {
                color: #718096;
                margin-bottom: 2rem;
                max-width: 400px;
                margin-left: auto;
                margin-right: auto;
                line-height: 1.6;
            }

            .empty-action {
                padding: 0.875rem 2rem;
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                color: white;
                border: none;
                border-radius: 12px;
                font-weight: 700;
                cursor: pointer;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .empty-action:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(47, 77, 101, 0.3);
            }

            /* Sidebar */
            .sidebar {
                width: 100%;
                display: flex;
                flex-direction: column;
                gap: 2rem;
                position: sticky;
                top: 2rem;
                height: fit-content;
            }

            /* Ad Spaces */
            .ad-space {
                background: white;
                border-radius: 16px;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                border: 1px solid #e2e8f0;
            }

            .ad-header {
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                padding: 0.75rem 1rem;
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
                border: 2px dashed #e2e8f0;
                border-radius: 12px;
                padding: 2rem 1rem;
                text-align: center;
                color: #718096;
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
                margin-bottom: 0.5rem;
            }

            .ad-size {
                font-size: 0.75rem;
                opacity: 0.7;
                position: absolute;
                bottom: 0.5rem;
                right: 0.5rem;
                background: rgba(113, 128, 150, 0.1);
                padding: 0.25rem 0.5rem;
                border-radius: 4px;
            }

            /* Widgets */
            .widget {
                background: white;
                border-radius: 16px;
                padding: 1.5rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                border: 1px solid #e2e8f0;
            }

            .widget-title {
                font-size: 1.25rem;
                font-weight: 800;
                color: #2d3748;
                margin-bottom: 1.5rem;
                font-family: "Inter", sans-serif;
                position: relative;
                padding-left: 1rem;
            }

            .widget-title:before {
                content: '';
                position: absolute;
                left: 0;
                top: 50%;
                transform: translateY(-50%);
                width: 4px;
                height: 24px;
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                border-radius: 2px;
            }

            /* Trending Widget */
            .trending-list {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }

            .trending-item {
                display: flex;
                gap: 1rem;
                padding: 1rem;
                border-radius: 12px;
                transition: all 0.3s ease;
                cursor: pointer;
                border: 1px solid transparent;
            }

            .trending-item:hover {
                background: #f9f8fd;
                border-color: #e2e8f0;
                transform: translateX(4px);
            }

            .trending-image {
                width: 60px;
                height: 60px;
                border-radius: 10px;
                overflow: hidden;
                flex-shrink: 0;
            }

            .trending-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .trending-placeholder {
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, #f9f8fd, #f0f4f8);
            }

            .trending-content {
                flex: 1;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .trending-title {
                font-size: 0.875rem;
                font-weight: 600;
                color: #2d3748;
                line-height: 1.4;
                margin-bottom: 0.25rem;
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }

            .trending-date {
                font-size: 0.75rem;
                color: #718096;
                font-weight: 500;
            }

            /* Newsletter Widget */
            .widget-desc {
                color: #718096;
                margin-bottom: 1.5rem;
                line-height: 1.6;
            }

            .newsletter-form {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }

            .newsletter-input {
                width: 100%;
                padding: 0.875rem 1rem;
                border: 2px solid #e2e8f0;
                border-radius: 12px;
                font-size: 0.875rem;
                transition: all 0.3s ease;
                background: #f9f8fd;
            }

            .newsletter-input:focus {
                outline: none;
                border-color: #2f4d65;
                background: white;
                box-shadow: 0 0 0 3px rgba(47, 77, 101, 0.1);
            }

            .newsletter-btn {
                padding: 0.875rem 1rem;
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                color: white;
                border: none;
                border-radius: 12px;
                font-weight: 700;
                cursor: pointer;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                font-size: 0.875rem;
            }

            .newsletter-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(47, 77, 101, 0.3);
            }

            /* Pagination */
            .pagination-wrapper {
                margin-top: 3rem;
                display: flex;
                justify-content: center;
            }

            /* Responsive Design */
            @media (max-width: 1200px) {
                .post-container {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                }

                .sidebar {
                    position: static;
                    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                    display: grid;
                }
            }

            @media (max-width: 768px) {
                .post-content-section {
                    padding: 2rem 1rem;
                }

                .post-hero {
                    padding: 3rem 1rem;
                }

                .post-hero-content {
                    grid-template-columns: 1fr;
                    text-align: center;
                    gap: 2rem;
                }

                .post-hero-title {
                    font-size: 2.5rem;
                }

                .search-wrapper {
                    flex-direction: column;
                }

                .search-box {
                    min-width: unset;
                }

                .mobile-filter-toggle {
                    display: flex;
                    width: 100%;
                    justify-content: center;
                }

                .filter-section {
                    display: none;
                }

                .filter-section.show {
                    display: block;
                }

                .posts-grid {
                    grid-template-columns: 1fr;
                    gap: 1.5rem;
                }

                .modern-post-card:hover {
                    transform: translateY(-4px) scale(1);
                }

                .sidebar {
                    grid-template-columns: 1fr;
                }

                .card-meta {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 0.5rem;
                }
            }

            /* Share Modal Styles */
            .share-modal {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                backdrop-filter: blur(5px);
                display: flex;
                align-items: center;
                justify-content: center;
                z-index: 10000;
                animation: modalFadeIn 0.3s ease;
            }

            .share-modal-content {
                background: white;
                border-radius: 20px;
                padding: 2rem;
                max-width: 400px;
                width: 90%;
                max-height: 80vh;
                overflow-y: auto;
                animation: modalSlideUp 0.3s ease;
                box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            }

            .share-modal-header {
                display: flex;
                align-items: center;
                justify-content: space-between;
                margin-bottom: 1.5rem;
                padding-bottom: 1rem;
                border-bottom: 1px solid #e2e8f0;
            }

            .share-modal-header h3 {
                font-size: 1.25rem;
                font-weight: 700;
                color: #2d3748;
                margin: 0;
            }

            .share-modal-close {
                background: none;
                border: none;
                padding: 0.5rem;
                border-radius: 8px;
                cursor: pointer;
                color: #64748b;
                transition: all 0.3s ease;
            }

            .share-modal-close:hover {
                background: #f1f5f9;
                color: #ef4444;
            }

            .share-modal-close svg {
                width: 1.25rem;
                height: 1.25rem;
            }

            .share-options {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 1rem;
            }

            .share-option {
                display: flex;
                align-items: center;
                gap: 0.75rem;
                padding: 1rem;
                background: #f8fafc;
                border: 2px solid #e2e8f0;
                border-radius: 12px;
                text-decoration: none;
                color: #475569;
                font-weight: 600;
                transition: all 0.3s ease;
                cursor: pointer;
            }

            .share-option:hover {
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            .share-option svg {
                width: 1.25rem;
                height: 1.25rem;
                flex-shrink: 0;
            }

            .share-option.twitter:hover {
                background: #dbeafe;
                border-color: #3b82f6;
                color: #1d4ed8;
            }

            .share-option.facebook:hover {
                background: #dbeafe;
                border-color: #3b82f6;
                color: #1d4ed8;
            }

            .share-option.whatsapp:hover {
                background: #dcfce7;
                border-color: #22c55e;
                color: #15803d;
            }

            .share-option.copy:hover {
                background: #f3f4f6;
                border-color: #6b7280;
                color: #374151;
            }

            /* Toast Notifications */
            .toast-container {
                position: fixed;
                top: 2rem;
                right: 2rem;
                z-index: 10001;
                display: flex;
                flex-direction: column;
                gap: 0.5rem;
            }

            .toast {
                padding: 1rem 1.5rem;
                border-radius: 12px;
                color: white;
                font-weight: 600;
                min-width: 250px;
                transform: translateX(100%);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
                backdrop-filter: blur(10px);
            }

            .toast.show {
                transform: translateX(0);
            }

            .toast-success {
                background: linear-gradient(135deg, #10b981, #059669);
            }

            .toast-info {
                background: linear-gradient(135deg, #3b82f6, #2563eb);
            }

            .toast-error {
                background: linear-gradient(135deg, #ef4444, #dc2626);
            }

            /* Heart Particles Animation */
            @keyframes heartParticle {
                0% {
                    transform: translate(0, 0) scale(1);
                    opacity: 1;
                }

                100% {
                    transform: translate(var(--dx), var(--dy)) scale(0);
                    opacity: 0;
                }
            }

            /* Modal Animations */
            @keyframes modalFadeIn {
                from {
                    opacity: 0;
                }

                to {
                    opacity: 1;
                }
            }

            @keyframes modalSlideUp {
                from {
                    transform: translateY(30px);
                    opacity: 0;
                }

                to {
                    transform: translateY(0);
                    opacity: 1;
                }
            }

            /* Mobile Responsive for Actions */
            @media (max-width: 768px) {
                .card-actions {
                    flex-direction: row;
                    justify-content: flex-end;
                    align-items: center;
                }

                .action-btn {
                    min-width: 45px;
                    padding: 0.375rem;
                }

                .action-btn svg {
                    width: 1rem;
                    height: 1rem;
                }

                .action-count {
                    font-size: 0.625rem;
                }

                .share-options {
                    grid-template-columns: 1fr;
                }

                .toast-container {
                    top: 1rem;
                    right: 1rem;
                    left: 1rem;
                }

                .toast {
                    min-width: unset;
                    width: 100%;
                }
            }

            @media (max-width: 480px) {
                .post-hero {
                    padding: 2rem 0.75rem;
                }

                .post-hero-title {
                    font-size: 2rem;
                }

                .filter-section {
                    margin-left: -1rem;
                    margin-right: -1rem;
                    border-radius: 0;
                }

                .filter-buttons {
                    gap: 0.5rem;
                }

                .filter-btn {
                    padding: 0.625rem 1rem;
                    font-size: 0.8rem;
                }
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

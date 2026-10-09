<x-filament-panels::page class="show-post-page-full-width">
    <div class="show-post-wrapper">
        @if ($post)
            <!-- Hero Section -->
            <section class="post-hero-detail">
                <div class="hero-overlay"></div>
                @if ($post->image)
                    <img src="{{ \App\Support\MediaStorage::url($post->image) }}" alt="{{ $post->postTranslation->title ?? '' }}"
                        class="hero-background-image">
                @else
                    <div class="hero-background-gradient"></div>
                @endif

                <div class="hero-content">
                    <div class="hero-breadcrumb">
                        <a wire:navigate href="{{ $post->type_id === \App\Models\Type::WRITTEN_WORK ? \App\Filament\PersUser\Pages\WriteWork::getUrl() : \App\Filament\PersUser\Pages\Post::getUrl() }}"
                            class="breadcrumb-link">{{ $post->type_id === \App\Models\Type::WRITTEN_WORK ? __('Written Works') : __('Posts') }}</a>
                        <svg class="breadcrumb-separator" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7">
                            </path>
                        </svg>
                        <span
                            class="breadcrumb-current">{{ app()->getLocale() === 'id' ? $post->category->name : $post->category->name_en ?? $post->category->name }}</span>
                    </div>

                    <div class="hero-meta">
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
                            class="hero-type-badge {{ $isNews ? 'news' : ($isAnnouncement ? 'announcement' : 'default') }}">
                            {{ $typeName }}
                        </span>
                        <time class="hero-date">{{ $this->getFormattedDate() }}</time>
                        <span class="hero-reading-time">{{ $this->getReadingTime() }} {{ __('read') }}</span>
                    </div>

                    <h1 class="hero-title" lang="{{ $post->postTranslation->language_id === \App\Models\Language::ID ? 'id' : 'en' }}">{{ $post->postTranslation->title ?? '' }}</h1>
                    @if ($post->postTranslation->language_id !== \App\Support\PublicPosts::languageIds()[0])
                        <p class="text-sm">{{ __('public_data.fallback_content', ['language' => $post->postTranslation->language_id === \App\Models\Language::ID ? 'Bahasa Indonesia' : 'English']) }}</p>
                    @endif

                    <div class="hero-author">
                        <div class="author-avatar">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                        <div class="author-info">
                            <span class="author-name">{{ $this->getAuthorName() }}</span>
                            <span class="author-role">{{ __('Author') }}</span>
                        </div>
                    </div>

                    <!-- Social Share Buttons -->
                    <div class="hero-social-share">
                        <button class="social-share-btn love-btn" onclick="toggleLove(this)"
                            title="{{ __('Like this post') }}">
                            <svg class="heart-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                </path>
                            </svg>
                            <span class="btn-count">24</span>
                        </button>
                        <button class="social-share-btn share-btn" onclick="sharePost(this)"
                            title="{{ __('Share this post') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z">
                                </path>
                            </svg>
                            <span class="btn-count">12</span>
                        </button>
                        <button class="social-share-btn bookmark-btn" onclick="toggleBookmark(this)"
                            title="{{ __('Bookmark this post') }}">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </section>

            <!-- Main Content -->
            <section class="post-detail-content">
                <div class="content-container">
                    <!-- Main Article -->
                    <article class="main-article">
                        <div class="wrapper-article">
                            <div class="article-content" lang="{{ $post->postTranslation->language_id === \App\Models\Language::ID ? 'id' : 'en' }}">
                                {!! $post->postTranslation?->safe_content ?? '' !!}
                            </div>

                            <!-- Tags Section -->
                            <div class="article-tags">
                                <h4 class="tags-title">{{ __('Categories & Tags') }}</h4>
                                <div class="tags-list">
                                    <span class="tag category-tag">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
                                            </path>
                                        </svg>
                                        {{ app()->getLocale() === 'id' ? $post->category->name : $post->category->name_en ?? $post->category->name }}
                                    </span>
                                    <span class="tag type-tag">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                            </path>
                                        </svg>
                                        {{ $typeName }}
                                    </span>
                                </div>
                            </div>

                            <!-- Article Actions -->
                            <div class="article-actions">
                                <div class="action-stats">
                                    <div class="stat-item">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                            </path>
                                        </svg>
                                        <span class="stat-number">1,234</span>
                                        <span class="stat-label">{{ __('Views') }}</span>
                                    </div>
                                    <div class="stat-item">
                                        <svg class="heart-icon" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                            </path>
                                        </svg>
                                        <span class="stat-number">24</span>
                                        <span class="stat-label">{{ __('Likes') }}</span>
                                    </div>
                                    <div class="stat-item">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z">
                                            </path>
                                        </svg>
                                        <span class="stat-number">12</span>
                                        <span class="stat-label">{{ __('Shares') }}</span>
                                    </div>
                                </div>

                                <div class="action-buttons">
                                    <button class="action-button primary-btn" onclick="toggleLove(this)">
                                        <svg class="heart-icon" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                                            </path>
                                        </svg>
                                        {{ __('Like Article') }}
                                    </button>
                                    <button class="action-button secondary-btn" onclick="sharePost(this)">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z">
                                            </path>
                                        </svg>
                                        {{ __('Share Article') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>

                    <!-- Sidebar -->
                    <aside class="content-sidebar">
                        <!-- Ad Space 1 -->
                        <div class="sidebar-widget ad-widget">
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
                                    <p>{{ __('Premium Ad Space') }}</p>
                                    <span class="ad-size">300x250</span>
                                </div>
                            </div>
                        </div>

                        <!-- Related Posts -->
                        @if ($relatedPosts && $relatedPosts->count() > 0)
                            <div class="sidebar-widget related-posts-widget">
                                <h3 class="widget-title">{{ __('Related Articles') }}</h3>
                                <div class="related-posts-list">
                                    @foreach ($relatedPosts as $relatedPost)
                                        <article class="related-post-item">
                                            <div class="related-post-image">
                                                @if ($relatedPost->image)
                                                    <img src="{{ \App\Support\MediaStorage::url($relatedPost->image) }}"
                                                        alt="{{ $relatedPost->postTranslation->title ?? '' }}">
                                                @else
                                                    <div class="related-post-placeholder"></div>
                                                @endif
                                            </div>
                                            <div class="related-post-content">
                                                <h4 class="related-post-title">
                                                    <a
                                                        href="{{ url('/admin/pers-user/post/' . $relatedPost->slug) }}">
                                                        {{ Str::limit($relatedPost->postTranslation->title ?? '', 60) }}
                                                    </a>
                                                </h4>
                                                <time
                                                    class="related-post-date">{{ $relatedPost->published_at->format('M d, Y') }}</time>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Ad Space 2 -->
                        <div class="sidebar-widget ad-widget">
                            <div class="ad-header">
                                <span class="ad-label">{{ __('Advertisement') }}</span>
                            </div>
                            <div class="ad-content">
                                <div class="ad-placeholder vertical">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p>{{ __('Vertical Banner') }}</p>
                                    <span class="ad-size">300x600</span>
                                </div>
                            </div>
                        </div>

                        <!-- Random Posts -->
                        @if ($randomPosts && $randomPosts->count() > 0)
                            <div class="sidebar-widget popular-posts-widget">
                                <h3 class="widget-title">{{ __('You Might Also Like') }}</h3>
                                <div class="popular-posts-list">
                                    @foreach ($randomPosts as $index => $randomPost)
                                        <article class="popular-post-item">
                                            <span
                                                class="post-number">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                            <div class="popular-post-content">
                                                <h4 class="popular-post-title">
                                                    <a href="{{ url('/admin/pers-user/post/' . $randomPost->slug) }}">
                                                        {{ Str::limit($randomPost->postTranslation->title ?? '', 70) }}
                                                    </a>
                                                </h4>
                                                <div class="popular-post-meta">
                                                    <time>{{ $randomPost->published_at->format('M d') }}</time>
                                                    <span class="separator">•</span>
                                                    <span>{{ str_word_count(strip_tags($randomPost->postTranslation->content ?? '')) < 200 ? '2' : '5' }}
                                                        min read</span>
                                                </div>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <!-- Newsletter -->
                        <div class="sidebar-widget newsletter-widget">
                            <div class="newsletter-icon">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                    </path>
                                </svg>
                            </div>
                            <h3 class="widget-title">{{ __('Stay in the Loop') }}</h3>
                            <p class="widget-desc">
                                {{ __('Get the latest articles and updates delivered directly to your inbox.') }}</p>
                            <form class="newsletter-form">
                                <input type="email" placeholder="{{ __('Your email address') }}"
                                    class="newsletter-input">
                                <button type="submit" class="newsletter-btn">{{ __('Subscribe Now') }}</button>
                            </form>
                            <span
                                class="newsletter-privacy">{{ __('We respect your privacy. Unsubscribe at any time.') }}</span>
                        </div>
                    </aside>
                </div>
            </section>

            <!-- Related Posts Section (Full Width) -->
            @if ($relatedPosts && $relatedPosts->count() > 0)
                <section class="related-posts-section">
                    <div class="section-container">
                        <div class="section-header">
                            <h2 class="section-title">{{ __('More from this category') }}</h2>
                            <p class="section-subtitle">{{ __('Discover more articles in') }}
                                {{ app()->getLocale() === 'id' ? $post->category->name : $post->category->name_en ?? $post->category->name }}
                            </p>
                        </div>

                        <div class="related-posts-grid">
                            @foreach ($relatedPosts as $relatedPost)
                                <article class="related-post-card">
                                    <div class="card-image-wrapper">
                                        @if ($relatedPost->image)
                                            <img src="{{ \App\Support\MediaStorage::url($relatedPost->image) }}"
                                                alt="{{ $relatedPost->postTranslation->title ?? '' }}"
                                                class="card-image" loading="lazy">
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
                                    </div>

                                    <div class="card-content">
                                        @php
                                            $relatedTypeName =
                                                app()->getLocale() === 'id'
                                                    ? $relatedPost->type->name
                                                    : $relatedPost->type->name_en ?? $relatedPost->type->name;
                                            $relatedIsNews =
                                                str_contains(strtolower($relatedTypeName), 'news') ||
                                                str_contains(strtolower($relatedTypeName), 'berita');
                                            $relatedIsAnnouncement =
                                                str_contains(strtolower($relatedTypeName), 'announcement') ||
                                                str_contains(strtolower($relatedTypeName), 'pengumuman');
                                        @endphp
                                        <span
                                            class="post-badge {{ $relatedIsNews ? 'news' : ($relatedIsAnnouncement ? 'announcement' : 'default') }}">
                                            {{ $relatedTypeName }}
                                        </span>

                                        <div class="card-meta">
                                            <time
                                                class="post-date">{{ $relatedPost->published_at->format('M d, Y') }}</time>
                                            <span
                                                class="read-time">{{ str_word_count(strip_tags($relatedPost->postTranslation->content ?? '')) < 200 ? '2' : '5' }}
                                                min read</span>
                                        </div>

                                        <h3 class="card-title">
                                            <a href="{{ url('/admin/pers-user/post/' . $relatedPost->slug) }}">
                                                {{ $relatedPost->postTranslation->title ?? '' }}
                                            </a>
                                        </h3>

                                        <p class="card-excerpt">
                                            {{ Str::limit(strip_tags($relatedPost->postTranslation->content ?? ''), 100) }}
                                        </p>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="section-footer">
                            <a href="{{ url('/admin/pers-user/post') }}" class="view-all-btn">
                                {{ __('View All Articles') }}
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </section>
            @endif
        @else
            <!-- 404 Post Not Found -->
            <section class="post-not-found">
                <div class="not-found-content">
                    <div class="not-found-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                            </path>
                        </svg>
                    </div>
                    <h1 class="not-found-title">{{ __('Post Not Found') }}</h1>
                    <p class="not-found-text">
                        {{ __('The article you\'re looking for might have been moved, deleted, or doesn\'t exist.') }}
                    </p>
                    <a href="{{ url('/admin/pers-user/post') }}" class="not-found-btn">
                        {{ __('Back to Articles') }}
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </a>
                </div>
            </section>
        @endif
    </div>

    @push('styles')
        <style>
            /* Reset and base styles */
            .show-post-page-full-width {
                padding: 0 !important;
                margin: 0 !important;
            }

            .show-post-page-full-width>div {
                max-width: none !important;
                padding: 0 !important;
                margin: 0 !important;
            }

            .show-post-wrapper {
                min-height: 100vh;
                background: #ffffff;
                padding: 0;
                margin: 0;
                width: 100vw;
                margin-left: calc(-50vw + 50%);
                margin-right: calc(-50vw + 50%);
                font-family: "Inter", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            }

            /* Hero Section */
            .post-hero-detail {
                position: relative;
                min-height: 70vh;
                display: flex;
                align-items: center;
                overflow: hidden;
                color: white;
                background: linear-gradient(135deg, #2f4d65 0%, #1a2f3d 100%);
            }

            .hero-overlay {
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(26, 47, 61, 0.7);
                z-index: 2;
            }

            .hero-background-image {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                object-fit: cover;
                z-index: 1;
            }

            .hero-background-gradient {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, #2f4d65 0%, #1a2f3d 100%);
                z-index: 1;
            }

            .hero-content {
                position: relative;
                z-index: 3;
                max-width: 1200px;
                margin: 0 auto;
                padding: 4rem 2rem;
                width: 100%;
            }

            .hero-breadcrumb {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                margin-bottom: 2rem;
                font-size: 0.875rem;
                opacity: 0.9;
            }

            .breadcrumb-link {
                color: #f0f4f8;
                text-decoration: none;
                transition: all 0.3s ease;
            }

            .breadcrumb-link:hover {
                color: white;
                text-decoration: underline;
            }

            .breadcrumb-separator {
                width: 1rem;
                height: 1rem;
                opacity: 0.6;
            }

            .breadcrumb-current {
                color: white;
                font-weight: 600;
            }

            .hero-meta {
                display: flex;
                align-items: center;
                gap: 1rem;
                margin-bottom: 2rem;
                flex-wrap: wrap;
            }

            .hero-type-badge {
                padding: 0.5rem 1rem;
                border-radius: 20px;
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.3);
            }

            .hero-type-badge.news {
                background: rgba(34, 197, 94, 0.9);
                color: white;
            }

            .hero-type-badge.announcement {
                background: rgba(249, 115, 22, 0.9);
                color: white;
            }

            .hero-type-badge.default {
                background: rgba(107, 114, 128, 0.9);
                color: white;
            }

            .hero-date,
            .hero-reading-time {
                color: #f0f4f8;
                font-size: 0.875rem;
                font-weight: 500;
            }

            .hero-reading-time:before {
                content: '•';
                margin-right: 0.5rem;
                opacity: 0.6;
            }

            .hero-title {
                font-size: 3.5rem;
                font-weight: 900;
                line-height: 1.1;
                margin-bottom: 2rem;
                color: white;
                font-family: "Inter", sans-serif;
                text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
            }

            .hero-author {
                display: flex;
                align-items: center;
                gap: 1rem;
                margin-bottom: 2rem;
            }

            .author-avatar {
                width: 3rem;
                height: 3rem;
                border-radius: 50%;
                background: rgba(255, 255, 255, 0.2);
                display: flex;
                align-items: center;
                justify-content: center;
                backdrop-filter: blur(10px);
                border: 2px solid rgba(255, 255, 255, 0.3);
            }

            .author-avatar svg {
                width: 1.5rem;
                height: 1.5rem;
                color: white;
            }

            .author-name {
                font-weight: 700;
                color: white;
                font-size: 1.1rem;
            }

            .author-role {
                color: #f0f4f8;
                font-size: 0.875rem;
                opacity: 0.8;
            }

            .hero-social-share {
                display: flex;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .social-share-btn {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.75rem 1.5rem;
                background: rgba(255, 255, 255, 0.1);
                backdrop-filter: blur(10px);
                border: 2px solid rgba(255, 255, 255, 0.2);
                border-radius: 12px;
                color: white;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                text-decoration: none;
            }

            .social-share-btn:hover {
                background: rgba(255, 255, 255, 0.2);
                border-color: rgba(255, 255, 255, 0.4);
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
            }

            .social-share-btn svg {
                width: 1.25rem;
                height: 1.25rem;
            }

            .btn-count {
                font-size: 0.875rem;
                font-weight: 700;
            }

            .love-btn.loved {
                background: rgba(239, 68, 68, 0.2);
                border-color: rgba(239, 68, 68, 0.4);
                color: #fecaca;
            }

            .love-btn.loved .heart-icon {
                fill: currentColor;
            }

            .bookmark-btn.bookmarked {
                background: rgba(59, 130, 246, 0.2);
                border-color: rgba(59, 130, 246, 0.4);
                color: #bfdbfe;
            }

            .bookmark-btn.bookmarked svg {
                fill: currentColor;
            }

            /* Content Section */
            .post-detail-content {
                padding: 4rem 0;
                background: linear-gradient(135deg, #f9f8fd 0%, #ffffff 100%);
            }

            .content-container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 2rem;
                display: grid;
                grid-template-columns: 1fr 350px;
                gap: 4rem;
            }

            /* Main Article */
            .wrapper-article {
                background: white;
                border-radius: 24px;
                padding: 3rem;
                box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.1);
                border: 1px solid #f1f5f9;
            }

            .article-content {
                line-height: 1.8;
                color: #374151;
                font-size: 1.125rem;
                margin-bottom: 3rem;
            }

            .article-content h1,
            .article-content h2,
            .article-content h3 {
                color: #1f2937;
                font-weight: 800;
                margin: 2rem 0 1rem;
                font-family: "Inter", sans-serif;
            }

            .article-content h1 {
                font-size: 2.25rem;
                line-height: 1.2;
            }

            .article-content h2 {
                font-size: 1.875rem;
                line-height: 1.3;
            }

            .article-content h3 {
                font-size: 1.5rem;
                line-height: 1.4;
            }

            .article-content p {
                margin-bottom: 1.5rem;
            }

            .article-content img {
                max-width: 100%;
                height: auto;
                border-radius: 12px;
                margin: 2rem 0;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            }

            .article-content ul,
            .article-content ol {
                margin: 1.5rem 0;
                padding-left: 2rem;
            }

            .article-content li {
                margin-bottom: 0.75rem;
            }

            .article-content blockquote {
                margin: 2rem 0;
                padding: 1.5rem 2rem;
                background: #f8fafc;
                border-left: 4px solid #2f4d65;
                border-radius: 0 12px 12px 0;
                font-style: italic;
                color: #4b5563;
            }

            .article-content code {
                background: #f1f5f9;
                padding: 0.25rem 0.5rem;
                border-radius: 6px;
                font-size: 0.875rem;
                color: #1f2937;
            }

            .article-content pre {
                background: #1f2937;
                color: #f9fafb;
                padding: 1.5rem;
                border-radius: 12px;
                overflow-x: auto;
                margin: 2rem 0;
            }

            /* Article Tags */
            .article-tags {
                border-top: 1px solid #e5e7eb;
                padding-top: 2rem;
                margin-bottom: 2rem;
            }

            .tags-title {
                font-size: 1.125rem;
                font-weight: 700;
                color: #1f2937;
                margin-bottom: 1rem;
                font-family: "Inter", sans-serif;
            }

            .tags-list {
                display: flex;
                flex-wrap: wrap;
                gap: 0.75rem;
            }

            .tag {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.5rem 1rem;
                background: #f8fafc;
                border: 1px solid #e5e7eb;
                border-radius: 20px;
                color: #4b5563;
                font-size: 0.875rem;
                font-weight: 600;
                transition: all 0.3s ease;
            }

            .tag svg {
                width: 1rem;
                height: 1rem;
            }

            .category-tag {
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                color: white;
                border-color: #2f4d65;
                box-shadow: 2px 2px 2px 0px rgba(47, 77, 101, 0.5);
            }

            .category-tag:hover {
                background: linear-gradient(135deg, #4b6e85, #2a3f4e);
                box-shadow: 0 0 0 0 rgba(47, 77, 101, 0);
            }

            .type-tag {
                background: linear-gradient(135deg, #059669, #047857);
                color: white;
                border-color: #059669;
                box-shadow: 2px 2px 2px 0px rgba(5, 150, 105, 0.5);
            }

            .type-tag:hover {
                background: linear-gradient(135deg, #20c697, #0f9f76);
                box-shadow: 0 0 0 0 rgba(5, 150, 105, 0);
            }

            /* Article Actions */
            .article-actions {
                border-top: 1px solid #e5e7eb;
                padding-top: 2rem;
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 2rem;
            }

            .action-stats {
                display: flex;
                gap: 2rem;
                flex-wrap: wrap;
            }

            .stat-item {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0.5rem;
                text-align: center;
            }

            .stat-item svg {
                width: 1.5rem;
                height: 1.5rem;
                color: #6b7280;
            }

            .stat-number {
                font-size: 1.25rem;
                font-weight: 800;
                color: #1f2937;
            }

            .stat-label {
                font-size: 0.875rem;
                color: #6b7280;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                font-weight: 600;
            }

            .action-buttons {
                display: flex;
                gap: 1rem;
                flex-wrap: wrap;
            }

            .action-button {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                padding: 0.875rem 1.5rem;
                border-radius: 12px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
                border: none;
                font-size: 0.875rem;
                text-transform: uppercase;
                letter-spacing: 0.05em;
            }

            .primary-btn {
                background: linear-gradient(135deg, #ef4444, #dc2626);
                color: white;
                box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.2);
            }

            .primary-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(239, 68, 68, 0.4);
            }

            .primary-btn.loved .heart-icon {
                fill: currentColor;
            }

            .secondary-btn {
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                color: white;
                box-shadow: 0 4px 6px -1px rgba(47, 77, 101, 0.2);
            }

            .secondary-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(47, 77, 101, 0.4);
            }

            .action-button svg {
                width: 1.25rem;
                height: 1.25rem;
            }

            /* Sidebar */
            .content-sidebar {
                display: flex;
                flex-direction: column;
                gap: 2rem;
                position: sticky;
                top: 2rem;
                height: fit-content;
            }

            .sidebar-widget {
                background: white;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                border: 1px solid #f1f5f9;
                transition: all 0.3s ease;
            }

            .sidebar-widget:hover {
                transform: translateY(-2px);
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);
            }

            .widget-title {
                font-size: 1.25rem;
                font-weight: 800;
                color: #1f2937;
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

            /* Ad Widgets */
            .ad-widget .ad-header {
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
                margin-bottom: 0.5rem;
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

            /* Related Posts Widget */
            .related-posts-widget {
                padding: 1.5rem;
            }

            .related-posts-list {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }

            .related-post-item {
                display: flex;
                gap: 1rem;
                padding: 1rem;
                border-radius: 12px;
                transition: all 0.3s ease;
                border: 1px solid transparent;
            }

            .related-post-item:hover {
                background: #f8fafc;
                border-color: #e5e7eb;
                transform: translateX(4px);
            }

            .related-post-image {
                width: 80px;
                height: 80px;
                border-radius: 12px;
                overflow: hidden;
                flex-shrink: 0;
            }

            .related-post-image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .related-post-placeholder {
                width: 100%;
                height: 100%;
                background: linear-gradient(135deg, #f9f8fd, #f0f4f8);
            }

            .related-post-content {
                flex: 1;
                display: flex;
                flex-direction: column;
                justify-content: center;
            }

            .related-post-title {
                font-size: 0.875rem;
                font-weight: 600;
                line-height: 1.4;
                margin-bottom: 0.5rem;
            }

            .related-post-title a {
                color: #1f2937;
                text-decoration: none;
                transition: color 0.3s ease;
            }

            .related-post-title a:hover {
                color: #2f4d65;
            }

            .related-post-date {
                font-size: 0.75rem;
                color: #6b7280;
                font-weight: 500;
            }

            /* Popular Posts Widget */
            .popular-posts-widget {
                padding: 1.5rem;
            }

            .popular-posts-list {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }

            .popular-post-item {
                display: flex;
                gap: 1rem;
                padding: 1rem;
                border-radius: 12px;
                transition: all 0.3s ease;
                align-items: flex-start;
            }

            .popular-post-item:hover {
                background: #f8fafc;
                transform: translateX(4px);
            }

            .post-number {
                font-size: 1.25rem;
                font-weight: 900;
                color: #2f4d65;
                width: 2rem;
                text-align: center;
                flex-shrink: 0;
                font-family: "Inter", sans-serif;
            }

            .popular-post-content {
                flex: 1;
            }

            .popular-post-title {
                font-size: 0.875rem;
                font-weight: 600;
                line-height: 1.4;
                margin-bottom: 0.5rem;
            }

            .popular-post-title a {
                color: #1f2937;
                text-decoration: none;
                transition: color 0.3s ease;
            }

            .popular-post-title a:hover {
                color: #2f4d65;
            }

            .popular-post-meta {
                display: flex;
                align-items: center;
                gap: 0.5rem;
                font-size: 0.75rem;
                color: #6b7280;
            }

            .separator {
                opacity: 0.6;
            }

            /* Newsletter Widget */
            .newsletter-widget {
                padding: 2rem 1.5rem;
                text-align: center;
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                color: white;
                position: relative;
                overflow: hidden;
            }

            .newsletter-widget:before {
                content: '';
                position: absolute;
                top: -50%;
                right: -50%;
                width: 100%;
                height: 100%;
                background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
                pointer-events: none;
            }

            .newsletter-icon {
                width: 4rem;
                height: 4rem;
                background: rgba(255, 255, 255, 0.1);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1.5rem;
                backdrop-filter: blur(10px);
            }

            .newsletter-icon svg {
                width: 2rem;
                height: 2rem;
                color: white;
            }

            .newsletter-widget .widget-title {
                color: white;
                margin-bottom: 1rem;
            }

            .newsletter-widget .widget-title:before {
                background: rgba(255, 255, 255, 0.3);
            }

            .widget-desc {
                color: rgba(255, 255, 255, 0.9);
                margin-bottom: 1.5rem;
                line-height: 1.6;
            }

            .newsletter-form {
                display: flex;
                flex-direction: column;
                gap: 1rem;
                position: relative;
                z-index: 2;
            }

            .newsletter-input {
                width: 100%;
                padding: 0.875rem 1rem;
                border: 2px solid rgba(255, 255, 255, 0.2);
                border-radius: 12px;
                background: rgba(255, 255, 255, 0.1);
                color: white;
                font-size: 0.875rem;
                backdrop-filter: blur(10px);
                transition: all 0.3s ease;
            }

            .newsletter-input::placeholder {
                color: rgba(255, 255, 255, 0.7);
            }

            .newsletter-input:focus {
                outline: none;
                border-color: rgba(255, 255, 255, 0.5);
                background: rgba(255, 255, 255, 0.15);
            }

            .newsletter-btn {
                padding: 0.875rem 1rem;
                background: rgba(255, 255, 255, 0.2);
                backdrop-filter: blur(10px);
                color: white;
                border: 2px solid rgba(255, 255, 255, 0.3);
                border-radius: 12px;
                font-weight: 700;
                cursor: pointer;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                font-size: 0.875rem;
            }

            .newsletter-btn:hover {
                background: rgba(255, 255, 255, 0.3);
                border-color: rgba(255, 255, 255, 0.5);
                transform: translateY(-2px);
            }

            .newsletter-privacy {
                font-size: 0.75rem;
                color: rgba(255, 255, 255, 0.7);
                margin-top: 1rem;
                line-height: 1.4;
            }

            /* Related Posts Section (Full Width) */
            .related-posts-section {
                background: linear-gradient(135deg, #f9f8fd 0%, #f0f4f8 100%);
                padding: 4rem 0;
            }

            .section-container {
                max-width: 1200px;
                margin: 0 auto;
                padding: 0 2rem;
            }

            .section-header {
                text-align: center;
                margin-bottom: 3rem;
            }

            .section-title {
                font-size: 2.5rem;
                font-weight: 900;
                color: #1f2937;
                margin-bottom: 1rem;
                font-family: "Inter", sans-serif;
            }

            .section-subtitle {
                color: #6b7280;
                font-size: 1.125rem;
                line-height: 1.6;
            }

            .related-posts-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
                gap: 2rem;
                margin-bottom: 3rem;
            }

            .related-post-card {
                background: white;
                border-radius: 20px;
                overflow: hidden;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
                border: 1px solid #f1f5f9;
                transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }

            .related-post-card:hover {
                transform: translateY(-8px) scale(1.02);
                box-shadow: 0 20px 40px -5px rgba(0, 0, 0, 0.15);
                border-color: #2f4d65;
            }

            .related-post-card .card-image-wrapper {
                position: relative;
                height: 200px;
                overflow: hidden;
                background: linear-gradient(135deg, #f9f8fd 0%, #f0f4f8 100%);
            }

            .related-post-card .card-image {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.4s ease;
            }

            .related-post-card:hover .card-image {
                transform: scale(1.1) rotate(1deg);
            }

            .related-post-card .image-placeholder {
                display: flex;
                align-items: center;
                justify-content: center;
                height: 100%;
                background: linear-gradient(135deg, #f9f8fd 0%, #f0f4f8 100%);
            }

            .related-post-card .placeholder-icon {
                padding: 2rem;
                background: rgba(107, 114, 128, 0.1);
                border-radius: 50%;
                backdrop-filter: blur(10px);
            }

            .related-post-card .placeholder-icon svg {
                width: 3rem;
                height: 3rem;
                color: #6b7280;
            }

            .related-post-card .card-content {
                padding: 1.5rem;
            }

            .related-post-card .post-badge {
                padding: 0.5rem 1rem;
                border-radius: 20px;
                font-size: 0.75rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                margin-bottom: 1rem;
                display: inline-block;
            }

            .related-post-card .post-badge.news {
                background: rgba(34, 197, 94, 0.1);
                color: #047857;
                border: 1px solid rgba(34, 197, 94, 0.2);
            }

            .related-post-card .post-badge.announcement {
                background: rgba(249, 115, 22, 0.1);
                color: #ea580c;
                border: 1px solid rgba(249, 115, 22, 0.2);
            }

            .related-post-card .post-badge.default {
                background: rgba(107, 114, 128, 0.1);
                color: #374151;
                border: 1px solid rgba(107, 114, 128, 0.2);
            }

            .related-post-card .card-meta {
                display: flex;
                align-items: center;
                gap: 1rem;
                margin-bottom: 1rem;
                font-size: 0.875rem;
                color: #6b7280;
                flex-wrap: wrap;
            }

            .related-post-card .post-date {
                font-weight: 600;
                color: #2f4d65;
            }

            .related-post-card .read-time {
                display: flex;
                align-items: center;
                gap: 0.25rem;
            }

            .related-post-card .read-time:before {
                content: '•';
                color: #d1d5db;
            }

            .related-post-card .card-title {
                font-size: 1.25rem;
                font-weight: 700;
                color: #1f2937;
                margin-bottom: 0.75rem;
                line-height: 1.3;
                font-family: "Inter", sans-serif;
            }

            .related-post-card .card-title a {
                color: inherit;
                text-decoration: none;
                transition: color 0.3s ease;
            }

            .related-post-card .card-title a:hover {
                color: #2f4d65;
            }

            .related-post-card .card-excerpt {
                color: #6b7280;
                line-height: 1.6;
            }

            .section-footer {
                text-align: center;
            }

            .view-all-btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 1rem 2rem;
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                color: white;
                text-decoration: none;
                border-radius: 12px;
                font-weight: 700;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                box-shadow: 0 4px 6px -1px rgba(47, 77, 101, 0.2);
            }

            .view-all-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(47, 77, 101, 0.4);
            }

            .view-all-btn svg {
                width: 1.25rem;
                height: 1.25rem;
                transition: transform 0.3s ease;
            }

            .view-all-btn:hover svg {
                transform: translateX(4px);
            }

            /* Post Not Found */
            .post-not-found {
                min-height: 60vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 4rem 2rem;
                background: linear-gradient(135deg, #f9f8fd 0%, #ffffff 100%);
            }

            .not-found-content {
                text-align: center;
                max-width: 500px;
            }

            .not-found-icon {
                width: 6rem;
                height: 6rem;
                background: linear-gradient(135deg, #f9f8fd, #f0f4f8);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 2rem;
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            }

            .not-found-icon svg {
                width: 3rem;
                height: 3rem;
                color: #6b7280;
            }

            .not-found-title {
                font-size: 2rem;
                font-weight: 900;
                color: #1f2937;
                margin-bottom: 1rem;
                font-family: "Inter", sans-serif;
            }

            .not-found-text {
                color: #6b7280;
                margin-bottom: 2rem;
                line-height: 1.6;
                font-size: 1.125rem;
            }

            .not-found-btn {
                display: inline-flex;
                align-items: center;
                gap: 0.5rem;
                padding: 1rem 2rem;
                background: linear-gradient(135deg, #2f4d65, #1a2f3d);
                color: white;
                text-decoration: none;
                border-radius: 12px;
                font-weight: 700;
                transition: all 0.3s ease;
                text-transform: uppercase;
                letter-spacing: 0.05em;
                box-shadow: 0 4px 6px -1px rgba(47, 77, 101, 0.2);
            }

            .not-found-btn:hover {
                transform: translateY(-2px);
                box-shadow: 0 8px 20px rgba(47, 77, 101, 0.4);
            }

            .not-found-btn svg {
                width: 1.25rem;
                height: 1.25rem;
                transition: transform 0.3s ease;
            }

            .not-found-btn:hover svg {
                transform: translateX(-4px);
            }

            /* Responsive Design */
            @media (max-width: 1024px) {
                .content-container {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                }

                .content-sidebar {
                    position: static;
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                    gap: 2rem;
                }

                .related-posts-grid {
                    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                }
            }

            @media (max-width: 768px) {
                .hero-content {
                    padding: 3rem 1rem;
                }

                .hero-title {
                    font-size: 2.5rem;
                }

                .hero-meta {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 0.5rem;
                }

                .hero-social-share {
                    flex-direction: column;
                    align-items: stretch;
                }

                .social-share-btn {
                    justify-content: center;
                }

                .main-article {
                    padding: 2rem 1.5rem;
                    border-radius: 16px;
                }

                .article-content {
                    font-size: 1rem;
                }

                .article-actions {
                    flex-direction: column;
                    align-items: stretch;
                    gap: 1.5rem;
                }

                .action-stats {
                    justify-content: center;
                }

                .action-buttons {
                    flex-direction: column;
                }

                .action-button {
                    justify-content: center;
                }

                .section-title {
                    font-size: 2rem;
                }

                .content-sidebar {
                    grid-template-columns: 1fr;
                }

                .related-posts-grid {
                    grid-template-columns: 1fr;
                }
            }

            @media (max-width: 480px) {
                .hero-content {
                    padding: 2rem 0.75rem;
                }

                .hero-title {
                    font-size: 2rem;
                }

                .main-article {
                    padding: 1.5rem 1rem;
                    margin: 0 -1rem;
                    border-radius: 0;
                }

                .post-detail-content {
                    padding: 2rem 0;
                }

                .content-container {
                    padding: 0 1rem;
                }

                .section-container {
                    padding: 0 1rem;
                }

                .section-title {
                    font-size: 1.75rem;
                }

                .tags-list {
                    gap: 0.5rem;
                }

                .tag {
                    font-size: 0.75rem;
                    padding: 0.375rem 0.75rem;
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

            @keyframes slideInRight {
                from {
                    opacity: 0;
                    transform: translateX(30px);
                }

                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }

            .main-article {
                animation: fadeInUp 0.6s ease-out;
            }

            .content-sidebar {
                animation: slideInRight 0.6s ease-out 0.2s both;
            }

            .related-post-card {
                animation: fadeInUp 0.6s ease-out both;
            }

            .related-post-card:nth-child(2) {
                animation-delay: 0.1s;
            }

            .related-post-card:nth-child(3) {
                animation-delay: 0.2s;
            }

            /* Love and Share Functionality Styles */
            .loved .heart-icon {
                fill: currentColor !important;
                animation: heartBeat 0.6s ease-in-out;
            }

            .bookmarked svg {
                fill: currentColor !important;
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

            /* Toast and Modal Styles from post-new page */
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

            /* Share Modal */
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
                border-bottom: 1px solid #e5e7eb;
            }

            .share-modal-header h3 {
                font-size: 1.25rem;
                font-weight: 700;
                color: #1f2937;
                margin: 0;
            }

            .share-modal-close {
                background: none;
                border: none;
                padding: 0.5rem;
                border-radius: 8px;
                cursor: pointer;
                color: #6b7280;
                transition: all 0.3s ease;
            }

            .share-modal-close:hover {
                background: #f3f4f6;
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
                border: 2px solid #e5e7eb;
                border-radius: 12px;
                text-decoration: none;
                color: #4b5563;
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

            @media (max-width: 768px) {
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
        </style>
    @endpush

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Smooth scroll for internal links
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

                // Reading progress indicator
                const progressBar = document.createElement('div');
                progressBar.className = 'reading-progress';
                progressBar.style.cssText = `
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 0%;
                    height: 4px;
                    background: linear-gradient(90deg, #2f4d65, #1a2f3d);
                    z-index: 9999;
                    transition: width 0.3s ease;
                `;
                document.body.appendChild(progressBar);

                // Update progress on scroll
                function updateProgress() {
                    const article = document.querySelector('.main-article');
                    if (!article) return;

                    const articleTop = article.offsetTop;
                    const articleHeight = article.offsetHeight;
                    const windowTop = window.pageYOffset;
                    const windowHeight = window.innerHeight;

                    const start = articleTop - windowHeight;
                    const end = articleTop + articleHeight;
                    const progress = Math.min(100, Math.max(0, (windowTop - start) / (end - start) * 100));

                    progressBar.style.width = progress + '%';
                }

                window.addEventListener('scroll', updateProgress);
                updateProgress();

                // Enhanced animations on scroll
                const observerOptions = {
                    threshold: 0.1,
                    rootMargin: '0px 0px -50px 0px'
                };

                const animateObserver = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.style.opacity = '1';
                            entry.target.style.transform = 'translateY(0)';
                        }
                    });
                }, observerOptions);

                // Observe elements for animation
                function observeElements() {
                    document.querySelectorAll('.sidebar-widget, .tag, .stat-item').forEach(element => {
                        if (!element.hasAttribute('data-observed')) {
                            element.style.opacity = '0';
                            element.style.transform = 'translateY(20px)';
                            element.style.transition = 'all 0.6s ease';
                            element.setAttribute('data-observed', 'true');
                            animateObserver.observe(element);
                        }
                    });
                }

                observeElements();

                // Copy code blocks functionality
                document.querySelectorAll('pre code').forEach(block => {
                    const button = document.createElement('button');
                    button.className = 'copy-code-btn';
                    button.innerHTML = `
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                            </path>
                        </svg>
                        Copy
                    `;
                    button.style.cssText = `
                        position: absolute;
                        top: 0.5rem;
                        right: 0.5rem;
                        display: flex;
                        align-items: center;
                        gap: 0.25rem;
                        padding: 0.5rem;
                        background: rgba(255, 255, 255, 0.1);
                        color: white;
                        border: 1px solid rgba(255, 255, 255, 0.2);
                        border-radius: 6px;
                        font-size: 0.75rem;
                        cursor: pointer;
                        opacity: 0;
                        transition: all 0.3s ease;
                    `;

                    const pre = block.closest('pre');
                    pre.style.position = 'relative';
                    pre.appendChild(button);

                    pre.addEventListener('mouseenter', () => {
                        button.style.opacity = '1';
                    });

                    pre.addEventListener('mouseleave', () => {
                        button.style.opacity = '0';
                    });

                    button.addEventListener('click', () => {
                        navigator.clipboard.writeText(block.textContent).then(() => {
                            button.innerHTML = `
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M5 13l4 4L19 7"></path>
                                </svg>
                                Copied!
                            `;
                            button.style.background = 'rgba(34, 197, 94, 0.8)';

                            setTimeout(() => {
                                button.innerHTML = `
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                    Copy
                                `;
                                button.style.background = 'rgba(255, 255, 255, 0.1)';
                            }, 2000);
                        });
                    });
                });

                // Auto-resize images
                document.querySelectorAll('.article-content img').forEach(img => {
                    img.addEventListener('click', function() {
                        const modal = document.createElement('div');
                        modal.className = 'image-modal';
                        modal.style.cssText = `
                            position: fixed;
                            top: 0;
                            left: 0;
                            width: 100%;
                            height: 100%;
                            background: rgba(0, 0, 0, 0.9);
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            z-index: 10000;
                            cursor: pointer;
                            animation: modalFadeIn 0.3s ease;
                        `;

                        const modalImg = document.createElement('img');
                        modalImg.src = this.src;
                        modalImg.style.cssText = `
                            max-width: 90%;
                            max-height: 90%;
                            object-fit: contain;
                            border-radius: 12px;
                            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
                        `;

                        modal.appendChild(modalImg);
                        document.body.appendChild(modal);

                        modal.addEventListener('click', () => {
                            modal.remove();
                        });

                        document.addEventListener('keydown', function escHandler(e) {
                            if (e.key === 'Escape') {
                                modal.remove();
                                document.removeEventListener('keydown', escHandler);
                            }
                        });
                    });

                    img.style.cursor = 'zoom-in';
                    img.title = 'Click to enlarge';
                });

                // Newsletter form handling
                const newsletterForm = document.querySelector('.newsletter-form');
                if (newsletterForm) {
                    newsletterForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        const email = this.querySelector('.newsletter-input').value;

                        if (email && email.includes('@')) {
                            showToast('{{ __('Thank you for subscribing!') }}', 'success');
                            this.querySelector('.newsletter-input').value = '';
                        } else {
                            showToast('{{ __('Please enter a valid email address') }}', 'error');
                        }
                    });
                }

                // Add CSS for new features
                const additionalStyles = document.createElement('style');
                additionalStyles.textContent = `
                    .copy-code-btn svg {
                        width: 1rem;
                        height: 1rem;
                    }
                    
                    .image-modal {
                        backdrop-filter: blur(5px);
                    }
                    
                    .reading-progress {
                        box-shadow: 0 2px 4px rgba(47, 77, 101, 0.3);
                    }
                `;
                document.head.appendChild(additionalStyles);
            });

            // Love functionality
            function toggleLove(button) {
                const countElements = document.querySelectorAll('.btn-count, .stat-number');
                const isLoved = button.classList.contains('loved');

                button.classList.toggle('loved');

                countElements.forEach(element => {
                    if (element.textContent.includes('24') || element.textContent.includes('1,234')) {
                        const currentCount = isLoved ?
                            parseInt(element.textContent) - 1 :
                            parseInt(element.textContent) + 1;
                        element.textContent = currentCount.toLocaleString();
                    }
                });

                if (!isLoved) {
                    createHeartParticles(button);
                    showToast('{{ __('Added to favorites') }}', 'success');
                } else {
                    showToast('{{ __('Removed from favorites') }}', 'info');
                }
            }

            // Bookmark functionality
            function toggleBookmark(button) {
                button.classList.toggle('bookmarked');

                if (button.classList.contains('bookmarked')) {
                    showToast('{{ __('Post bookmarked') }}', 'success');
                } else {
                    showToast('{{ __('Bookmark removed') }}', 'info');
                }
            }

            // Share functionality
            function sharePost(button) {
                const postTitle = document.querySelector('.hero-title')?.textContent || 'Post';
                const postUrl = window.location.href;
                const postExcerpt = document.querySelector('.article-content p')?.textContent?.substring(0, 100) + '...' || '';

                // Check if Web Share API is supported
                if (navigator.share) {
                    navigator.share({
                        title: postTitle,
                        text: postExcerpt,
                        url: postUrl
                    }).then(() => {
                        const shareButtons = document.querySelectorAll('.share-btn, .secondary-btn');
                        shareButtons.forEach(btn => btn.classList.add('shared'));

                        // Update share count
                        const shareCountElements = document.querySelectorAll('.btn-count');
                        shareCountElements.forEach(element => {
                            if (element.textContent.includes('12')) {
                                element.textContent = parseInt(element.textContent) + 1;
                            }
                        });

                        showToast('{{ __('Post shared successfully') }}', 'success');

                        // Remove shared class after animation
                        setTimeout(() => {
                            shareButtons.forEach(btn => btn.classList.remove('shared'));
                        }, 1000);
                    }).catch((error) => {
                        console.log('Error sharing:', error);
                        fallbackShare(postTitle, postExcerpt, postUrl);
                    });
                } else {
                    fallbackShare(postTitle, postExcerpt, postUrl);
                }
            }

            // Fallback share function
            function fallbackShare(title, text, url) {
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

            // Show share modal (reuse from post-new.blade.php)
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
                const particleCount = 8;

                for (let i = 0; i < particleCount; i++) {
                    const particle = document.createElement('div');
                    particle.style.cssText = `
                        position: fixed;
                        left: ${rect.left + rect.width/2}px;
                        top: ${rect.top + rect.height/2}px;
                        width: 10px;
                        height: 10px;
                        background: #ef4444;
                        border-radius: 50%;
                        pointer-events: none;
                        z-index: 9999;
                        animation: heartParticle 1.2s ease-out forwards;
                    `;

                    const angle = (i / particleCount) * Math.PI * 2;
                    const velocity = 60 + Math.random() * 40;
                    particle.style.setProperty('--dx', Math.cos(angle) * velocity + 'px');
                    particle.style.setProperty('--dy', Math.sin(angle) * velocity + 'px');

                    document.body.appendChild(particle);

                    setTimeout(() => particle.remove(), 1200);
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

            // Add heart particles animation CSS
            const heartParticleStyle = document.createElement('style');
            heartParticleStyle.textContent = `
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
            `;
            document.head.appendChild(heartParticleStyle);
        </script>
    @endpush
</x-filament-panels::page>

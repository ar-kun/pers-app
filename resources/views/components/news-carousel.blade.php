@props(['news'])
@php
    $news = array_values(array_slice($news, 0, 6));
    $total = count($news);
    $initial = $total > 1 ? 1 : 0;
@endphp
<section id="news" class="w-full mb-10" aria-label="{{ __('public_features.latest_news') }}"
    x-data="{
        articles: @js($news), current: {{ $initial }}, total: {{ $total }}, touch: null,
        indexAt(offset) { return (this.current + offset + this.total) % this.total },
        previous() { if (this.total > 1) this.current = this.indexAt(-1) },
        next() { if (this.total > 1) this.current = this.indexAt(1) },
        startTouch(event) { this.touch = { x: event.changedTouches[0].clientX, y: event.changedTouches[0].clientY } },
        endTouch(event) {
            if (!this.touch) return;
            const dx = event.changedTouches[0].clientX - this.touch.x;
            const dy = event.changedTouches[0].clientY - this.touch.y;
            this.touch = null;
            if (Math.abs(dx) > 40 && Math.abs(dx) > Math.abs(dy)) {
                event.preventDefault();
                dx < 0 ? this.next() : this.previous();
            }
        }
    }">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-[#2F4D65]">{{ __('public_features.latest_news') }}</h2>
            <p class="text-sm text-gray-600">{{ __('public_features.news_description') }}</p>
        </div>
        <a wire:navigate href="{{ \App\Filament\PersUser\Pages\Post::getUrl() }}" class="py-2 px-5 rounded-full text-white" style="background: #2f4d65">{{ __('public_features.all_news') }}</a>
    </div>
    @if ($total)
        <div class="home-news-carousel" @keydown.left.prevent="previous()" @keydown.right.prevent="next()">
            @if ($total > 1)
                <button type="button" @click="previous()" aria-label="{{ __('public_features.previous_news') }}" class="home-news-arrow home-news-arrow--previous">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m15 5-7 7 7 7" /></svg>
                </button>
            @endif
            <div class="home-news-track" @touchstart.passive="startTouch($event)" @touchend="endTouch($event)">
                @foreach ([-1 => 'left', 0 => 'center', 1 => 'right'] as $offset => $position)
                    @php($article = $news[($initial + $offset + $total) % $total])
                    <article class="home-news-card {{ $offset === 0 ? 'home-news-card--featured' : '' }}" data-news-slot="{{ $position }}"
                        :data-news-id="articles[indexAt({{ $offset }})].id" data-news-id="{{ $article['id'] }}">
                        <a wire:navigate href="{{ $article['url'] }}" :href="articles[indexAt({{ $offset }})].url" class="home-news-link">
                            <div class="home-news-image">
                                <img @if ($article['image']) src="{{ $article['image'] }}" @endif :src="articles[indexAt({{ $offset }})].image || null"
                                    alt="{{ $article['title'] }}" :alt="articles[indexAt({{ $offset }})].title" loading="lazy"
                                    x-show="articles[indexAt({{ $offset }})].image" @if (! $article['image']) style="display: none" @endif>
                            </div>
                            @if ($offset === 0)
                                <time class="home-news-date home-news-date--badge" datetime="{{ $article['published_at'] }}"
                                    :datetime="articles[indexAt(0)].published_at" x-text="articles[indexAt(0)].date">{{ $article['date'] }}</time>
                            @endif
                            <div class="home-news-copy" lang="{{ $article['language'] }}" :lang="articles[indexAt({{ $offset }})].language">
                                @if ($offset !== 0)
                                    <time class="home-news-date" datetime="{{ $article['published_at'] }}"
                                        :datetime="articles[indexAt({{ $offset }})].published_at" x-text="articles[indexAt({{ $offset }})].date">{{ $article['date'] }}</time>
                                @endif
                                <h3 x-text="articles[indexAt({{ $offset }})].title">{{ $article['title'] }}</h3>
                                <p x-text="articles[indexAt({{ $offset }})].excerpt">{{ $article['excerpt'] }}</p>
                            </div>
                        </a>
                    </article>
                @endforeach
            </div>
            @if ($total > 1)
                <button type="button" @click="next()" aria-label="{{ __('public_features.next_news') }}" class="home-news-arrow home-news-arrow--next">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m9 5 7 7-7 7" /></svg>
                </button>
            @endif
        </div>
        @if ($total > 1)
            <div class="home-news-dots" role="group" aria-label="{{ __('public_features.latest_news') }}">
                @foreach ($news as $index => $article)
                    <button type="button" @click="current = {{ $index }}" :aria-pressed="current === {{ $index }}" aria-pressed="{{ $initial === $index ? 'true' : 'false' }}"
                        aria-label="{{ __('public_features.go_to_news', ['number' => $index + 1]) }}" class="home-news-dot">
                        <span aria-hidden="true" :class="{ 'is-active': current === {{ $index }} }" @class(['is-active' => $initial === $index])></span>
                    </button>
                @endforeach
            </div>
        @endif
        <p class="sr-only" aria-live="polite" aria-atomic="true" x-text="articles[current].title">{{ $news[$initial]['title'] }}</p>
    @else
        <p class="py-10 text-center text-gray-600">{{ __('public_features.no_news') }}</p>
    @endif
</section>

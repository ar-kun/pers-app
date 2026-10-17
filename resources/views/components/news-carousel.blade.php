@props(['news'])
<section id="news" class="w-full mb-10" x-data="{ current: 0, total: {{ count($news) }}, wide: window.matchMedia('(min-width: 768px)').matches,
    previous() { this.current = Math.max(0, this.current - 1) }, next() { this.current = Math.min(this.total - 1, this.current + 1) } }"
    @resize.window.debounce.100ms="wide = window.matchMedia('(min-width: 768px)').matches" aria-label="{{ __('public_features.latest_news') }}">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-[#2F4D65]">{{ __('public_features.latest_news') }}</h2>
            <p class="text-sm text-gray-600">{{ __('public_features.news_description') }}</p>
        </div>
        <a wire:navigate href="{{ \App\Filament\PersUser\Pages\Post::getUrl() }}" class="py-2 px-5 rounded-full text-white" style="background: #2f4d65">{{ __('public_features.all_news') }}</a>
    </div>
    @if (count($news))
        <div class="flex items-center justify-center gap-4 overflow-hidden py-4">
            @foreach ($news as $index => $article)
                <article class="home-news-card w-full md:w-[32%] shrink-0 rounded-2xl bg-white overflow-hidden shadow-lg transition-all duration-300 motion-reduce:transition-none"
                    x-show="current === {{ $index }} || (wide && Math.abs(current - {{ $index }}) <= 1)"
                    :class="current === {{ $index }} ? 'opacity-100' : 'opacity-60 scale-95'" wire:key="home-news-{{ $article['id'] }}">
                    <a wire:navigate href="{{ $article['url'] }}" class="block focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-[#2F4D65]">
                        <div class="relative h-48 md:h-56 bg-slate-100">
                            @if ($article['image'])
                                <img src="{{ $article['image'] }}" alt="{{ $article['title'] }}" loading="lazy" class="w-full h-full object-cover">
                            @endif
                            <time datetime="{{ $article['published_at'] }}" class="absolute top-3 left-3 bg-white/95 px-3 py-1 rounded-lg text-xs text-gray-700">{{ $article['date'] }}</time>
                        </div>
                        <div class="p-5" lang="{{ $article['language'] }}">
                            <h3 class="font-semibold text-gray-800 mb-2 line-clamp-2">{{ $article['title'] }}</h3>
                            <p class="text-sm text-gray-600 line-clamp-2">{{ $article['excerpt'] }}</p>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
        @if (count($news) > 1)
            <div class="flex items-center justify-center gap-3 mt-4">
                <button type="button" @click="previous" :disabled="current === 0" aria-label="{{ __('public_features.previous_news') }}" class="px-3 py-2 rounded-lg border disabled:opacity-40 focus-visible:ring-2">←</button>
                @foreach ($news as $index => $article)
                    <button type="button" @click="current = {{ $index }}" :aria-pressed="current === {{ $index }}"
                        aria-label="{{ __('public_features.go_to_news', ['number' => $index + 1]) }}" class="w-8 h-8 rounded-full border text-sm focus-visible:ring-2"
                        :class="current === {{ $index }} ? 'bg-slate-200' : 'bg-white'">{{ $index + 1 }}</button>
                @endforeach
                <button type="button" @click="next" :disabled="current === total - 1" aria-label="{{ __('public_features.next_news') }}" class="px-3 py-2 rounded-lg border disabled:opacity-40 focus-visible:ring-2">→</button>
            </div>
        @endif
    @else
        <p class="py-10 text-center text-gray-600">{{ __('public_features.no_news') }}</p>
    @endif
</section>

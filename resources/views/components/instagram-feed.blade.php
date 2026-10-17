@php($instagram = app(\App\Services\InstagramService::class))
<section id="instagram" class="mb-10 w-full" x-data="{
    posts: [], loading: false, error: '', notice: '', currentLimit: 10, hasMore: false,
    profileUrl: {{ Illuminate\Support\Js::from($instagram->getProfileUrl()) }}, enabled: {{ $instagram->isConfigured() ? 'true' : 'false' }},
    async fetchPosts(limit = 10) {
        if (this.loading) return;
        this.loading = true; this.error = ''; this.notice = '';
        try {
            const response = await fetch({{ Illuminate\Support\Js::from(route('instagram.posts')) }} + '?limit=' + limit, { headers: { Accept: 'application/json' } });
            const result = await response.json();
            if (!result.status) throw new Error('Unavailable');
            this.posts = Array.isArray(result.data) ? result.data : [];
            this.hasMore = Boolean(result.has_more); this.currentLimit = limit;
            this.profileUrl = result.profile_url || this.profileUrl;
            if (result.status === 'unavailable') this.error = {{ Illuminate\Support\Js::from(__('instagram.unavailable')) }};
            if (result.is_stale) this.notice = {{ Illuminate\Support\Js::from(__('instagram.stale')) }};
        } catch (_) {
            if (this.posts.length) this.notice = {{ Illuminate\Support\Js::from(__('instagram.stale')) }};
            else this.error = {{ Illuminate\Support\Js::from(__('instagram.unavailable')) }};
        } finally { this.loading = false; }
    },
    init() { if (this.enabled) this.fetchPosts(); else this.error = {{ Illuminate\Support\Js::from(__('instagram.unavailable')) }}; }
}">
    <div class="flex flex-col md:flex-row items-center justify-between gap-4 mb-6">
        <div><h2 class="text-xl md:text-2xl font-bold text-[#2F4D65]">{{ __('instagram.heading') }}</h2><p class="text-sm text-gray-600">{{ __('instagram.description') }}</p></div>
        <a href="{{ $instagram->getProfileUrl() }}" :href="profileUrl" target="_blank" rel="noopener noreferrer" class="px-6 py-3 rounded-full text-white font-semibold" style="background: linear-gradient(135deg, #9333ea, #db2777)">{{ __('instagram.follow') }}</a>
    </div>
    <p x-cloak x-show="loading" role="status" class="py-8 text-center text-gray-600">{{ __('instagram.loading') }}</p>
    <p x-cloak x-show="error" x-text="error" role="status" class="p-4 rounded-xl bg-slate-100 text-gray-700"></p>
    <p x-cloak x-show="notice" x-text="notice" role="status" class="p-4 rounded-xl bg-amber-50 text-amber-900"></p>
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mt-4">
        <template x-for="post in posts" :key="post.id">
            <a :href="post.permalink" target="_blank" rel="noopener noreferrer" class="block aspect-square rounded-2xl overflow-hidden focus-visible:ring-2 focus-visible:ring-[#2F4D65]">
                <img :src="post.media_url" :alt="post.caption || 'Instagram'" loading="lazy" class="w-full h-full object-cover">
            </a>
        </template>
    </div>
    <p x-cloak x-show="!loading && !error && !notice && posts.length === 0" class="py-8 text-center text-gray-600">{{ __('instagram.empty') }}</p>
    <div class="flex justify-center gap-4 mt-6">
        <button type="button" x-cloak x-show="posts.length && hasMore" @click="fetchPosts(Math.min(currentLimit + 10, 50))" :disabled="loading" class="px-6 py-3 rounded-full border disabled:opacity-50">{{ __('instagram.more') }}</button>
        <button type="button" x-cloak x-show="enabled && (error || notice)" @click="fetchPosts(currentLimit)" :disabled="loading" class="px-6 py-3 rounded-full border disabled:opacity-50">{{ __('instagram.retry') }}</button>
    </div>
    <noscript><p class="py-4 text-gray-600">{{ __('instagram.unavailable') }}</p></noscript>
</section>

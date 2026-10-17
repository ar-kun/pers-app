<div class="w-full lg:w-1/2 flex flex-col gap-4" x-data="{ open: 0 }">
    <h3 class="font-semibold text-[#2F4D65]">{{ __('public_features.faq') }}</h3>
    @foreach (['submit', 'publication', 'contact'] as $index => $topic)
        <div class="bg-white rounded-2xl border border-gray-200 overflow-hidden">
            <button type="button" @click="open = open === {{ $index }} ? null : {{ $index }}" :aria-expanded="open === {{ $index }}"
                aria-controls="faq-{{ $topic }}" class="w-full px-6 py-4 text-left font-semibold text-[#2F4D65] focus-visible:ring-2 focus-visible:ring-inset">
                {{ __('public_features.faq_'.$topic) }}
            </button>
            <div id="faq-{{ $topic }}" x-show="open === {{ $index }}" class="px-6 pb-4 text-gray-600">{{ __('public_features.answer_'.$topic) }}</div>
        </div>
    @endforeach
</div>

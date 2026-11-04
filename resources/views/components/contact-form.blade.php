@props(['source' => 'contact'])
@php($formId = 'contact-' . $source)
<form action="{{ route('contact-messages.store') }}" method="POST" class="space-y-5" x-data="{
    busy: false, notice: {{ Illuminate\Support\Js::from(session('contact_received', '')) }}, error: '', errors: {},
    async send() {
        if (this.busy) return;
        const payload = Object.fromEntries(new FormData(this.$el));
        this.busy = true; this.notice = ''; this.error = ''; this.errors = {};
        try {
            const response = await fetch(this.$el.action, {
                method: 'POST', headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
                credentials: 'same-origin', body: JSON.stringify(payload)
            });
            const result = await response.json();
            if (response.ok && result.status === 'received') {
                this.notice = result.message; this.$el.reset(); this.$refs.email.value = ''; this.$refs.message.value = ''; this.$refs.key.value = result.next_submission_key;
            } else {
                this.errors = result.errors || {};
                this.error = response.status === 429 ? {{ Illuminate\Support\Js::from(__('contact.limited')) }} : (response.status === 422 ? {{ Illuminate\Support\Js::from(__('contact.invalid')) }} : (result.message || {{ Illuminate\Support\Js::from(__('contact.failed')) }}));
            }
        } catch (_) { this.error = {{ Illuminate\Support\Js::from(__('contact.failed')) }}; }
        finally { this.busy = false; }
    }
}" @submit.prevent="send">
    @csrf
    <input type="hidden" name="source" value="{{ $source }}">
    <input type="hidden" name="locale" value="{{ app()->getLocale() === 'id' ? 'id' : 'en' }}">
    <input type="hidden" name="submission_key" x-ref="key" value="{{ Illuminate\Support\Str::uuid() }}">
    <div class="hidden" aria-hidden="true">
        <label for="{{ $formId }}-website">Leave this field empty</label>
        <input id="{{ $formId }}-website" name="website" type="text" tabindex="-1" autocomplete="off">
    </div>
    <div>
        <label for="{{ $formId }}-email" class="block text-sm font-medium text-[#2F4D65] mb-2">{{ __('contact.email') }}</label>
        <input id="{{ $formId }}-email" name="email" x-ref="email" type="email" required maxlength="254" autocomplete="email"
            value="{{ old('email') }}" placeholder="{{ __('contact.email_placeholder') }}"
            :disabled="busy" :aria-invalid="Boolean(errors.email)" aria-describedby="{{ $formId }}-email-error"
            class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white focus:ring-2 focus:ring-[#2F4D65]">
        <p id="{{ $formId }}-email-error" class="text-sm text-red-700" x-text="errors.email?.[0]">@error('email'){{ $message }}@enderror</p>
    </div>
    <div>
        <label for="{{ $formId }}-message" class="block text-sm font-medium text-[#2F4D65] mb-2">{{ __('contact.message') }}</label>
        <textarea id="{{ $formId }}-message" name="message" x-ref="message" rows="5" required maxlength="10000"
            :disabled="busy" :aria-invalid="Boolean(errors.message)" aria-describedby="{{ $formId }}-message-error"
            placeholder="{{ __('contact.message_placeholder') }}" class="w-full px-4 py-3 rounded-xl border border-gray-300 bg-white focus:ring-2 focus:ring-[#2F4D65] resize-none">{{ old('message') }}</textarea>
        <p id="{{ $formId }}-message-error" class="text-sm text-red-700" x-text="errors.message?.[0]">@error('message'){{ $message }}@enderror</p>
    </div>
    <p class="text-sm text-gray-600">{{ __('contact.privacy', ['days' => config('contact.retention_days')]) }}</p>
    <button type="submit" :disabled="busy" :aria-busy="busy"
        class="py-3 px-5 rounded-xl text-white w-full disabled:opacity-60 focus-visible:ring-2 focus-visible:ring-offset-2 focus-visible:ring-[#2F4D65]" style="background: #2f4d65;">
        <span x-show="!busy">{{ __('contact.send') }}</span><span x-cloak x-show="busy">{{ __('contact.sending') }}</span>
    </button>
    <p role="status" aria-live="polite" class="text-green-700" x-text="notice">{{ session('contact_received') }}</p>
    <p role="alert" class="text-red-700" x-text="error"></p>
</form>

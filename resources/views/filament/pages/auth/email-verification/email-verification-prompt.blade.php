<x-filament-panels::page.simple>
    @if (filament()->hasEmailVerification() && ! filament()->auth()->user()->hasVerifiedEmail())
        <p class="text-center text-sm text-gray-500 dark:text-gray-400">
            Kami telah mengirimkan email ke <strong>{{ filament()->auth()->user()->getEmailForVerification() }}</strong> yang berisi instruksi cara verifikasi alamat email Anda.
        </p>

        <div class="text-center">
          <span class="text-sm text-gray-500 dark:text-gray-400 mb-2 inline">Belum menerima email?</span>
            {{ $this->resendNotificationAction }}
        </div>
    @endif
</x-filament-panels::page.simple>
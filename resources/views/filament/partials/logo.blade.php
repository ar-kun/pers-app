<div class="site-header__brand">
    <div class="site-header__logo">
        <img src="{{ asset('assets/images/logo-ummi.png') }}" alt="" height="100" width="100" class="logo-ummi">
    </div>
    <div class="site-header__content">
        @php
            $breadName = 'UPM UMMI';
            $breadSubtitle = 'Unit Pers Mahasiswa';
        @endphp
        <p class="site-header__title">
            {{ $breadName }}</p>
        <p class="site-header__subtitle">
            {{ $breadSubtitle }}</p>
    </div>
</div>

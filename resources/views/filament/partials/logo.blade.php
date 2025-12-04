<div class="site-header__brand">
    @php
            $breadName = 'Unit Pers Mahasiswa';
            $breadSubtitle = 'Universitas Muhammadiyah Sukabumi';
            $isPersUserPanel = filament()->getCurrentPanel()?->getId() === 'persUser';
            $titleClass = $isPersUserPanel ? 'site-header__title_front' : 'site-header__title';
            $subtitleClass = $isPersUserPanel ? 'site-header__subtitle_front' : 'site-header__subtitle';

            $imageSrc = $isPersUserPanel ? 'assets/images/logo.png' : 'assets/images/logo-white.png';
        @endphp
    <div class="site-header__logo">
        <img src="{{ asset($imageSrc) }}" alt="" height="100" width="100" class="logo-ummi">
    </div>
    <div class="site-header__content">
        <p class="{{ $titleClass }}">
            {{ $breadName }}</p>
        <p class="{{ $subtitleClass }}">
            {{ $breadSubtitle }}</p>
    </div>
</div>

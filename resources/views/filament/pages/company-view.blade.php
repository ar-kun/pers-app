<x-filament-panels::page>
    <div class="company-profile-container">
        @if($company)
            <div class="company-header-section">
                <div class="company-hero-gradient">
                    <div class="company-hero-overlay">
                        <div class="company-hero-content">
                            @if($company->logo)
                                <div class="company-logo-wrapper">
                                    <img src="{{ Storage::url($company->logo) }}" alt="{{ $company->name }}" class="company-logo-image">
                                </div>
                            @else
                                <div class="company-logo-placeholder">
                                    <svg class="company-logo-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                            @endif
                            
                            <div class="company-name-section">
                                <h1 class="company-name-title">{{ $company->name }}</h1>
                                @if($company->email || $company->phone)
                                    <div class="company-contact-info">
                                        @if($company->email)
                                            <a href="mailto:{{ $company->email }}" class="company-contact-link">
                                                <svg class="company-contact-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                </svg>
                                                <span class="company-contact-text">{{ $company->email }}</span>
                                            </a>
                                        @endif
                                        @if($company->phone)
                                            <a href="tel:{{ $company->phone }}" class="company-contact-link">
                                                <svg class="company-contact-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                </svg>
                                                <span class="company-contact-text">{{ $company->phone }}</span>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="company-content-wrapper">
                {{ $this->infolist }}
                
                @if($company->visions->isNotEmpty())
                    <div class="visions-grid-section">
                        <div class="section-header-custom">
                            <h3 class="section-title-custom">{{ __('Vision Management') }}</h3>
                        </div>
                        <div class="items-grid">
                            @foreach($company->visions as $vision)
                                <div class="item-card">
                                    <div class="item-card-header">
                                        <span class="language-badge">{{ $vision->language->name }}</span>
                                        <div class="item-actions-group">
                                            @if (auth()->user()->can('update_vision'))
                                                <button 
                                                wire:click="mountAction('editVision', { vision: {{ $vision->id }} })"
                                                class="action-button action-edit"
                                                type="button">
                                                    <svg class="action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                            @endif
                                            @if (auth()->user()->can('delete_vision'))
                                                <button 
                                                wire:click="mountAction('deleteVision', { vision: {{ $vision->id }} })"
                                                class="action-button action-delete"
                                                type="button">
                                                    <svg class="action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="item-card-content">
                                        <p class="content-text">{{ $vision->content }}</p>
                                    </div>
                                    <div class="item-card-footer">
                                        @if($vision->is_active)
                                            <span class="status-badge-active">{{ __('Active') }}</span>
                                        @else
                                            <span class="status-badge-inactive">{{ __('Inactive') }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($company->missions->isNotEmpty())
                    <div class="missions-grid-section">
                        <div class="section-header-custom">
                            <h3 class="section-title-custom">{{ __('Mission Management') }}</h3>
                        </div>
                        <div class="items-grid">
                            @foreach($company->missions as $mission)
                                <div class="item-card">
                                    <div class="item-card-header">
                                        <span class="language-badge">{{ $mission->language->name }}</span>
                                        <div class="item-actions-group">
                                            @if (auth()->user()->can('update_mission'))
                                                <button 
                                                    wire:click="mountAction('editMission', { mission: {{ $mission->id }} })"
                                                    class="action-button action-edit"
                                                    type="button">
                                                    <svg class="action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </button>
                                            @endif
                                            @if (auth()->user()->can('delete_mission'))
                                                <button 
                                                    wire:click="mountAction('deleteMission', { mission: {{ $mission->id }} })"
                                                    class="action-button action-delete"
                                                    type="button">
                                                    <svg class="action-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="item-card-content">
                                        <p class="content-text">{{ $mission->content }}</p>
                                    </div>
                                    <div class="item-card-footer">
                                        @if($mission->is_active)
                                            <span class="status-badge-active">{{ __('Active') }}</span>
                                        @else
                                            <span class="status-badge-inactive">{{ __('Inactive') }}</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                
                {{-- Action Modals --}}
                <x-filament-actions::modals />
            </div>
        @else
            <div class="company-empty-state">
                <div class="company-empty-icon">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <h3 class="company-empty-title">{{ __('No Company Data') }}</h3>
                <p class="company-empty-description">{{ __('Please create a company profile to get started.') }}</p>
            </div>
        @endif
    </div>
</x-filament-panels::page>

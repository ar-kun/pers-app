<x-filament-panels::page>
    <div class="company-profile-container">
        @if($company)
            <!-- Hero Section with Parallax Effect -->
            <div class="company-hero-section">
                <div class="company-hero-background">
                    <div class="company-hero-overlay">
                        <div class="company-hero-content">
                            @if($company->logo)
                                <div class="company-logo-wrapper">
                                    <div class="company-logo-ring">
                                        <img src="{{ \App\Support\MediaStorage::url($company->logo) }}" alt="{{ $company->name }}" class="company-logo-image">
                                    </div>
                                </div>
                            @else
                                <div class="company-logo-placeholder">
                                    <div class="company-logo-pulse">
                                        <svg class="company-logo-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                </div>
                            @endif
                            
                            <div class="company-name-section">
                                @if($company->address)
                                    <div class="company-location">
                                        <svg class="location-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        <span>{{ $company->address }}</span>
                                    </div>
                                @endif
                                
                                @if($company->email || $company->phone)
                                    <div class="company-contact-grid">
                                        @if($company->email)
                                            <a href="mailto:{{ $company->email }}" class="company-contact-card">
                                                <div class="contact-icon-wrapper">
                                                    <svg class="contact-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                                <div class="contact-content">
                                                    <span class="contact-label">{{ __('company_profile.columns.email') }}</span>
                                                    <span class="contact-value">{{ $company->email }}</span>
                                                </div>
                                            </a>
                                        @endif
                                        @if($company->phone)
                                            <a href="tel:{{ $company->phone }}" class="company-contact-card">
                                                <div class="contact-icon-wrapper">
                                                    <svg class="contact-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                                    </svg>
                                                </div>
                                                <div class="contact-content">
                                                    <span class="contact-label">{{ __('company_profile.columns.phone') }}</span>
                                                    <span class="contact-value">{{ $company->phone }}</span>
                                                </div>
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Floating particles animation -->
                        <div class="company-hero-particles">
                            @for($i = 0; $i < 6; $i++)
                                <div class="particle particle-{{ $i + 1 }}"></div>
                            @endfor
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="company-content-wrapper">
                <!-- Company Information Card -->
                <div class="company-info-card">
                    {{ $this->infolist }}
                </div>
                
                <!-- Vision & Mission Section -->
                <div class="vision-mission-container">
                    @if($company->visions->isNotEmpty())
                        <div class="vision-section">
                            <div class="section-header-modern">
                                <div class="section-icon-wrapper vision-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="section-title-modern">{{ __('company_profile.sections.vision.title') }}</h3>
                                    <p class="section-subtitle">{{ __('company_profile.sections.vision.subtitle') }}</p>
                                </div>
                            </div>
                            <div class="modern-items-grid">
                                @foreach($company->visions as $index => $vision)
                                    <div class="modern-item-card vision-card" style="animation-delay: {{ $index * 0.1 }}s">
                                        <div class="modern-card-header">
                                            <div class="language-pill">
                                                <span class="language-flag">🌐</span>
                                                <span class="language-name">{{ $vision->language->name }}</span>
                                            </div>
                                            <div class="card-actions-modern">
                                                @if (auth()->user()->can('update_vision'))
                                                    <button wire:click="mountAction('editVision', { vision: {{ $vision->id }} })" class="modern-action-btn edit-btn" title="{{ __('company_profile.buttons.vision.edit') }}">
                                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </button>
                                                @endif
                                                @if (auth()->user()->can('delete_vision'))
                                                    <button wire:click="mountAction('deleteVision', { vision: {{ $vision->id }} })" class="modern-action-btn delete-btn" title="{{ __('company_profile.buttons.vision.delete') }}">
                                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="modern-card-content">
                                            <p class="modern-content-text">{{ $vision->content }}</p>
                                        </div>
                                        <div class="modern-card-footer">
                                            @if($vision->is_active)
                                                <div class="modern-status-badge active">
                                                    <div class="status-dot"></div>
                                                    <span>{{ __('company_profile.field.active') }}</span>
                                                </div>
                                            @else
                                                <div class="modern-status-badge inactive">
                                                    <div class="status-dot"></div>
                                                    <span>{{ __('company_profile.field.inactive') }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if($company->missions->isNotEmpty())
                        <div class="mission-section">
                            <div class="section-header-modern">
                                <div class="section-icon-wrapper mission-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="section-title-modern">{{ __('company_profile.sections.mission.title') }}</h3>
                                    <p class="section-subtitle">{{ __('company_profile.sections.mission.subtitle') }}</p>
                                </div>
                            </div>
                            <div class="modern-items-grid">
                                @foreach($company->missions as $index => $mission)
                                    <div class="modern-item-card mission-card" style="animation-delay: {{ $index * 0.1 }}s">
                                        <div class="modern-card-header">
                                            <div class="language-pill">
                                                <span class="language-flag">🌐</span>
                                                <span class="language-name">{{ $mission->language->name }}</span>
                                            </div>
                                            <div class="card-actions-modern">
                                                @if (auth()->user()->can('update_mission'))
                                                    <button wire:click="mountAction('editMission', { mission: {{ $mission->id }} })" class="modern-action-btn edit-btn" title="{{ __('company_profile.buttons.mission.edit') }}">
                                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </button>
                                                @endif
                                                @if (auth()->user()->can('delete_mission'))
                                                    <button wire:click="mountAction('deleteMission', { mission: {{ $mission->id }} })" class="modern-action-btn delete-btn" title="{{ __('company_profile.buttons.mission.delete') }}">
                                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                        <div class="modern-card-content">
                                            <p class="modern-content-text">{{ $mission->content }}</p>
                                        </div>
                                        <div class="modern-card-footer">
                                            @if($mission->is_active)
                                                <div class="modern-status-badge active">
                                                    <div class="status-dot"></div>
                                                    <span>{{ __('company_profile.field.active') }}</span>
                                                </div>
                                            @else
                                                <div class="modern-status-badge inactive">
                                                    <div class="status-dot"></div>
                                                    <span>{{ __('company_profile.field.inactive') }}</span>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
                
                {{-- Action Modals --}}
                <x-filament-actions::modals />
            </div>
        @else
            <!-- Enhanced Empty State -->
            <div class="company-empty-state-modern">
                <div class="empty-state-animation">
                    <div class="empty-state-icon">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <div class="empty-state-content">
                        <h3 class="empty-state-title">{{ __('company_profile.empty_state.No Company Profile Found') }}</h3>
                        <p class="empty-state-description">{{ __('company_profile.empty_state.Create your company profile to showcase your vision, mission, and brand identity') }}</p>
                        <div class="empty-state-features">
                            <div class="feature-item">
                                <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ __('company_profile.empty_state.Professional branding') }}</span>
                            </div>
                            <div class="feature-item">
                                <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ __('company_profile.empty_state.Multi-language support') }}</span>
                            </div>
                            <div class="feature-item">
                                <svg class="feature-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>{{ __('company_profile.empty_state.Vision & mission management') }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>

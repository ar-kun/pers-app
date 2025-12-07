<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Dashboard as ManageDashboard;
use App\Filament\PersUser\Pages\ContactUs;
use App\Filament\PersUser\Pages\Dashboard;
use App\Filament\PersUser\Pages\OurMember;
use App\Filament\PersUser\Pages\Post;
use App\Filament\PersUser\Pages\WriteWork;
use App\Models\Company;
use Filament\Actions\Action;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Navigation;
use Filament\Navigation\NavigationBuilder;
use Filament\Navigation\NavigationGroup;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Contracts\View\View;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class PersUserPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('persUser')
            ->path('')
            ->spa()
            ->topNavigation()
            ->darkMode(false)
            ->brandLogo(fn () => view('filament.partials.logo'))
            ->favicon(asset('assets/images/logo-ummi.png'))
            ->colors([
                'primary' => '#2F4D65',
            ])
            ->discoverResources(in: app_path('Filament/PersUser/Resources'), for: 'App\Filament\PersUser\Resources')
            ->discoverPages(in: app_path('Filament/PersUser/Pages'), for: 'App\Filament\PersUser\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->userMenuItems([
                Action::make('manageAccount')
                    ->url(fn (): string => ManageDashboard::getUrl(panel: 'manage'))
                    ->openUrlInNewTab()
                    ->label('Dashboard')
                    ->icon('heroicon-o-squares-2x2'),
            ])
            ->navigation(function (NavigationBuilder $builder): NavigationBuilder {
                return $builder->groups([
                    NavigationGroup::make('')
                        ->items([
                            Navigation\NavigationItem::make('Home')
                                ->label(fn () => __('navigation.frontend.home'))
                                ->url(fn (): string => Dashboard::getUrl())
                                ->isActiveWhen(fn () => request()->is('home*'))
                                ->icon(null),
                            Navigation\NavigationItem::make('Berita')
                                ->label(fn () => __('navigation.frontend.news'))
                                ->url(fn (): string => Post::getUrl())
                                ->isActiveWhen(fn () => request()->is('post*'))
                                ->icon(null),
                            Navigation\NavigationItem::make('Write Work')
                                ->label(fn () => __('navigation.frontend.written_works'))
                                ->url(fn (): string => WriteWork::getUrl())
                                ->isActiveWhen(fn () => request()->is('write-work*'))
                                ->icon(null),
                        ]),
                    NavigationGroup::make(__('navigation.frontend.about_us'))
                        ->items([
                            Navigation\NavigationItem::make('Our Member')
                                ->label(fn () => __('navigation.frontend.our_members'))
                                ->url(fn (): string => OurMember::getUrl())
                                ->isActiveWhen(fn () => request()->is('our-member*'))
                                ->icon(null),
                            Navigation\NavigationItem::make('Contact Us')
                                ->label(fn () => __('navigation.frontend.contact_us'))
                                ->url(fn (): string => ContactUs::getUrl())
                                ->isActiveWhen(fn () => request()->is('contact-us*'))
                                ->icon(null),
                        ]),
                ]);
            })
            ->discoverWidgets(in: app_path('Filament/PersUser/Widgets'), for: 'App\Filament\PersUser\Widgets')
            ->widgets([
                AccountWidget::class,
                FilamentInfoWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                // Authenticate::class,
            ])
            ->renderHook(
                PanelsRenderHook::BODY_END,
                fn (): View => view('filament.partials.footer', [
                    'company' => Company::select('address', 'email', 'phone')->first(),
                ]),
            )
            ->viteTheme('resources/css/filament/persUser/theme.css');
    }
}

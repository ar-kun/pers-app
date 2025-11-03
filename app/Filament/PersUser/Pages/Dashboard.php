<?php

namespace App\Filament\PersUser\Pages;

use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class Dashboard extends Page
{
    protected string $view = 'filament.pers-user.pages.dashboard';

    public static function getNavigationIcon(): ?string
    {
        return null;
    }

    public function getTitle(): string|Htmlable
    {
        return __('');
    }
}

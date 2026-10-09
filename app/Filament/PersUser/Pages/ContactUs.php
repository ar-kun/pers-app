<?php

namespace App\Filament\PersUser\Pages;

use App\Models\Company;
use App\Models\Language;
use Filament\Pages\Page;
use Illuminate\Contracts\Support\Htmlable;

class ContactUs extends Page
{
    protected string $view = 'filament.pers-user.pages.contact-us';

    public static function getNavigationIcon(): ?string
    {
        return null;
    }

    public function getTitle(): string|Htmlable
    {
        return __('');
    }

    public static function getNavigationLabel(): string
    {
        return 'Contact Us';
    }

    public function getCompany()
    {
        return Company::current();
    }

    public function getVisions()
    {
        $currentLanguage = app()->getLocale();
        $language = Language::where('code', $currentLanguage)->first();

        return Company::current()?->visions()
            ->where('is_active', true)
            ->when($language, function ($query) use ($language) {
                return $query->where('language_id', $language->id);
            })
            ->get() ?? collect();
    }

    public function getMissions()
    {
        $currentLanguage = app()->getLocale();
        $language = Language::where('code', $currentLanguage)->first();

        return Company::current()?->missions()
            ->where('is_active', true)
            ->when($language, function ($query) use ($language) {
                return $query->where('language_id', $language->id);
            })
            ->get() ?? collect();
    }
}

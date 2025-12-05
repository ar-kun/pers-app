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
        return Company::with(['missions', 'visions'])->first();
    }

    public function getVisions()
    {
        $currentLanguage = app()->getLocale();
        $language = Language::where('code', $currentLanguage)->first();

        return Company::first()?->visions()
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

        return Company::first()?->missions()
            ->where('is_active', true)
            ->when($language, function ($query) use ($language) {
                return $query->where('language_id', $language->id);
            })
            ->get() ?? collect();
    }
}

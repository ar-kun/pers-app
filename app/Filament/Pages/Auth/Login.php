<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;

class Login extends BaseLogin
{
    protected string $view = 'filament.pages.auth.login';

    /**
     * Custom heading untuk halaman login
     */
    public function getHeading(): string
    {
        return 'Masuk ke Sistem';
    }

    /**
     * Custom subheading (opsional)
     */
    public function getSubheading(): ?string
    {
        return 'Silakan masuk dengan kredensial Anda';
    }
}

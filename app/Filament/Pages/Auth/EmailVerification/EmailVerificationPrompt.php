<?php

namespace App\Filament\Pages\Auth\EmailVerification;

use Filament\Auth\Pages\EmailVerification\EmailVerificationPrompt as BaseEmailVerificationPrompt;

class EmailVerificationPrompt extends BaseEmailVerificationPrompt
{
    protected string $view = 'filament.pages.auth.email-verification.email-verification-prompt';
}

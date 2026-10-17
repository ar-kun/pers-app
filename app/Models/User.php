<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Mattiverse\Userstamps\Traits\Userstamps;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser, MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, HasRoles, \Illuminate\Database\Eloquent\SoftDeletes, Notifiable, Userstamps;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if (! $this->isActive()) {
            return false;
        }

        if ($panel->getId() === 'persUser') {
            return true;
        }

        if ($panel->getId() !== 'manage' || (! $this->hasRole(['super_admin', 'admin', 'user'], 'web') && ! $this->can('review_writtens') && ! $this->can('ViewAny:ContactMessage'))) {
            return false;
        }

        // Members must reach the verification prompt before workspace access.
        $verify = $this->hasVerifiedEmail();
        if (! $verify && ! session()->has('email_verification_notified')) {
            \Filament\Notifications\Notification::make()
                ->title('Akun belum diverifikasi')
                ->body('Silakan verifikasi email Anda sebelum masuk.')
                ->danger()
                ->persistent()
                ->send();

            session()->put('email_verification_notified', true);
        }

        return true;
    }

    public function canImpersonate()
    {
        return $this->isActive() && $this->hasRole(['super_admin', 'admin']);
    }

    public function isActive(): bool
    {
        return $this->exists && ! $this->trashed() && self::whereKey($this->id)->exists();
    }

    public function canBeImpersonated(): bool
    {
        $actor = auth()->user();

        return $this->isActive() && ! $this->hasRole('super_admin') && $actor instanceof self
            && $actor->isNot($this) && $actor->canImpersonate()
            && (! $this->hasRole('admin') || $actor->hasRole('super_admin'));
    }

    public function delete()
    {
        return \App\Support\UserLifecycle::withAdministratorLock(function () {
            \App\Support\UserLifecycle::assertCanRemoveAdministrator($this);

            return parent::delete();
        });
    }

    public function forceDelete()
    {
        throw \Illuminate\Validation\ValidationException::withMessages(['user' => 'Hard deletion of users is disabled to preserve editorial records.']);
    }

    public function writtens()
    {
        return $this->hasMany(Written::class);
    }
}

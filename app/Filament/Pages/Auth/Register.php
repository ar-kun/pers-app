<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Register as BaseRegister;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class Register extends BaseRegister
{
    protected string $view = 'filament.pages.auth.register';

    protected function handleRegistration(#[\SensitiveParameter] array $data): Model
    {
        return DB::transaction(function () use ($data): Model {
            $role = Role::where('name', 'user')->where('guard_name', 'web')->first();
            $permissions = ['ViewAny:Written', 'View:Written', 'Create:Written', 'Update:Written', 'Delete:Written'];

            if (! $role || $role->permissions()->count() !== count($permissions)
                || $role->permissions()->where('guard_name', 'web')->whereIn('name', $permissions)->count() !== count($permissions)) {
                throw ValidationException::withMessages(['data.email' => __('user.registration_unavailable')]);
            }

            $user = parent::handleRegistration(Arr::only($data, ['name', 'email', 'password']));
            $user->assignRole($role);

            return $user;
        });
    }
}

<?php

namespace App\Console\Commands;

use App\Models\User;
use BezhanSalleh\FilamentShield\Support\Utils;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class BootstrapAdmin extends Command
{
    protected $signature = 'app:bootstrap-admin
        {--verified : Mark email verified only after the operator has verified ownership}';

    protected $description = 'Interactively create the first super admin without default credentials';

    public function handle(): int
    {
        if (! $this->input->isInteractive()) {
            $this->error('Bootstrap requires an interactive terminal; passwords are not accepted as arguments.');

            return self::FAILURE;
        }

        try {
            $data = [
                'name' => trim((string) $this->ask('Name')),
                'email' => strtolower(trim((string) $this->ask('Email'))),
                'password' => $this->secret('Password (minimum 16 characters)', false),
                'password_confirmation' => $this->secret('Confirm password', false),
            ];
        } catch (RuntimeException $exception) {
            $this->error('Hidden password input is unavailable. Use an interactive terminal.');

            return self::FAILURE;
        }

        try {
            Validator::make($data, [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email:rfc', 'max:255'],
                'password' => ['required', 'string', 'min:16', 'max:72', 'confirmed', function ($attribute, $value, $fail): void {
                    if (strlen($value) > 72) {
                        $fail('The password must not exceed 72 bytes.');
                    }
                }],
            ])->validate();
        } catch (ValidationException $exception) {
            foreach ($exception->validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        return DB::transaction(function () use ($data): int {
            $roleModel = Utils::getRoleModel();
            // Serialize cooperating bootstrap commands on the existing role row.
            $role = $roleModel::query()
                ->where('name', config('filament-shield.super_admin.name', 'super_admin'))
                ->where('guard_name', 'web')
                ->lockForUpdate()
                ->first();

            if (! $role) {
                $this->error('Super admin role is missing. Run the reference seed first.');

                return self::FAILURE;
            }

            if (User::role($role)->exists()) {
                $this->error('A super admin already exists. No account was changed.');

                return self::FAILURE;
            }

            if (User::withTrashed()->whereRaw('LOWER(email) = ?', [$data['email']])->exists()) {
                $this->error('An account already uses this email. No account was changed.');

                return self::FAILURE;
            }

            $user = new User;
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->password = Hash::make($data['password']);
            $user->email_verified_at = $this->option('verified') ? now() : null;
            $user->save();
            $user->assignRole($role);

            $this->info($this->option('verified')
                ? 'First super admin created; email marked verified by the operator.'
                : 'First super admin created. Email verification is still required.');

            return self::SUCCESS;
        });
    }
}

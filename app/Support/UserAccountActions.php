<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

final class UserAccountActions
{
    public function update(User $actor, User $target, array $data): User
    {
        return $this->mutate($actor, $target, 'update', function (User $current) use ($data): User {
            $data = Arr::only($data, ['name', 'email', 'password']);
            if (! filled($data['password'] ?? null)) {
                unset($data['password']);
            }
            $current->fill($data);
            if ($current->isDirty('email')) {
                $current->forceFill(['email_verified_at' => null]);
            }
            $current->save();

            return $current;
        });
    }

    public function verifyEmail(User $actor, User $target): User
    {
        return $this->mutate($actor, $target, 'verifyEmail', function (User $current) use ($actor, $target): User {
            if ($current->email !== $target->email) {
                throw ValidationException::withMessages(['email' => __('user.email_changed_reload')]);
            }

            if (! $current->hasVerifiedEmail()) {
                $current->markEmailAsVerified();
                DB::afterCommit(function () use ($actor, $current): void {
                    Log::info('Account email manually verified', [
                        'actor_id' => $actor->id,
                        'user_id' => $current->id,
                        'verified_at' => $current->email_verified_at->toIso8601String(),
                    ]);
                    event(new Verified($current));
                });
            }

            return $current;
        });
    }

    private function mutate(User $actor, User $target, string $ability, callable $mutation): User
    {
        return UserLifecycle::withAdministratorLock(function () use ($actor, $target, $ability, $mutation): User {
            $currentActor = User::whereKey($actor->id)->lockForUpdate()->first();
            abort_unless($currentActor, 403);
            $currentActor->load(['roles' => fn ($query) => $query->lockForUpdate()]);
            $current = User::withTrashed()->whereKey($target->id)->lockForUpdate()->firstOrFail();
            Gate::forUser($currentActor)->authorize($ability, $current);

            return $mutation($current);
        });
    }
}

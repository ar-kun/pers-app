<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

final class UserLifecycle
{
    public static function withAdministratorLock(callable $callback): mixed
    {
        return DB::transaction(function () use ($callback) {
            // A shared row serializes removal/deactivation of the final administrator.
            Role::where('name', 'super_admin')->where('guard_name', 'web')->lockForUpdate()->first();

            return $callback();
        });
    }

    public static function assertCanRemoveAdministrator(User $user): void
    {
        if ($user->roles()->where('name', 'super_admin')->exists() && User::role('super_admin')->whereKeyNot($user->id)->select('users.id')->lockForUpdate()->get()->isEmpty()) {
            throw ValidationException::withMessages(['user' => 'The final active super administrator cannot be removed.']);
        }
    }

    public function attach(User $actor, User $target, Role $role): void
    {
        self::withAdministratorLock(function () use ($actor, $target, $role) {
            $currentActor = User::whereKey($actor->id)->lockForUpdate()->first();
            abort_unless($currentActor, 403);
            $currentActor->load(['roles' => fn ($query) => $query->lockForUpdate()]);
            $currentTarget = User::withTrashed()->whereKey($target->id)->lockForUpdate()->firstOrFail();
            Gate::forUser($currentActor)->authorize('assignRole', [$currentTarget, $role]);
            $target->assignRole($role);
        });
    }

    public function detach(User $actor, User $target, Role $role): void
    {
        self::withAdministratorLock(function () use ($actor, $target, $role) {
            $currentActor = User::whereKey($actor->id)->lockForUpdate()->first();
            abort_unless($currentActor, 403);
            $currentActor->load(['roles' => fn ($query) => $query->lockForUpdate()]);
            $currentTarget = User::withTrashed()->whereKey($target->id)->lockForUpdate()->firstOrFail();
            Gate::forUser($currentActor)->authorize('assignRole', [$currentTarget, $role]);
            if ($role->name === 'super_admin') {
                self::assertCanRemoveAdministrator($target);
            }
            $target->removeRole($role);
        });
    }
}

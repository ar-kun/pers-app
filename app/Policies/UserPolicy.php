<?php

namespace App\Policies;

use App\Models\User;
use Spatie\Permission\Models\Role;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return $actor->isActive() && $actor->can('ViewAny:User');
    }

    public function view(User $actor, User $target): bool
    {
        return $actor->isActive() && $actor->can('View:User');
    }

    public function create(User $actor): bool
    {
        return $actor->isActive() && $actor->can('Create:User');
    }

    public function update(User $actor, User $target): bool
    {
        return $actor->isActive() && ! $target->trashed() && $actor->can('Update:User')
            && (! $target->hasRole('super_admin') || $actor->hasRole('super_admin'));
    }

    public function verifyEmail(User $actor, User $target): bool
    {
        return $actor->hasVerifiedEmail() && $actor->hasRole(['super_admin', 'admin'], 'web')
            && $this->update($actor, $target);
    }

    public function delete(User $actor, User $target): bool
    {
        return $this->update($actor, $target) && $actor->can('Delete:User') && $actor->isNot($target)
            && (! $target->hasRole('super_admin') || User::role('super_admin')->whereKeyNot($target->id)->exists());
    }

    public function assignRole(User $actor, User $target, Role $role): bool
    {
        return $actor->isActive() && $actor->hasRole('super_admin') && ! $target->trashed() && $role->guard_name === 'web';
    }

    public function restore(User $actor, User $target): bool
    {
        return $actor->isActive() && $actor->hasRole('super_admin') && $target->trashed();
    }

    // Hard deletion is disabled until a separate retention/anonymization contract exists.
    public function forceDelete(User $actor, User $target): bool
    {
        return false;
    }

    public function forceDeleteAny(User $actor): bool
    {
        return false;
    }

    public function deleteAny(User $actor): bool
    {
        return $actor->isActive() && $actor->can('Delete:User');
    }

    public function restoreAny(User $actor): bool
    {
        return $actor->isActive() && $actor->hasRole('super_admin');
    }

    public function replicate(User $actor, User $target): bool
    {
        return false;
    }

    public function reorder(User $actor): bool
    {
        return false;
    }
}

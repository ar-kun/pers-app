<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\Written;
use Illuminate\Auth\Access\HandlesAuthorization;

class WrittenPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:Written');
    }

    public function view(AuthUser $authUser, Written $written): bool
    {
        return $authUser->can('View:Written');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:Written');
    }

    public function update(AuthUser $authUser, Written $written): bool
    {
        return $authUser->can('Update:Written');
    }

    public function delete(AuthUser $authUser, Written $written): bool
    {
        return $authUser->can('Delete:Written');
    }

    public function restore(AuthUser $authUser, Written $written): bool
    {
        return $authUser->can('Restore:Written');
    }

    public function forceDelete(AuthUser $authUser, Written $written): bool
    {
        return $authUser->can('ForceDelete:Written');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:Written');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:Written');
    }

    public function replicate(AuthUser $authUser, Written $written): bool
    {
        return $authUser->can('Replicate:Written');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:Written');
    }

}
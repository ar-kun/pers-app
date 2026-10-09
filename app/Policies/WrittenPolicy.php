<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Status;
use App\Models\User;
use App\Models\Written;

class WrittenPolicy
{
    public function viewAny(User $actor): bool
    {
        return $this->isEligible($actor) && ($actor->can('ViewAny:Written') || $actor->can('review_writtens'));
    }

    public function view(User $actor, Written $written): bool
    {
        if (! $this->isEligible($actor)) {
            return false;
        }

        if ($written->trashed()) {
            return $this->restore($actor, $written);
        }

        return $actor->hasRole('super_admin')
            || ((int) $written->user_id === (int) $actor->id && $actor->can('View:Written'))
            || $this->review($actor, $written);
    }

    public function create(User $actor): bool
    {
        return $this->isEligible($actor) && $actor->can('Create:Written');
    }

    public function update(User $actor, Written $written): bool
    {
        return $this->isEditableOwner($actor, $written) && $actor->can('Update:Written');
    }

    public function delete(User $actor, Written $written): bool
    {
        return $this->isEditableOwner($actor, $written) && $actor->can('Delete:Written');
    }

    public function submit(User $actor, Written $written): bool
    {
        return $this->update($actor, $written);
    }

    public function review(User $actor, Written $written): bool
    {
        return $this->isEligible($actor) && ! $written->trashed()
            && $written->status_id === Status::PENDING && $actor->can('review_writtens');
    }

    public function restore(User $actor, Written $written): bool
    {
        return $this->restoreAny($actor) && $written->trashed();
    }

    public function deleteAny(User $actor): bool
    {
        return $this->isEligible($actor) && $actor->can('Delete:Written');
    }

    public function restoreAny(User $actor): bool
    {
        return $this->isEligible($actor) && $actor->hasRole('super_admin') && $actor->can('Restore:Written');
    }

    public function forceDelete(User $actor, Written $written): bool
    {
        return false;
    }

    public function forceDeleteAny(User $actor): bool
    {
        return false;
    }

    public function replicate(User $actor, Written $written): bool
    {
        return false;
    }

    public function reorder(User $actor): bool
    {
        return false;
    }

    private function isEligible(User $actor): bool
    {
        return $actor->isActive() && $actor->hasVerifiedEmail();
    }

    private function isEditableOwner(User $actor, Written $written): bool
    {
        return $this->isEligible($actor) && ! $written->trashed()
            && (int) $written->user_id === (int) $actor->id
            && in_array($written->status_id, [Status::DRAFT, Status::REVISION_NEEDED], true)
            && ! $written->posts()->withTrashed()->exists();
    }
}

<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Post;
use App\Models\Status;
use App\Models\User;

class PostPolicy
{
    private function eligible(User $actor): bool
    {
        return $actor->isActive() && $actor->hasVerifiedEmail();
    }

    public function viewAny(User $actor): bool
    {
        return $this->eligible($actor) && $actor->can('ViewAny:Post');
    }

    public function view(User $actor, Post $post): bool
    {
        return $this->eligible($actor) && $actor->can('View:Post');
    }

    public function create(User $actor): bool
    {
        return $this->eligible($actor) && $actor->can('Create:Post');
    }

    public function update(User $actor, Post $post): bool
    {
        return $this->eligible($actor) && ! $post->trashed() && $actor->can('Update:Post');
    }

    public function publish(User $actor, Post $post): bool
    {
        return $this->eligible($actor) && ! $post->trashed() && $actor->can('publish_posts')
            && in_array($post->status_id, [Status::PENDING, Status::APPROVED, Status::PUBLISHED], true);
    }

    public function archive(User $actor, Post $post): bool
    {
        return $this->eligible($actor) && ! $post->trashed() && $actor->can('archive_posts')
            && in_array($post->status_id, [Status::PUBLISHED, Status::ARCHIVED], true);
    }

    public function repairPublicationDate(User $actor, Post $post): bool
    {
        return $this->publish($actor, $post) && $post->status_id === Status::PUBLISHED && ! $post->published_at;
    }

    public function delete(User $actor, Post $post): bool
    {
        // Linked publications are archived together with Written, never deleted independently.
        return $this->deleteAny($actor) && ! $post->trashed() && $post->written_id === null;
    }

    public function deleteAny(User $actor): bool
    {
        return $this->eligible($actor) && $actor->can('Delete:Post');
    }

    public function restore(User $actor, Post $post): bool
    {
        return $this->eligible($actor) && $actor->can('Restore:Post') && $post->trashed() && $post->written_id === null;
    }

    public function forceDelete(User $actor, Post $post): bool
    {
        return $this->eligible($actor) && $actor->can('ForceDelete:Post') && $post->written_id === null;
    }

    public function forceDeleteAny(User $actor): bool
    {
        return $this->eligible($actor) && $actor->can('ForceDeleteAny:Post');
    }

    public function restoreAny(User $actor): bool
    {
        return $this->eligible($actor) && $actor->can('RestoreAny:Post');
    }

    public function replicate(User $actor, Post $post): bool
    {
        return false;
    }

    public function reorder(User $actor): bool
    {
        return false;
    }
}

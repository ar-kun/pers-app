<?php

namespace App\Support;

use App\Models\Status;
use App\Models\User;
use App\Models\Written;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

final class WrittenActions
{
    public function update(User $actor, Written $written, array $data): Written
    {
        return $this->mutate($actor, $written, 'update', function (Written $current) use ($data): Written {
            // Ownership, state and audit fields cannot be changed through the edit form.
            $current->fill(Arr::only($data, [
                'title', 'content', 'featured_image', 'author_name', 'pseudonym',
                'institution', 'instagram_author', 'twitter_author', 'linkedin_author',
            ]));
            $current->save();

            return $current;
        });
    }

    public function delete(User $actor, Written $written): bool
    {
        return $this->mutate($actor, $written, 'delete', fn (Written $current): bool => (bool) $current->delete());
    }

    public function restore(User $actor, Written $written): bool
    {
        return $this->mutate($actor, $written, 'restore', fn (Written $current): bool => (bool) $current->restore());
    }

    public function submit(User $actor, Written $written): void
    {
        $this->mutate($actor, $written, 'submit', function (Written $current): void {
            $current->status_id = Status::PENDING;
            $current->save();
        });
    }

    public function review(User $actor, Written $written, callable $decision): mixed
    {
        return $this->mutate($actor, $written, 'review', $decision);
    }

    private function mutate(User $actor, Written $written, string $ability, callable $mutation): mixed
    {
        return DB::transaction(function () use ($actor, $written, $ability, $mutation) {
            $current = Written::withTrashed()->whereKey($written->id)->lockForUpdate()->firstOrFail();
            $currentActor = User::find($actor->id);
            abort_unless($currentActor, 403);
            Gate::forUser($currentActor)->authorize($ability, $current);

            return $mutation($current);
        });
    }
}

<?php

namespace App\Support;

use App\Models\Category;
use App\Models\EditorialTransition;
use App\Models\Language;
use App\Models\Post;
use App\Models\Status;
use App\Models\Type;
use App\Models\User;
use App\Models\Written;
use Filament\Notifications\Notification;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Throwable;

final class EditorialWorkflow
{
    public function createPost(User $actor, array $data): Post
    {
        return DB::transaction(function () use ($actor, $data): Post {
            $actor = $this->actor($actor);
            Gate::forUser($actor)->authorize('create', Post::class);
            $post = Post::create([
                ...Arr::only($data, ['slug', 'image', 'category_id', 'type_id']),
                'status_id' => Status::PENDING, 'published_at' => null, 'written_id' => null,
                'created_by' => $actor->id, 'updated_by' => $actor->id,
            ]);
            $this->history($actor, null, $post, 'create', null, Status::PENDING);

            return $post;
        }, 3);
    }

    public function updatePost(User $actor, Post $post, array $data): Post
    {
        return $this->withPost($actor, $post, 'update', function (User $actor, Post $current) use ($data): Post {
            $current->fill(Arr::only($data, ['slug', 'image', 'category_id', 'type_id']));
            $current->save();

            return $current;
        });
    }

    public function submit(User $actor, Written $written): void
    {
        $this->withWritten($actor, $written, 'submit', function (User $actor, Written $current): void {
            if (Post::withTrashed()->where('written_id', $current->id)->exists()) {
                $this->invalid();
            }
            $from = $current->status_id;
            $current->status_id = Status::PENDING;
            $current->note = null;
            $current->save();
            $this->history($actor, $current, null, 'submit', $from, Status::PENDING);
        });
    }

    public function approve(User $actor, Written $written, array $data): Post
    {
        return $this->withWritten($actor, $written, 'review', function (User $actor, Written $current) use ($data): Post {
            $data = Validator::make($data, [
                'image' => ['required', 'string', 'max:255'],
                'add_another_language' => ['required', 'boolean'],
                'language_id' => ['required_if:add_another_language,1', Rule::in([Language::EN])],
                'title' => ['required_if:add_another_language,1', 'nullable', 'string', 'max:255'],
                'content' => ['required_if:add_another_language,1', 'nullable', 'string'],
                'note' => ['nullable', 'string', 'max:5000'],
            ])->validate();
            if (Post::withTrashed()->where('written_id', $current->id)->exists()) {
                $this->invalid();
            }
            $slug = Str::slug($current->title) ?: 'written';
            $base = $slug;
            for ($suffix = 1; Post::withTrashed()->where('slug', $slug)->exists(); $suffix++) {
                $slug = $base.'-'.$current->id.'-'.$suffix;
            }
            $post = Post::create([
                'written_id' => $current->id, 'slug' => $slug, 'image' => $data['image'],
                'category_id' => Category::KARYA_TULIS, 'type_id' => Type::WRITTEN_WORK,
                'status_id' => Status::APPROVED, 'published_at' => null,
                'created_by' => $current->user_id, 'updated_by' => $actor->id,
            ]);
            $post->postTranslations()->create([
                'language_id' => Language::ID, 'title' => $current->title, 'content' => $current->content,
                'created_by' => $current->user_id, 'updated_by' => $actor->id,
            ]);
            if ($data['add_another_language']) {
                $post->postTranslations()->create([
                    'language_id' => Language::EN, 'title' => $data['title'], 'content' => $data['content'],
                    'created_by' => $current->user_id, 'updated_by' => $actor->id,
                ]);
            }
            $current->status_id = Status::APPROVED;
            $current->note = $data['note'] ?? null;
            $current->save();
            $this->history($actor, $current, $post, 'approve', Status::PENDING, Status::APPROVED, $data['note'] ?? null);
            $this->notifyAfterCommit($current->user_id, 'written.notifications.approved_title', 'written.notifications.approved_body');

            return $post;
        });
    }

    public function reject(User $actor, Written $written, array $data): void
    {
        $this->withWritten($actor, $written, 'review', function (User $actor, Written $current) use ($data): void {
            $data = Validator::make($data, [
                'status_id' => ['required', Rule::in(['rejected', 'revision_needed'])],
                'note' => ['required', 'string', 'max:5000'],
            ])->validate();
            if (Post::withTrashed()->where('written_id', $current->id)->exists()) {
                $this->invalid();
            }
            $to = $data['status_id'] === 'rejected' ? Status::REJECTED : Status::REVISION_NEEDED;
            $current->status_id = $to;
            $current->note = $data['note'];
            $current->save();
            $this->history($actor, $current, null, $data['status_id'] === 'rejected' ? 'reject' : 'revision', Status::PENDING, $to, $data['note']);
            $this->notifyAfterCommit($current->user_id, 'written.notifications.rejected_title', 'written.notifications.rejected_body', false);
        });
    }

    public function publish(User $actor, Post $post): Post
    {
        return $this->withPost($actor, $post, 'publish', function (User $actor, Post $current, ?Written $written): Post {
            if ($current->status_id === Status::PUBLISHED && $current->published_at && (! $written || ($written->status_id === Status::PUBLISHED && $written->published_at?->toDateString() === $current->published_at->toDateString()))) {
                return $current;
            }
            if (! in_array($current->status_id, [Status::PENDING, Status::APPROVED], true)
                || ($written && ($current->status_id !== Status::APPROVED || $written->status_id !== Status::APPROVED))) {
                $this->invalid();
            }
            $this->assertPublishable($current);
            $from = $current->status_id;
            $this->setPublished($current, $written, now(config('app.timezone'))->toDateString());
            $this->history($actor, $written, $current, 'publish', $from, Status::PUBLISHED);
            if ($written) {
                $this->notifyAfterCommit($written->user_id, 'post.notifications.published_title', 'post.notifications.published_body');
            }

            return $current;
        });
    }

    public function archive(User $actor, Post $post): Post
    {
        return $this->withPost($actor, $post, 'archive', function (User $actor, Post $current, ?Written $written): Post {
            if ($current->status_id === Status::ARCHIVED && (! $written || $written->status_id === Status::ARCHIVED)) {
                return $current;
            }
            if ($current->status_id !== Status::PUBLISHED || ($written && $written->status_id !== Status::PUBLISHED)) {
                $this->invalid();
            }
            $current->status_id = Status::ARCHIVED;
            $current->save();
            if ($written) {
                $written->status_id = Status::ARCHIVED;
                $written->save();
            }
            $this->history($actor, $written, $current, 'archive', Status::PUBLISHED, Status::ARCHIVED);

            return $current;
        });
    }

    public function repairPublicationDate(User $actor, Post $post, array $data): Post
    {
        return $this->withPost($actor, $post, 'repairPublicationDate', function (User $actor, Post $current, ?Written $written) use ($data): Post {
            $data = Validator::make($data, [
                'published_at' => ['required', 'date_format:Y-m-d', 'before_or_equal:'.now(config('app.timezone'))->toDateString()],
                'note' => ['required', 'string', 'max:5000'],
            ])->validate();
            if ($current->status_id !== Status::PUBLISHED || $current->published_at
                || ($written && ! in_array($written->status_id, [Status::APPROVED, Status::PUBLISHED], true))) {
                $this->invalid();
            }
            $this->assertPublishable($current);
            $writtenFrom = $written?->status_id;
            $this->setPublished($current, $written, $data['published_at']);
            $this->history($actor, $written, $current, 'repair_date', Status::PUBLISHED, Status::PUBLISHED, $data['note'], $writtenFrom);

            return $current;
        });
    }

    private function setPublished(Post $post, ?Written $written, string $date): void
    {
        $post->forceFill(['status_id' => Status::PUBLISHED, 'published_at' => $date])->save();
        if ($written) {
            $written->forceFill(['status_id' => Status::PUBLISHED, 'published_at' => $date])->save();
        }
    }

    private function assertPublishable(Post $post): void
    {
        if (! $post->postTranslations()->where('language_id', Language::ID)->where('title', '!=', '')->where('content', '!=', '')->exists()) {
            throw ValidationException::withMessages(['status' => __('editorial.translation_required')]);
        }
    }

    private function actor(User $actor): User
    {
        $current = User::find($actor->id);
        abort_unless($current && $current->isActive() && $current->hasVerifiedEmail(), 403);

        return $current;
    }

    private function withWritten(User $actor, Written $written, string $ability, callable $mutation): mixed
    {
        return DB::transaction(function () use ($actor, $written, $ability, $mutation) {
            $current = Written::withTrashed()->whereKey($written->id)->lockForUpdate()->firstOrFail();
            $actor = $this->actor($actor);
            Gate::forUser($actor)->authorize($ability, $current);

            return $mutation($actor, $current);
        }, 3);
    }

    private function withPost(User $actor, Post $post, string $ability, callable $mutation): Post
    {
        return DB::transaction(function () use ($actor, $post, $ability, $mutation): Post {
            // Always acquire Written before Post, matching approval lock order.
            $writtenId = Post::withTrashed()->whereKey($post->id)->value('written_id');
            $written = $writtenId ? Written::withTrashed()->whereKey($writtenId)->lockForUpdate()->firstOrFail() : null;
            $current = Post::withTrashed()->whereKey($post->id)->lockForUpdate()->firstOrFail();
            if ($current->written_id != $writtenId) {
                $this->invalid();
            }
            abort_if($current->trashed() || $written?->trashed(), 403);
            $actor = $this->actor($actor);
            Gate::forUser($actor)->authorize($ability, $current);

            return $mutation($actor, $current, $written);
        }, 3);
    }

    private function history(User $actor, ?Written $written, ?Post $post, string $action, ?int $from, int $to, ?string $note = null, ?int $writtenFrom = null): void
    {
        EditorialTransition::create([
            'actor_id' => $actor->id, 'actor_name' => $actor->name,
            'written_id' => $written?->id, 'post_id' => $post?->id,
            'action' => $action, 'from_status_id' => $from, 'to_status_id' => $to, 'note' => $note,
            'written_from_status_id' => $written ? ($writtenFrom ?? $from) : null,
            'publication_date' => $post?->published_at?->toDateString() ?? $written?->published_at?->toDateString(),
        ]);
    }

    private function notifyAfterCommit(int $userId, string $title, string $body, bool $success = true): void
    {
        $locale = app()->getLocale();
        DB::afterCommit(function () use ($userId, $title, $body, $locale, $success): void {
            try {
                $owner = User::find($userId);
                if ($owner) {
                    $notification = Notification::make()->title(__($title, [], $locale))->body(__($body, [], $locale));
                    ($success ? $notification->success() : $notification->danger())->sendToDatabase($owner);
                }
            } catch (Throwable $exception) {
                // A notification failure must not report a committed transition as rolled back.
                report($exception);
            }
        });
    }

    private function invalid(): never
    {
        throw ValidationException::withMessages(['status' => __('editorial.invalid_transition')]);
    }
}

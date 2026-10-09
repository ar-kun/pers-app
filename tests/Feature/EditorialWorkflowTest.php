<?php

namespace Tests\Feature;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Models\Category;
use App\Models\EditorialTransition;
use App\Models\Language;
use App\Models\Post;
use App\Models\Status;
use App\Models\Type;
use App\Models\User;
use App\Models\Written;
use App\Support\EditorialWorkflow;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use LogicException;
use RuntimeException;
use Tests\TestCase;

class EditorialWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->seed(DatabaseSeeder::class);
        app()->setLocale('id');
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
        Storage::fake('local');
        Storage::fake('public');
    }

    private function account(string $role = 'admin'): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    private function written(User $owner, int $status = Status::PENDING): Written
    {
        return Written::create(['user_id' => $owner->id, 'status_id' => $status, 'title' => 'Editorial fixture', 'content' => '<p>Reviewed content</p>', 'institution' => 'Fixture institution']);
    }

    private function approveData(): array
    {
        return ['image' => 'post/fixture.png', 'add_another_language' => 0, 'note' => 'Sources checked.'];
    }

    private function standalone(User $actor): Post
    {
        $post = app(EditorialWorkflow::class)->createPost($actor, ['slug' => 'standalone-'.User::count(), 'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS]);
        $post->postTranslations()->create(['language_id' => Language::ID, 'title' => 'Standalone', 'content' => '<p>Complete article</p>']);

        return $post;
    }

    private function publication(User $actor, Written $written): Post
    {
        $this->actingAs($actor);

        return app(EditorialWorkflow::class)->approve($actor, $written, $this->approveData());
    }

    public function test_real_create_form_is_pending_even_for_publisher_and_does_not_accept_workflow_payload(): void
    {
        $actor = $this->account();
        $this->actingAs($actor);
        Livewire::test(CreatePost::class)->fillForm([
            'slug' => 'created-pending', 'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS,
            'image' => UploadedFile::fake()->createWithContent('poster.png', file_get_contents(public_path('assets/images/logo-ummi.png'))),
            'postTranslations' => [['language_id' => Language::ID, 'title' => 'Pending post', 'content' => '<p>Article</p>']],
        ])->set('data.status_id', Status::PUBLISHED)->set('data.published_at', '2026-01-01')
            ->set('data.written_id', 999)->call('create')->assertHasNoFormErrors();
        $post = Post::sole();
        $this->assertSame(Status::PENDING, $post->status_id);
        $this->assertNull($post->published_at);
        $this->assertNull($post->written_id);
        $this->assertFalse(Post::publiclyVisible()->whereKey($post)->exists());
        $this->assertDatabaseHas('editorial_transitions', ['post_id' => $post->id, 'action' => 'create', 'actor_id' => $actor->id]);
        app(EditorialWorkflow::class)->publish($actor, $post);
        $this->assertTrue(Post::publiclyVisible()->whereKey($post)->exists());
        $this->assertSame(now()->toDateString(), $post->fresh()->published_at->toDateString());
    }

    public function test_service_creation_ignores_status_link_date_and_audit_fields(): void
    {
        $actor = $this->account();
        $post = app(EditorialWorkflow::class)->createPost($actor, [
            'slug' => 'forged-service-input', 'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS,
            'status_id' => Status::PUBLISHED, 'published_at' => now(), 'written_id' => 999,
            'created_by' => 999, 'deleted_by' => 999,
        ]);
        $this->assertSame(Status::PENDING, $post->status_id);
        $this->assertNull($post->published_at);
        $this->assertNull($post->written_id);
        $this->assertSame($actor->id, $post->created_by);
        $this->assertNull($post->deleted_by);
    }

    public function test_submit_revision_approval_publish_archive_records_a_complete_consistent_history(): void
    {
        $owner = $this->account('user');
        $reviewer = $this->account();
        $written = $this->written($owner, Status::DRAFT);
        $flow = app(EditorialWorkflow::class);
        $flow->submit($owner, $written);
        $flow->reject($reviewer, $written, ['status_id' => 'revision_needed', 'note' => 'Cite sources.']);
        $flow->submit($owner, $written);
        $this->assertNull($written->fresh()->note);
        $post = $this->publication($reviewer, $written);
        $this->assertNull($post->published_at);
        $this->assertSame(Status::APPROVED, $written->fresh()->status_id);
        $flow->publish($reviewer, $post);
        $this->assertSame(Status::PUBLISHED, $written->fresh()->status_id);
        $this->assertTrue($post->fresh()->published_at->equalTo($written->fresh()->published_at));
        $this->assertTrue(Post::publiclyVisible()->whereKey($post)->exists());
        $flow->archive($reviewer, $post);
        $this->assertSame(Status::ARCHIVED, $post->fresh()->status_id);
        $this->assertSame(Status::ARCHIVED, $written->fresh()->status_id);
        $this->assertFalse(Post::publiclyVisible()->whereKey($post)->exists());
        $this->assertSame(['submit', 'revision', 'submit', 'approve', 'publish', 'archive'], EditorialTransition::orderBy('id')->pluck('action')->all());
        $this->assertDatabaseHas('editorial_transitions', ['action' => 'revision', 'note' => 'Cite sources.', 'actor_id' => $reviewer->id, 'actor_name' => $reviewer->name]);
        $this->assertSame(3, $owner->notifications()->count());
    }

    public function test_second_approval_of_stale_pending_model_does_not_duplicate_publication_or_notification(): void
    {
        $owner = $this->account('user');
        $written = $this->written($owner);
        $reviewer = $this->account();
        $this->publication($reviewer, $written);
        try {
            app(EditorialWorkflow::class)->approve($reviewer, $written, $this->approveData());
            $this->fail('Stale approval accepted.');
        } catch (AuthorizationException) {
            $this->assertSame(1, Post::where('written_id', $written->id)->count());
            $this->assertSame(1, EditorialTransition::where('action', 'approve')->count());
            $this->assertSame(1, $owner->notifications()->count());
        }
    }

    public function test_existing_soft_deleted_publication_is_not_recreated(): void
    {
        $written = $this->written($this->account('user'));
        $reviewer = $this->account();
        $post = $this->publication($reviewer, $written);
        $post->delete();
        DB::table('writtens')->where('id', $written->id)->update(['status_id' => Status::PENDING]);
        try {
            app(EditorialWorkflow::class)->approve($reviewer, $written, $this->approveData());
            $this->fail('Soft-deleted publication was recreated.');
        } catch (ValidationException) {
            $this->assertSame(1, Post::withTrashed()->where('written_id', $written->id)->count());
        }
    }

    public function test_database_constraint_prevents_duplicate_written_publications(): void
    {
        $written = $this->written($this->account('user'));
        $post = $this->publication($this->account(), $written);
        $this->expectException(QueryException::class);
        Post::create(['slug' => 'duplicate-publication', 'written_id' => $written->id, 'category_id' => $post->category_id, 'type_id' => $post->type_id, 'status_id' => Status::APPROVED]);
    }

    public function test_publish_and_archive_replays_preserve_dates_history_and_notification_counts(): void
    {
        $owner = $this->account('user');
        $actor = $this->account();
        $post = $this->publication($actor, $this->written($owner));
        $flow = app(EditorialWorkflow::class);
        $flow->publish($actor, $post);
        $date = $post->fresh()->published_at->toDateString();
        $this->travel(2)->days();
        $flow->publish($actor, $post);
        $this->assertSame($date, $post->fresh()->published_at->toDateString());
        $this->assertSame(2, $owner->notifications()->count());
        $flow->archive($actor, $post);
        $flow->archive($actor, $post);
        $this->assertSame(1, EditorialTransition::where('action', 'publish')->count());
        $this->assertSame(1, EditorialTransition::where('action', 'archive')->count());
    }

    public function test_archived_publication_cannot_be_republished(): void
    {
        $actor = $this->account();
        $post = $this->standalone($actor);
        $flow = app(EditorialWorkflow::class);
        $flow->publish($actor, $post);
        $flow->archive($actor, $post);
        $this->expectException(AuthorizationException::class);
        $flow->publish($actor, $post);
    }

    public function test_invalid_archive_and_linked_state_mismatch_do_not_mutate(): void
    {
        $actor = $this->account();
        $written = $this->written($this->account('user'));
        $post = $this->publication($actor, $written);
        try {
            app(EditorialWorkflow::class)->archive($actor, $post);
            $this->fail('Unpublished archive accepted.');
        } catch (AuthorizationException) {
            $this->assertSame(Status::APPROVED, $post->fresh()->status_id);
        }
        DB::table('writtens')->where('id', $written->id)->update(['status_id' => Status::PENDING]);
        try {
            app(EditorialWorkflow::class)->publish($actor, $post);
            $this->fail('Linked mismatch was published.');
        } catch (ValidationException) {
            $this->assertSame(Status::APPROVED, $post->fresh()->status_id);
            $this->assertSame(Status::PENDING, $written->fresh()->status_id);
        }
    }

    public function test_failed_publish_between_post_and_written_rolls_back_both_history_and_notifications(): void
    {
        $owner = $this->account('user');
        $actor = $this->account();
        $written = $this->written($owner);
        $post = $this->publication($actor, $written);
        $dispatcher = Model::getEventDispatcher();
        $temporary = clone $dispatcher;
        $temporary->listen('eloquent.updating: '.Written::class, function (Written $record): void {
            if ($record->status_id === Status::PUBLISHED) {
                throw new RuntimeException('Injected Written save failure');
            }
        });
        Model::setEventDispatcher($temporary);
        try {
            app(EditorialWorkflow::class)->publish($actor, $post);
            $this->fail('Injected save failure was not raised.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Injected Written save failure', $exception->getMessage());
        } finally {
            Model::setEventDispatcher($dispatcher);
        }
        $this->assertSame(Status::APPROVED, $post->fresh()->status_id);
        $this->assertSame(Status::APPROVED, $written->fresh()->status_id);
        $this->assertNull($post->fresh()->published_at);
        $this->assertSame(0, EditorialTransition::where('action', 'publish')->count());
        $this->assertSame(1, $owner->notifications()->count());
    }

    public function test_outer_transaction_rollback_discards_publication_and_after_commit_notification(): void
    {
        $owner = $this->account('user');
        $actor = $this->account();
        $post = $this->publication($actor, $this->written($owner));
        try {
            DB::transaction(function () use ($actor, $post, $owner): void {
                app(EditorialWorkflow::class)->publish($actor, $post);
                $this->assertSame(1, $owner->notifications()->count());
                throw new RuntimeException('Outer rollback');
            });
        } catch (RuntimeException $exception) {
            $this->assertSame('Outer rollback', $exception->getMessage());
        }
        $this->assertSame(Status::APPROVED, $post->fresh()->status_id);
        $this->assertSame(1, $owner->notifications()->count());
        $this->assertSame(0, EditorialTransition::where('action', 'publish')->count());
    }

    public function test_approval_failure_after_creating_post_and_translations_rolls_back_everything(): void
    {
        $owner = $this->account('user');
        $written = $this->written($owner);
        $actor = $this->account();
        $dispatcher = Model::getEventDispatcher();
        $temporary = clone $dispatcher;
        $temporary->listen('eloquent.creating: '.EditorialTransition::class, fn () => throw new RuntimeException('History failure'));
        Model::setEventDispatcher($temporary);
        try {
            app(EditorialWorkflow::class)->approve($actor, $written, $this->approveData());
            $this->fail('History failure ignored.');
        } catch (RuntimeException $exception) {
            $this->assertSame('History failure', $exception->getMessage());
        } finally {
            Model::setEventDispatcher($dispatcher);
        }
        $this->assertDatabaseCount('posts', 0);
        $this->assertDatabaseCount('post_translations', 0);
        $this->assertDatabaseCount('editorial_transitions', 0);
        $this->assertSame(Status::PENDING, $written->fresh()->status_id);
        $this->assertSame(0, $owner->notifications()->count());
    }

    public function test_legacy_null_date_can_be_repaired_with_reason_and_linked_written_synchronization(): void
    {
        $actor = $this->account();
        $written = $this->written($this->account('user'));
        $post = $this->publication($actor, $written);
        DB::table('posts')->where('id', $post->id)->update(['status_id' => Status::PUBLISHED, 'published_at' => null]);
        $flow = app(EditorialWorkflow::class);
        $flow->repairPublicationDate($actor, $post, ['published_at' => '2026-01-02', 'note' => 'Verified legacy publication date.']);
        $this->assertSame('2026-01-02', $post->fresh()->published_at->toDateString());
        $this->assertSame('2026-01-02', $written->fresh()->published_at->toDateString());
        $this->assertSame(Status::PUBLISHED, $written->fresh()->status_id);
        $this->assertDatabaseHas('editorial_transitions', ['action' => 'repair_date', 'note' => 'Verified legacy publication date.']);
        $this->assertTrue(Post::publiclyVisible()->whereKey($post)->exists());
    }

    public function test_legacy_date_repair_rejects_future_date_and_empty_reason(): void
    {
        $actor = $this->account();
        $post = $this->standalone($actor);
        DB::table('posts')->where('id', $post->id)->update(['status_id' => Status::PUBLISHED]);
        foreach ([['published_at' => now()->addDay()->toDateString(), 'note' => 'Future'], ['published_at' => now()->toDateString(), 'note' => '']] as $data) {
            try {
                app(EditorialWorkflow::class)->repairPublicationDate($actor, $post, $data);
                $this->fail('Invalid repair accepted.');
            } catch (ValidationException) {
                $this->assertNull($post->fresh()->published_at);
            }
        }
    }

    public function test_published_model_cannot_be_saved_without_a_date(): void
    {
        $actor = $this->account();
        $post = $this->standalone($actor);
        try {
            $post->update(['status_id' => Status::PUBLISHED]);
            $this->fail('Null publication date accepted.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('published_at', $exception->errors());
            $this->assertSame(Status::PENDING, $post->fresh()->status_id);
        }
    }

    public function test_missing_indonesian_translation_cannot_publish(): void
    {
        $actor = $this->account();
        $post = $this->standalone($actor);
        $post->postTranslations()->delete();
        $this->expectException(ValidationException::class);
        app(EditorialWorkflow::class)->publish($actor, $post);
    }

    public function test_contributors_and_revoked_publishers_cannot_publish_even_with_cached_models(): void
    {
        $actor = $this->account();
        $post = $this->standalone($actor);
        $actor->load('roles');
        $actor->fresh()->syncRoles(['user']);
        $this->assertFalse(Gate::forUser($actor->fresh())->allows('publish', $post));
        $this->expectException(AuthorizationException::class);
        app(EditorialWorkflow::class)->publish($actor, $post);
    }

    public function test_deleted_or_unverified_actor_cannot_publish(): void
    {
        $actor = $this->account();
        $post = $this->standalone($actor);
        $actor->forceFill(['email_verified_at' => null])->save();
        $this->assertFalse(Gate::forUser($actor->fresh())->allows('publish', $post));
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(EditorialWorkflow::class)->publish($actor, $post);
    }

    public function test_update_post_does_not_accept_workflow_fields_or_change_written_link(): void
    {
        $actor = $this->account();
        $written = $this->written($this->account('user'));
        $post = $this->publication($actor, $written);
        app(EditorialWorkflow::class)->updatePost($actor, $post, ['status_id' => Status::PUBLISHED, 'published_at' => now(), 'written_id' => null, 'created_by' => 999, 'image' => 'updated.png']);
        $this->assertSame(Status::APPROVED, $post->fresh()->status_id);
        $this->assertNull($post->fresh()->published_at);
        $this->assertSame($written->id, $post->fresh()->written_id);
        $this->assertSame('updated.png', $post->fresh()->image);
    }

    public function test_linked_publication_cannot_be_deleted_restored_or_replicated_via_policy(): void
    {
        $actor = $this->account('super_admin');
        $post = $this->publication($actor, $this->written($this->account('user')));
        $this->assertFalse(Gate::forUser($actor)->allows('delete', $post));
        $this->assertFalse(Gate::forUser($actor)->allows('forceDelete', $post));
        $this->assertFalse(Gate::forUser($actor)->allows('restore', $post));
        $this->assertFalse(Gate::forUser($actor)->allows('replicate', $post));
    }

    public function test_review_note_and_secondary_language_are_validated_server_side(): void
    {
        $actor = $this->account();
        $written = $this->written($this->account('user'));
        try {
            app(EditorialWorkflow::class)->reject($actor, $written, ['status_id' => 'published', 'note' => 'Forged']);
            $this->fail('Forged rejection status accepted.');
        } catch (ValidationException) {
            $this->assertSame(Status::PENDING, $written->fresh()->status_id);
        }
        try {
            app(EditorialWorkflow::class)->approve($actor, $written, [...$this->approveData(), 'add_another_language' => 1, 'language_id' => Language::ID, 'title' => 'Duplicate language', 'content' => '<p>Text</p>']);
            $this->fail('Duplicate source language accepted.');
        } catch (ValidationException) {
            $this->assertDatabaseCount('posts', 0);
        }
    }

    public function test_preflight_is_read_only_and_reports_legacy_missing_dates_and_mismatches(): void
    {
        $actor = $this->account();
        $post = $this->publication($actor, $this->written($this->account('user')));
        $this->artisan('editorial:check')->assertSuccessful();
        DB::table('posts')->where('id', $post->id)->update(['status_id' => Status::PUBLISHED]);
        $this->artisan('editorial:check')->expectsOutput('published_posts_without_date: 1')
            ->expectsOutput('linked_mismatches: 1')->assertFailed();
        $this->assertNull($post->fresh()->published_at);
        $this->assertSame(1, EditorialTransition::count());
    }

    public function test_migration_rejects_legacy_duplicates_before_changing_any_schema_or_records(): void
    {
        Schema::table('posts', fn (Blueprint $table) => $table->dropUnique('posts_written_publication_unique'));
        $written = $this->written($this->account('user'));
        $post = $this->publication($this->account(), $written);
        Post::create(['slug' => 'legacy-duplicate', 'written_id' => $written->id, 'category_id' => $post->category_id, 'type_id' => $post->type_id, 'status_id' => Status::APPROVED]);
        $migration = require database_path('migrations/2026_10_09_120000_add_editorial_history_and_unique_written_publication.php');
        try {
            $migration->up();
            $this->fail('Duplicate legacy migration accepted.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Duplicate Written publications', $exception->getMessage());
            $this->assertDatabaseCount('posts', 2);
            $this->assertFalse(Schema::hasIndex('posts', 'posts_written_publication_unique'));
        }
    }

    public function test_legacy_written_with_a_publication_cannot_be_edited_deleted_or_resubmitted_as_a_draft(): void
    {
        $owner = $this->account('user');
        $written = $this->written($owner, Status::DRAFT);
        Post::create(['written_id' => $written->id, 'slug' => 'legacy-linked-draft', 'category_id' => Category::KARYA_TULIS, 'type_id' => Type::WRITTEN_WORK, 'status_id' => Status::APPROVED]);
        foreach (['update', 'delete', 'submit'] as $ability) {
            $this->assertFalse(Gate::forUser($owner)->allows($ability, $written));
        }
        $this->expectException(AuthorizationException::class);
        app(EditorialWorkflow::class)->submit($owner, $written);
    }

    public function test_history_cannot_be_edited_or_deleted_through_model(): void
    {
        $actor = $this->account();
        $this->standalone($actor);
        $history = EditorialTransition::sole();
        try {
            $history->update(['note' => 'Changed history']);
            $this->fail('History changed.');
        } catch (LogicException) {
            $this->assertNull($history->fresh()->note);
        }
        $this->expectException(LogicException::class);
        $history->delete();
    }
}

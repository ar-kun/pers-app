<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\Register;
use App\Filament\PersUser\Pages\ShowPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Filament\Resources\Posts\Pages\ViewPost;
use App\Filament\Resources\Writtens\Pages\CreateWritten;
use App\Filament\Resources\Writtens\Pages\ListWrittens;
use App\Filament\Resources\Writtens\Pages\ViewWritten;
use App\Models\Category;
use App\Models\EditorialTransition;
use App\Models\Post;
use App\Models\Status;
use App\Models\Type;
use App\Models\User;
use App\Models\Written;
use App\Support\EditorialWorkflow;
use Database\Seeders\DatabaseSeeder;
use Filament\Auth\Notifications\VerifyEmail;
use Filament\Facades\Filament;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class StageTwoEditorialIntegrationTest extends TestCase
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

    private function publication(User $reviewer): Post
    {
        $owner = $this->account('user');
        $written = Written::create(['user_id' => $owner->id, 'status_id' => Status::PENDING, 'title' => 'Integration fixture', 'content' => '<p>Complete article</p>']);

        return app(EditorialWorkflow::class)->approve($reviewer, $written, ['image' => 'fixture.png', 'add_another_language' => 0]);
    }

    public function test_registered_contributor_can_verify_submit_get_reviewed_and_be_published_then_archived_through_real_pages(): void
    {
        $dispatcher = Notification::getFacadeRoot();
        Notification::fake();
        Livewire::test(Register::class)->fillForm([
            'name' => 'Registered writer', 'email' => 'writer@example.test',
            'password' => 'Registered-92!', 'passwordConfirmation' => 'Registered-92!',
        ])->call('register')->assertHasNoFormErrors();
        $owner = User::where('email', 'writer@example.test')->sole();
        $this->get(CreateWritten::getUrl())->assertRedirect(Filament::getPanel('manage')->getEmailVerificationPromptUrl());
        Notification::assertSentTo($owner, VerifyEmail::class, function (VerifyEmail $notification) use ($owner): bool {
            $this->actingAs($owner)->get($notification->url)->assertRedirect();

            return true;
        });
        Notification::swap($dispatcher);
        $this->actingAs($owner->fresh());
        Livewire::test(CreateWritten::class)->fillForm([
            'title' => 'Registered editorial journey', 'institution' => 'Fixture institution', 'content' => '<p>Original contribution</p>',
        ])->call('create')->assertHasNoFormErrors();
        $written = Written::sole();
        Livewire::test(ViewWritten::class, ['record' => $written->id])->callAction('submit')->assertHasNoActionErrors();
        $reviewer = $this->account();
        $this->actingAs($reviewer);
        Livewire::test(ListWrittens::class)->assertCanSeeTableRecords([$written]);
        Livewire::test(ViewWritten::class, ['record' => $written->id])->callAction('approve', [
            'image' => UploadedFile::fake()->createWithContent('poster.png', file_get_contents(public_path('assets/images/logo-ummi.png'))),
            'add_another_language' => 0, 'note' => 'Ready to publish.',
        ])->assertHasNoActionErrors();
        $post = Post::sole();
        Livewire::test(ListPosts::class)->callTableAction('publish', $post)->assertHasNoTableActionErrors();
        $this->assertSame(Status::PUBLISHED, $post->fresh()->status_id);
        $this->assertSame(Status::PUBLISHED, $written->fresh()->status_id);
        $this->assertTrue(Post::publiclyVisible()->whereKey($post)->exists());
        Livewire::test(ViewPost::class, ['record' => $post->id])->assertSee('Ready to publish.')
            ->callAction('archive')->assertHasNoActionErrors();
        $this->assertSame(Status::ARCHIVED, $written->fresh()->status_id);
        $this->assertSame(['submit', 'approve', 'publish', 'archive'], EditorialTransition::orderBy('id')->pluck('action')->all());
        $this->assertSame(2, $owner->notifications()->count());
        $this->artisan('editorial:check')->assertSuccessful();
        auth()->logout();
        Filament::setCurrentPanel(Filament::getPanel('persUser'));
        Filament::bootCurrentPanel();
        $this->get(ShowPost::getUrl(['slug' => $post->slug]))->assertNotFound();
    }

    public function test_legacy_date_repair_table_action_persists_audited_date_and_hides_after_repair(): void
    {
        $reviewer = $this->account();
        $this->actingAs($reviewer);
        $post = $this->publication($reviewer);
        DB::table('posts')->where('id', $post->id)->update(['status_id' => Status::PUBLISHED]);
        Livewire::test(ListPosts::class)->callTableAction('repairPublicationDate', $post->fresh(), [
            'published_at' => '2026-01-02', 'note' => 'Checked publication record.',
        ])->assertHasNoTableActionErrors();
        $this->assertSame('2026-01-02', $post->fresh()->published_at->toDateString());
        $this->assertDatabaseHas('editorial_transitions', [
            'action' => 'repair_date', 'publication_date' => '2026-01-02', 'written_from_status_id' => Status::APPROVED,
        ]);
        Livewire::test(ListPosts::class)->assertTableActionHidden('repairPublicationDate', $post->fresh());
    }

    public function test_review_capability_does_not_grant_publication_or_archive_actions(): void
    {
        $reviewer = User::factory()->create();
        $reviewer->givePermissionTo(['review_writtens', 'ViewAny:Post', 'View:Post']);
        $this->actingAs($reviewer);
        $post = $this->publication($reviewer);
        Livewire::test(ListPosts::class)->assertTableActionHidden('publish', $post)
            ->call('mountAction', 'publish', [], ['table' => true, 'recordKey' => (string) $post->id])
            ->call('callMountedAction');
        $this->assertSame(Status::APPROVED, $post->fresh()->status_id);
        $this->assertNull($post->fresh()->published_at);
    }

    public function test_mixed_bulk_delete_preserves_linked_publication_and_deletes_only_standalone(): void
    {
        $root = $this->account('super_admin');
        $this->actingAs($root);
        $linked = $this->publication($root);
        $standalone = app(EditorialWorkflow::class)->createPost($root, ['slug' => 'standalone', 'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS]);
        Livewire::test(ListPosts::class)->callTableBulkAction('delete', [$linked, $standalone]);
        $this->assertNotNull($linked->fresh());
        $this->assertSoftDeleted('posts', ['id' => $standalone->id]);
        $this->assertSame(Status::APPROVED, $linked->written->fresh()->status_id);
    }

    public function test_review_note_is_rendered_as_text_in_current_note_and_history(): void
    {
        $owner = $this->account('user');
        $reviewer = $this->account();
        $written = Written::create(['user_id' => $owner->id, 'status_id' => Status::PENDING, 'title' => 'Note safety', 'content' => '<p>Article</p>']);
        $note = '<img src=x onerror="alert(1)"><script>alert(2)</script>';
        app(EditorialWorkflow::class)->reject($reviewer, $written, ['status_id' => 'revision_needed', 'note' => $note]);
        $this->actingAs($owner);
        Livewire::test(ViewWritten::class, ['record' => $written->id])->assertSee($note)->assertDontSee($note, false);
    }

    public function test_failed_archive_rolls_back_post_written_and_history(): void
    {
        $actor = $this->account();
        $post = $this->publication($actor);
        app(EditorialWorkflow::class)->publish($actor, $post);
        $dispatcher = Model::getEventDispatcher();
        $temporary = clone $dispatcher;
        $temporary->listen('eloquent.updating: '.Written::class, function (Written $record): void {
            if ($record->status_id === Status::ARCHIVED) {
                throw new RuntimeException('Injected archive failure');
            }
        });
        Model::setEventDispatcher($temporary);
        try {
            app(EditorialWorkflow::class)->archive($actor, $post);
            $this->fail('Archive failure ignored.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Injected archive failure', $exception->getMessage());
        } finally {
            Model::setEventDispatcher($dispatcher);
        }
        $this->assertSame(Status::PUBLISHED, $post->fresh()->status_id);
        $this->assertSame(Status::PUBLISHED, $post->written->fresh()->status_id);
        $this->assertSame(0, EditorialTransition::where('action', 'archive')->count());
    }

    public function test_factory_never_generates_published_posts_without_a_date(): void
    {
        $this->account();
        $posts = Post::factory()->count(20)->create();
        $this->assertSame(20, $posts->count());
        $this->assertSame(0, Post::where('status_id', Status::PUBLISHED)->whereNull('published_at')->count());
    }
}

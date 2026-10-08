<?php

namespace Tests\Feature;

use App\Filament\Resources\Writtens\Pages\EditWritten;
use App\Filament\Resources\Writtens\Pages\ListWrittens;
use App\Filament\Resources\Writtens\Pages\ViewWritten;
use App\Filament\Resources\Writtens\WrittenResource;
use App\Models\Post;
use App\Models\Status;
use App\Models\User;
use App\Models\Written;
use App\Support\WrittenActions;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class WrittenAccessReviewQueueTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->seed(DatabaseSeeder::class);
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
    }

    private function account(string $role = 'user'): User
    {
        $actor = User::factory()->create();
        $actor->assignRole($role);

        return $actor;
    }

    private function written(User $owner, int $status = Status::DRAFT, string $title = 'Access fixture'): Written
    {
        return Written::create([
            'user_id' => $owner->id, 'status_id' => $status, 'title' => $title,
            'content' => '<p>Private editorial fixture</p>', 'author_name' => $owner->name,
            'institution' => 'Fixture institution',
        ]);
    }

    public static function ownerStates(): array
    {
        return [
            'draft' => [Status::DRAFT, true],
            'revision' => [Status::REVISION_NEEDED, true],
            'pending' => [Status::PENDING, false],
            'approved' => [Status::APPROVED, false],
            'published' => [Status::PUBLISHED, false],
            'rejected' => [Status::REJECTED, false],
            'archived' => [Status::ARCHIVED, false],
        ];
    }

    #[DataProvider('ownerStates')]
    public function test_owner_access_depends_on_current_state_including_edit_url(int $state, bool $editable): void
    {
        $owner = $this->account();
        $written = $this->written($owner, $state);
        $this->actingAs($owner);
        $this->assertTrue(Gate::allows('view', $written));
        foreach (['update', 'delete', 'submit'] as $ability) {
            $this->assertSame($editable, Gate::allows($ability, $written), $ability);
        }
        $this->get(ViewWritten::getUrl(['record' => $written]))->assertOk();
        $response = $this->get(EditWritten::getUrl(['record' => $written]));
        $editable ? $response->assertOk() : $response->assertForbidden();
        if (! $editable) {
            Livewire::test(EditWritten::class, ['record' => $written->id])->assertForbidden();
        }
    }

    public function test_contributor_cannot_discover_other_owners_through_list_search_binding_or_urls(): void
    {
        $owner = $this->account();
        $other = $this->account();
        $own = $this->written($owner, Status::DRAFT, 'Discover own fixture');
        $foreign = $this->written($other, Status::PENDING, 'Discover private fixture');
        $foreignDraft = $this->written($other, Status::DRAFT, 'Discover draft fixture');
        $this->actingAs($owner);
        Livewire::test(ListWrittens::class)->assertCanSeeTableRecords([$own])
            ->assertCanNotSeeTableRecords([$foreign, $foreignDraft])
            ->searchTable('Discover private')->assertCountTableRecords(0);
        $this->assertSame([$own->id], WrittenResource::getGlobalSearchEloquentQuery()->pluck('id')->all());
        $this->assertCount(1, WrittenResource::getGlobalSearchResults('Discover'));
        foreach ([$foreign, $foreignDraft] as $written) {
            $this->get(ViewWritten::getUrl(['record' => $written]))->assertNotFound();
            $this->get(EditWritten::getUrl(['record' => $written]))->assertNotFound();
        }
    }

    public function test_admin_reviewer_queue_shows_other_pending_work_but_not_locked_or_private_work(): void
    {
        $owner = $this->account();
        $admin = $this->account('admin');
        $pending = $this->written($owner, Status::PENDING, 'Reviewer pending fixture');
        $private = collect([Status::DRAFT, Status::REVISION_NEEDED, Status::APPROVED, Status::PUBLISHED, Status::REJECTED, Status::ARCHIVED])
            ->map(fn (int $state) => $this->written($owner, $state));
        $this->actingAs($admin);
        Livewire::test(ListWrittens::class)->assertSet('activeTab', __('written.tabs.writtens_submission'))
            ->assertCanSeeTableRecords([$pending])->assertCanNotSeeTableRecords($private);
        $this->get(ViewWritten::getUrl(['record' => $pending]))->assertOk();
        $this->get(EditWritten::getUrl(['record' => $pending]))->assertForbidden();
        $this->assertFalse(Gate::allows('delete', $pending));
        foreach ($private as $written) {
            $this->assertFalse(Gate::allows('view', $written));
            $this->get(ViewWritten::getUrl(['record' => $written]))->assertNotFound();
        }
        $this->assertSame([$pending->id], WrittenResource::getGlobalSearchEloquentQuery()->pluck('id')->all());
        Livewire::test(ListWrittens::class)->set('activeTab', __('written.tabs.all_writtens'))
            ->assertCanNotSeeTableRecords($private);
    }

    public function test_review_capability_alone_grants_queue_read_access_without_create_or_edit_permissions(): void
    {
        $reviewer = User::factory()->create();
        $reviewer->givePermissionTo('review_writtens');
        $pending = $this->written($this->account(), Status::PENDING);
        $this->actingAs($reviewer);
        $this->assertTrue(Gate::allows('viewAny', Written::class));
        $this->assertFalse(Gate::allows('create', Written::class));
        Livewire::test(ListWrittens::class)->assertCanSeeTableRecords([$pending]);
        Livewire::test(ViewWritten::class, ['record' => $pending->id])->assertActionVisible('reject');
        $this->assertFalse(Gate::allows('update', $pending));
    }

    public function test_root_read_override_does_not_override_owner_state_or_retention_denials(): void
    {
        $root = $this->account('super_admin');
        $foreign = $this->written($this->account());
        $locked = $this->written($root, Status::PUBLISHED);
        $this->actingAs($root);
        foreach ([$foreign, $locked] as $written) {
            $this->assertTrue(Gate::allows('view', $written));
            foreach (['update', 'delete', 'submit', 'forceDelete'] as $ability) {
                $this->assertFalse(Gate::allows($ability, $written));
            }
            $this->get(EditWritten::getUrl(['record' => $written]))->assertForbidden();
        }
        $this->assertFalse(Gate::allows('forceDeleteAny', Written::class));
    }

    public function test_actual_owner_edit_preserves_owner_and_state(): void
    {
        $owner = $this->account();
        $written = $this->written($owner);
        $this->actingAs($owner);
        Livewire::test(EditWritten::class, ['record' => $written->id])->fillForm(['title' => 'Edited owner fixture'])
            ->call('save')->assertHasNoFormErrors();
        $this->assertSame('Edited owner fixture', $written->fresh()->title);
        app(WrittenActions::class)->update($owner, $written, [
            'title' => 'Safe fields only', 'user_id' => $this->account()->id, 'status_id' => Status::PUBLISHED,
            'published_at' => now(), 'note' => 'Forged reviewer note',
        ]);
        $written->refresh();
        $this->assertSame($owner->id, $written->user_id);
        $this->assertSame(Status::DRAFT, $written->status_id);
        $this->assertNull($written->published_at);
        $this->assertNull($written->note);
    }

    public function test_stale_edit_page_cannot_save_after_submission(): void
    {
        $owner = $this->account();
        $written = $this->written($owner);
        $this->actingAs($owner);
        $page = Livewire::test(EditWritten::class, ['record' => $written->id])->fillForm(['title' => 'Stale overwrite']);
        DB::table('writtens')->where('id', $written->id)->update(['status_id' => Status::PENDING]);
        $page->call('save')->assertForbidden();
        $this->assertSame('Access fixture', $written->fresh()->title);
    }

    public function test_mutation_service_rechecks_persisted_state_even_with_a_cached_model(): void
    {
        $owner = $this->account();
        $written = $this->written($owner);
        $this->actingAs($owner);
        DB::table('writtens')->where('id', $written->id)->update(['status_id' => Status::PENDING]);
        $this->expectException(AuthorizationException::class);
        app(WrittenActions::class)->update($owner, $written, ['title' => 'Cached-model bypass']);
    }

    public function test_mutation_service_rechecks_persisted_ownership(): void
    {
        $owner = $this->account();
        $written = $this->written($owner);
        $other = $this->account();
        $this->actingAs($owner);
        DB::table('writtens')->where('id', $written->id)->update(['user_id' => $other->id]);
        $this->expectException(AuthorizationException::class);
        app(WrittenActions::class)->delete($owner, $written);
    }

    public function test_bulk_delete_checks_every_record_and_keeps_pending_and_foreign_records(): void
    {
        $admin = $this->account('admin');
        $ownDraft = $this->written($admin);
        $ownPending = $this->written($admin, Status::PENDING);
        $foreignPending = $this->written($this->account(), Status::PENDING);
        $this->actingAs($admin);
        Livewire::test(ListWrittens::class)->set('activeTab', null)
            ->callTableBulkAction('delete', [$ownDraft, $ownPending, $foreignPending]);
        $this->assertSoftDeleted($ownDraft);
        $this->assertNotSoftDeleted($ownPending);
        $this->assertNotSoftDeleted($foreignPending);
    }

    public function test_trashed_records_are_only_visible_in_authorized_root_restore_flow(): void
    {
        $owner = $this->account();
        $written = $this->written($owner);
        $written->delete();
        $this->actingAs($owner);
        $this->get(ViewWritten::getUrl(['record' => $written]))->assertNotFound();
        Livewire::test(ListWrittens::class)->set('tableFilters', ['trashed' => ['value' => true]])->assertCanNotSeeTableRecords([$written]);
        $this->assertFalse(Gate::allows('restore', $written));
        $root = $this->account('super_admin');
        $this->actingAs($root);
        Livewire::test(ListWrittens::class)->set('activeTab', __('written.tabs.all_writtens'))
            ->filterTable('trashed', true)->assertCanSeeTableRecords([$written]);
        Livewire::test(ViewWritten::class, ['record' => $written->id])->callAction('restore')->assertHasNoActionErrors();
        $this->assertNotSoftDeleted($written);
        $this->assertSame(Status::DRAFT, $written->fresh()->status_id);
    }

    public function test_unverified_and_deleted_actors_do_not_get_written_access_even_as_root(): void
    {
        $actor = $this->account('super_admin');
        $written = $this->written($actor);
        $actor->forceFill(['email_verified_at' => null])->save();
        $this->actingAs($actor);
        $this->assertFalse(Gate::allows('viewAny', Written::class));
        $this->assertFalse(Gate::allows('update', $written));
        $this->assertSame(0, WrittenResource::getEloquentQuery()->count());
        $actor->forceFill(['email_verified_at' => now()])->save();
        $this->account('super_admin');
        $actor->delete();
        $this->assertFalse(Gate::allows('view', $written));
        $this->assertSame(0, WrittenResource::getEloquentQuery()->count());
    }

    public function test_submit_and_forged_contributor_review_respect_capabilities(): void
    {
        $owner = $this->account();
        $written = $this->written($owner, Status::REVISION_NEEDED);
        $this->actingAs($owner);
        Livewire::test(ViewWritten::class, ['record' => $written->id])->callAction('submit')->assertHasNoActionErrors();
        $this->assertSame(Status::PENDING, $written->fresh()->status_id);
        Livewire::test(ViewWritten::class, ['record' => $written->id])->assertActionHidden('reject')
            ->call('mountAction', 'reject')->call('callMountedAction');
        $this->assertSame(Status::PENDING, $written->fresh()->status_id);
        $this->assertDatabaseCount('posts', 0);
    }

    public function test_reviewer_can_request_revision_for_another_contributor(): void
    {
        $owner = $this->account();
        $written = $this->written($owner, Status::PENDING);
        $this->actingAs($this->account('admin'));
        Livewire::test(ViewWritten::class, ['record' => $written->id])->callAction('reject', [
            'status_id' => 'revision_needed', 'note' => 'Please clarify the sources.',
        ])->assertHasNoActionErrors()->assertRedirect(WrittenResource::getUrl('index'));
        $this->assertSame(Status::REVISION_NEEDED, $written->fresh()->status_id);
        $this->assertSame('Please clarify the sources.', $written->fresh()->note);
        $this->assertSame(1, $owner->notifications()->count());
    }

    public function test_reviewer_can_approve_another_contributors_pending_work(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $owner = $this->account();
        $written = $this->written($owner, Status::PENDING);
        $this->actingAs($this->account('admin'));
        Livewire::test(ViewWritten::class, ['record' => $written->id])->callAction('approve', [
            'image' => UploadedFile::fake()->createWithContent('fixture.png', file_get_contents(public_path('assets/images/logo-ummi.png'))),
            'add_another_language' => 0,
        ])->assertHasNoActionErrors()->assertRedirect(WrittenResource::getUrl('index'));
        $this->assertSame(Status::APPROVED, $written->fresh()->status_id);
        $post = Post::where('written_id', $written->id)->sole();
        $this->assertSame($owner->id, $post->created_by);
        $this->assertSame($written->title, $post->postTranslations()->sole()->title);
    }

    public function test_review_rechecks_current_state_and_does_not_run_a_stale_decision(): void
    {
        $written = $this->written($this->account(), Status::PENDING);
        $reviewer = $this->account('admin');
        $this->actingAs($reviewer);
        DB::table('writtens')->where('id', $written->id)->update(['status_id' => Status::APPROVED]);
        $this->expectException(AuthorizationException::class);
        app(WrittenActions::class)->review($reviewer, $written, function (): void {
            $this->fail('A stale review decision was executed.');
        });
    }

    public function test_review_rechecks_revoked_capability_instead_of_the_cached_actor(): void
    {
        $written = $this->written($this->account(), Status::PENDING);
        $reviewer = User::factory()->create();
        $reviewer->givePermissionTo('review_writtens');
        $this->actingAs($reviewer);
        $this->assertTrue(Gate::allows('review', $written));
        $reviewer->revokePermissionTo('review_writtens');
        $this->expectException(AuthorizationException::class);
        app(WrittenActions::class)->review($reviewer, $written, function (): void {
            $this->fail('A revoked reviewer executed a decision.');
        });
    }
}

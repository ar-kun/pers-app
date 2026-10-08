<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Users\Pages\ListUsers;
use App\Filament\Resources\Users\RelationManagers\RolesRelationManager;
use App\Models\Category;
use App\Models\Post;
use App\Models\Status;
use App\Models\Type;
use App\Models\User;
use App\Models\Written;
use App\Support\UserLifecycle;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use STS\FilamentImpersonate\Actions\Impersonate;
use Tests\TestCase;

class StageOneAccountSecurityTest extends TestCase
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

    private function account(string $role): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);

        return $user;
    }

    public function test_admin_cannot_update_delete_or_impersonate_root_including_direct_edit_url(): void
    {
        $root = $this->account('super_admin');
        $admin = $this->account('admin');
        $this->actingAs($admin);
        $this->assertFalse(Gate::allows('update', $root));
        $this->assertFalse(Gate::allows('delete', $root));
        $this->assertFalse($root->canBeImpersonated());
        $this->assertFalse(Impersonate::make()->impersonate($root));
        $this->get(EditUser::getUrl(['record' => $root]))->assertForbidden();
        Livewire::test(EditUser::class, ['record' => $root->id])->assertForbidden();
        $this->assertSame($root->email, $root->fresh()->email);
    }

    public function test_admin_bulk_delete_skips_root_and_self_but_soft_deletes_ordinary_target(): void
    {
        $root = $this->account('super_admin');
        $admin = $this->account('admin');
        $target = $this->account('user');
        $this->actingAs($admin);
        Livewire::test(ListUsers::class)->callTableBulkAction('delete', [$root, $admin, $target]);
        $this->assertNotNull($root->fresh());
        $this->assertNotNull($admin->fresh());
        $this->assertSoftDeleted('users', ['id' => $target->id]);
    }

    public function test_root_can_update_ordinary_account_through_real_form(): void
    {
        $root = $this->account('super_admin');
        $target = $this->account('user');
        $this->actingAs($root);
        Livewire::test(EditUser::class, ['record' => $target->id])->fillForm([
            'name' => 'Updated fixture', 'email' => 'updated@example.test', 'password' => 'Updated-Fixture-92!',
        ])->call('save')->assertHasNoFormErrors();
        $this->assertSame('updated@example.test', $target->fresh()->email);
    }

    public function test_admin_cannot_assign_root_or_create_edit_roles_even_with_permissions(): void
    {
        $admin = $this->account('admin');
        $target = $this->account('user');
        $role = Role::findByName('super_admin');
        $admin->givePermissionTo(['Create:Role', 'Update:Role', 'Delete:Role']);
        $this->actingAs($admin);
        $this->assertFalse(Gate::allows('create', Role::class));
        $this->assertFalse(Gate::allows('update', $role));
        Livewire::test(RolesRelationManager::class, ['ownerRecord' => $target, 'pageClass' => EditUser::class])
            ->assertTableActionHidden('attach');
        $this->assertFalse($target->fresh()->hasRole('super_admin'));
        Livewire::test(RolesRelationManager::class, ['ownerRecord' => $target, 'pageClass' => EditUser::class])
            ->call('mountAction', 'attach', [], ['table' => true])
            ->call('callMountedAction', ['recordId' => $role->id]);
        $this->assertFalse($target->fresh()->hasRole('super_admin'));
        try {
            app(UserLifecycle::class)->attach($admin, $target, $role);
            $this->fail('Unauthorized role grant accepted.');
        } catch (AuthorizationException $e) {
            $this->assertFalse($target->fresh()->hasRole('super_admin'));
        }
    }

    public function test_root_can_attach_and_detach_role_via_relation_manager(): void
    {
        $root = $this->account('super_admin');
        $target = $this->account('user');
        $role = Role::findByName('admin');
        $this->actingAs($root);
        Livewire::test(RolesRelationManager::class, ['ownerRecord' => $target, 'pageClass' => EditUser::class])
            ->callTableAction('attach', null, ['recordId' => $role->id]);
        $this->assertTrue($target->fresh()->hasRole('admin'));
        Livewire::test(RolesRelationManager::class, ['ownerRecord' => $target->fresh(), 'pageClass' => EditUser::class])
            ->callTableAction('detach', $role);
        $this->assertFalse($target->fresh()->hasRole('admin'));
    }

    public function test_final_root_cannot_be_deleted_or_detached_even_with_gate_interception(): void
    {
        $root = $this->account('super_admin');
        $this->actingAs($root);
        $this->assertFalse(Gate::allows('delete', $root));
        $this->assertFalse(Gate::allows('forceDelete', $root));
        $this->assertFalse(Gate::allows('delete', Role::findByName('super_admin')));
        try {
            $root->delete();
            $this->fail('Final root was deleted.');
        } catch (ValidationException $e) {
            $this->assertNotNull($root->fresh());
        }
        try {
            app(UserLifecycle::class)->detach($root, $root, Role::findByName('super_admin'));
            $this->fail('Final root role was detached.');
        } catch (ValidationException $e) {
            $this->assertTrue($root->fresh()->hasRole('super_admin'));
        }
    }

    public function test_deleting_one_of_two_roots_preserves_last_active_root(): void
    {
        $root = $this->account('super_admin');
        $other = $this->account('super_admin');
        $this->actingAs($root);
        $this->assertTrue(Gate::allows('delete', $other));
        $other->delete();
        $this->assertSame(1, User::role('super_admin')->count());
        $this->assertFalse(Gate::allows('delete', $root));
    }

    public function test_soft_delete_preserves_written_post_and_attribution_and_restore_is_authorized(): void
    {
        $root = $this->account('super_admin');
        $author = $this->account('user');
        $this->actingAs($root);
        $written = Written::create(['user_id' => $author->id, 'title' => 'Retained work', 'content' => '<p>Retained content</p>', 'status_id' => Status::DRAFT]);
        $post = Post::create(['written_id' => $written->id, 'created_by' => $author->id, 'slug' => 'retained', 'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS, 'status_id' => Status::PUBLISHED, 'published_at' => now()]);
        $author->delete();
        $this->assertDatabaseHas('writtens', ['id' => $written->id]);
        $this->assertSame($written->id, $post->fresh()->written_id);
        $this->assertSame($author->name, $post->fresh()->creator->name);
        $this->assertSame($author->id, $written->fresh()->user->id);
        $deleted = User::withTrashed()->findOrFail($author->id);
        $this->assertTrue(Gate::allows('restore', $deleted));
        Livewire::test(ListUsers::class)->filterTable('trashed', true)->callTableAction('restore', $deleted);
        $this->assertNotNull(User::find($author->id));
    }

    public function test_deleted_user_cannot_login_and_cached_session_is_invalidated(): void
    {
        $root = $this->account('super_admin');
        $target = $this->account('user');
        $this->actingAs($target);
        $target->delete();
        $this->assertFalse($target->canAccessPanel(Filament::getPanel('manage')));
        $this->get('/manage')->assertRedirect(route('filament.manage.auth.login'));
        $this->assertGuest();
        $this->assertFalse(auth()->attempt(['email' => $target->email, 'password' => 'password']));
    }

    public function test_deleted_email_is_reserved_in_management_and_bootstrap(): void
    {
        $target = $this->account('user');
        $target->delete();
        $this->artisan('app:bootstrap-admin')
            ->expectsQuestion('Name', 'Bootstrap fixture')
            ->expectsQuestion('Email', $target->email)
            ->expectsQuestion('Password (minimum 16 characters)', 'Unique-Fixture-Password-92!')
            ->expectsQuestion('Confirm password', 'Unique-Fixture-Password-92!')
            ->expectsOutput('An account already uses this email. No account was changed.')
            ->assertExitCode(1);
        $root = $this->account('super_admin');
        $this->actingAs($root);
        Livewire::test(\App\Filament\Resources\Users\Pages\CreateUser::class)->fillForm([
            'name' => 'Duplicate fixture', 'email' => $target->email, 'password' => 'Unique-Fixture-Password-92!',
        ])->call('create')->assertHasFormErrors(['email' => 'unique']);
        $this->assertDatabaseCount('users', 2);
    }

    public function test_role_bulk_delete_preserves_the_reserved_root_role(): void
    {
        $root = $this->account('super_admin');
        $this->actingAs($root);
        $role = Role::findByName('super_admin');
        $temporary = Role::create(['name' => 'temporary_fixture', 'guard_name' => 'web']);
        Livewire::test(\App\Filament\Resources\Roles\Pages\ListRoles::class)->callTableBulkAction('delete', [$role, $temporary]);
        $this->assertNotNull($role->fresh());
        $this->assertNull($temporary->fresh());
        $this->assertTrue($root->fresh()->hasRole('super_admin'));
    }

    public function test_admin_cannot_restore_and_force_delete_is_disabled_at_model_boundary(): void
    {
        $root = $this->account('super_admin');
        $admin = $this->account('admin');
        $target = $this->account('user');
        $target->delete();
        $this->actingAs($admin);
        $this->assertFalse(Gate::allows('restore', $target));
        $this->assertFalse(Gate::allows('forceDelete', $target));
        try {
            $target->forceDelete();
            $this->fail('Hard deletion accepted.');
        } catch (ValidationException $e) {
            $this->assertDatabaseHas('users', ['id' => $target->id]);
        }
    }
}

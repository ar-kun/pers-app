<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\Register;
use App\Filament\Resources\Users\Pages\CreateUser;
use App\Filament\Resources\Users\Pages\EditUser;
use App\Filament\Resources\Writtens\Pages\CreateWritten;
use App\Models\Status;
use App\Models\User;
use App\Models\Written;
use App\Support\UserAccountActions;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Filament\Panel;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AccountOnboardingUserFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        Notification::fake();
        $this->seed(DatabaseSeeder::class);
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
    }

    private function account(string $role = 'user', bool $verified = true): User
    {
        $user = User::factory()->create(['email_verified_at' => $verified ? now() : null]);
        $user->assignRole($role);

        return $user;
    }

    private function registration(): array
    {
        return ['name' => 'New contributor', 'email' => 'new@example.test', 'password' => 'Contributor-92!', 'passwordConfirmation' => 'Contributor-92!'];
    }

    public function test_registration_assigns_only_user_role_and_preserves_verification_gate(): void
    {
        Livewire::test(Register::class)->fillForm($this->registration())
            ->set('data.roles', ['super_admin'])->set('data.email_verified_at', now()->toDateTimeString())
            ->call('register')->assertHasNoFormErrors();
        $user = User::where('email', 'new@example.test')->firstOrFail();
        $this->assertSame(['user'], $user->getRoleNames()->all());
        $this->assertFalse($user->hasVerifiedEmail());
        $this->assertTrue(Hash::check('Contributor-92!', $user->password));
        $this->assertTrue($user->canAccessPanel(Filament::getPanel('manage')));
        $this->assertFalse(Gate::forUser($user)->allows('create', Written::class));
        $this->actingAs($user)->get('/manage')->assertRedirect(Filament::getPanel('manage')->getEmailVerificationPromptUrl());
        Notification::assertSentTo($user, \Filament\Auth\Notifications\VerifyEmail::class, function ($notification) use ($user): bool {
            $this->actingAs($user)->get($notification->url.'&tampered=1')->assertForbidden();
            $this->assertFalse($user->fresh()->hasVerifiedEmail());
            $this->actingAs($user)->get($notification->url)->assertRedirect();

            return true;
        });
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertTrue(Gate::forUser($user->fresh())->allows('create', Written::class));
        $this->assertFalse(Gate::forUser($user->fresh())->allows('viewAny', User::class));
        $this->actingAs($user->fresh());
        Livewire::test(CreateWritten::class)->fillForm([
            'title' => 'First registered draft', 'content' => '<p>Contributor draft</p>',
            'institution' => 'Fixture institution',
        ])->call('create')->assertHasNoFormErrors();
        $this->assertDatabaseHas('writtens', ['user_id' => $user->id, 'title' => 'First registered draft', 'status_id' => Status::DRAFT]);
    }

    public function test_missing_registration_role_creates_no_orphan_account(): void
    {
        Role::findByName('user')->update(['name' => 'disabled-user']);
        Livewire::test(Register::class)->fillForm($this->registration())->call('register')->assertHasFormErrors(['email']);
        $this->assertDatabaseMissing('users', ['email' => 'new@example.test']);
    }

    public function test_incomplete_registration_permissions_fail_closed(): void
    {
        Role::findByName('user')->revokePermissionTo('Create:Written');
        Livewire::test(Register::class)->fillForm($this->registration())->call('register')->assertHasFormErrors(['email']);
        $this->assertDatabaseMissing('users', ['email' => 'new@example.test']);
    }

    public function test_registration_rejects_a_misconfigured_privileged_contributor_role(): void
    {
        Role::findByName('user')->givePermissionTo('Update:User');
        Livewire::test(Register::class)->fillForm($this->registration())->call('register')->assertHasFormErrors(['email']);
        $this->assertDatabaseMissing('users', ['email' => 'new@example.test']);
    }

    public function test_registration_retry_does_not_duplicate_user_or_role_assignment(): void
    {
        Livewire::test(Register::class)->fillForm($this->registration())->call('register')->assertHasNoFormErrors();
        Filament::auth()->logout();
        Livewire::test(Register::class)->fillForm($this->registration())->call('register')->assertHasFormErrors(['email' => 'unique']);
        $user = User::where('email', 'new@example.test')->firstOrFail();
        $this->assertSame(1, User::where('email', 'new@example.test')->count());
        $this->assertSame(1, $user->roles()->count());
    }

    public function test_existing_and_deleted_emails_cannot_register_again(): void
    {
        $user = $this->account();
        $data = array_replace($this->registration(), ['email' => $user->email]);
        Livewire::test(Register::class)->fillForm($data)->call('register')->assertHasFormErrors(['email' => 'unique']);
        $user->delete();
        Livewire::test(Register::class)->fillForm($data)->call('register')->assertHasFormErrors(['email' => 'unique']);
    }

    public function test_panel_membership_denies_roleless_and_unknown_panels_but_preserves_reviewer_and_public_access(): void
    {
        $user = User::factory()->create();
        $this->assertFalse($user->canAccessPanel(Filament::getPanel('manage')));
        $this->assertFalse($user->canAccessPanel(Panel::make()->id('unknown')));
        $this->assertTrue($user->canAccessPanel(Filament::getPanel('persUser')));
        $this->actingAs($user)->get('/manage')->assertForbidden();
        $user->givePermissionTo('review_writtens');
        $this->assertTrue($user->fresh()->canAccessPanel(Filament::getPanel('manage')));
        $user->delete();
        $this->assertFalse($user->canAccessPanel(Filament::getPanel('manage')));
    }

    public function test_edit_keeps_blank_password_and_never_hydrates_hash(): void
    {
        $this->actingAs($this->account('super_admin'));
        $target = $this->account();
        $hash = $target->password;
        Livewire::test(EditUser::class, ['record' => $target->id])->assertSet('data.password', null)
            ->fillForm(['name' => 'Renamed', 'password' => ''])->call('save')->assertHasNoFormErrors();
        $this->assertSame($hash, $target->fresh()->password);
        $this->assertSame('Renamed', $target->fresh()->name);
        $this->assertTrue($target->fresh()->hasVerifiedEmail());
    }

    public function test_password_changes_are_validated_and_hashed_once(): void
    {
        $this->actingAs($this->account('super_admin'));
        $target = $this->account();
        $form = Livewire::test(EditUser::class, ['record' => $target->id]);
        $form->fillForm(['password' => 'short'])->call('save')->assertHasFormErrors(['password']);
        $form->fillForm(['password' => 'Replacement-92!'])->call('save')->assertHasNoFormErrors();
        $this->assertTrue(Hash::check('Replacement-92!', $target->fresh()->password));
    }

    public function test_create_requires_password_and_ignores_forged_verification(): void
    {
        $this->actingAs($this->account('super_admin'));
        $form = Livewire::test(CreateUser::class)->fillForm(['name' => 'Created', 'email' => 'created@example.test']);
        $form->call('create')->assertHasFormErrors(['password' => 'required']);
        $form->fillForm(['password' => 'Created-92!'])->set('data.email_verified_at', now()->toDateTimeString())
            ->call('create')->assertHasNoFormErrors();
        $target = User::where('email', 'created@example.test')->firstOrFail();
        $this->assertFalse($target->hasVerifiedEmail());
        $this->assertTrue(Hash::check('Created-92!', $target->password));
    }

    public function test_create_duplicate_email_returns_a_field_error(): void
    {
        $this->actingAs($this->account('super_admin'));
        $target = $this->account();
        Livewire::test(CreateUser::class)->fillForm([
            'name' => 'Duplicate', 'email' => $target->email, 'password' => 'Duplicate-92!',
        ])->call('create')->assertHasFormErrors(['email' => 'unique']);
        $this->assertSame(1, User::where('email', $target->email)->count());
    }

    public function test_email_change_resets_verification_and_arbitrary_timestamp_is_ignored(): void
    {
        $root = $this->account('super_admin');
        $this->actingAs($root);
        $target = $this->account();
        Livewire::test(EditUser::class, ['record' => $target->id])->fillForm(['email' => 'changed@example.test'])
            ->set('data.email_verified_at', '2000-01-01 00:00:00')->call('save')->assertHasNoFormErrors();
        $this->assertFalse($target->fresh()->hasVerifiedEmail());
        app(UserAccountActions::class)->update($root, $target, ['email_verified_at' => now(), 'roles' => ['super_admin']]);
        $this->assertFalse($target->fresh()->hasVerifiedEmail());
        $this->assertSame(['user'], $target->fresh()->getRoleNames()->all());
    }

    public function test_confirmed_verification_action_persists_and_repeated_service_call_is_idempotent(): void
    {
        $root = $this->account('super_admin');
        $this->actingAs($root);
        $target = $this->account('user', false);
        Livewire::test(EditUser::class, ['record' => $target->id])->callAction('verifyEmail');
        $this->assertTrue($target->fresh()->hasVerifiedEmail());
        $timestamp = $target->fresh()->email_verified_at->toDateTimeString();
        $this->assertSame($root->id, $target->fresh()->updated_by);
        $this->travel(5)->minutes();
        app(UserAccountActions::class)->verifyEmail($root, $target);
        $this->assertSame($timestamp, $target->fresh()->email_verified_at->toDateTimeString());
    }

    public function test_verification_requires_verified_administrator_and_respects_root_protection(): void
    {
        $target = $this->account('user', false);
        $unverifiedAdmin = $this->account('admin', false);
        $user = $this->account();
        $admin = $this->account('admin');
        $root = $this->account('super_admin', false);
        foreach ([[$user, $target], [$unverifiedAdmin, $target], [$admin, $root]] as [$actor, $record]) {
            try {
                app(UserAccountActions::class)->verifyEmail($actor, $record);
                $this->fail('Unauthorized verification accepted.');
            } catch (AuthorizationException) {
                $this->assertFalse($record->fresh()->hasVerifiedEmail());
            }
        }
    }

    public function test_verified_admin_can_verify_ordinary_account_through_the_action(): void
    {
        $this->actingAs($this->account('admin'));
        $target = $this->account('user', false);
        Livewire::test(EditUser::class, ['record' => $target->id])->callAction('verifyEmail');
        $this->assertTrue($target->fresh()->hasVerifiedEmail());
    }

    public function test_verification_rejects_an_email_changed_since_confirmation(): void
    {
        $root = $this->account('super_admin');
        $target = $this->account('user', false);
        $target->fresh()->update(['email' => 'changed-after-confirmation@example.test']);
        try {
            app(UserAccountActions::class)->verifyEmail($root, $target);
            $this->fail('Unseen changed email was verified.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('email', $exception->errors());
            $this->assertFalse($target->fresh()->hasVerifiedEmail());
        }
    }

    public function test_deleted_targets_and_actors_cannot_be_verified(): void
    {
        $root = $this->account('super_admin');
        $admin = $this->account('admin');
        $target = $this->account('user', false);
        $target->delete();
        try {
            app(UserAccountActions::class)->verifyEmail($root, $target);
            $this->fail('Deleted target was verified.');
        } catch (AuthorizationException) {
            $this->assertNull(User::withTrashed()->findOrFail($target->id)->email_verified_at);
        }
        $admin->delete();
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(UserAccountActions::class)->verifyEmail($admin, $this->account('user', false));
    }

    public function test_stale_actor_roles_and_target_promotion_are_rechecked_before_save(): void
    {
        $admin = $this->account('admin');
        $target = $this->account();
        $admin->load('roles');
        $target->load('roles');
        $target->fresh()->assignRole('super_admin');
        try {
            app(UserAccountActions::class)->update($admin, $target, ['name' => 'Unauthorized']);
            $this->fail('Promoted target update accepted.');
        } catch (AuthorizationException) {
            $this->assertNotSame('Unauthorized', $target->fresh()->name);
        }
        $ordinary = $this->account();
        $admin->fresh()->syncRoles(['user']);
        try {
            app(UserAccountActions::class)->verifyEmail($admin, $ordinary);
            $this->fail('Revoked administrator verification accepted.');
        } catch (AuthorizationException) {
            $this->assertTrue($ordinary->fresh()->hasVerifiedEmail());
        }
    }

    public function test_edit_reserves_other_accounts_emails_including_deleted_users_and_limits_name(): void
    {
        $this->actingAs($this->account('super_admin'));
        $target = $this->account();
        $other = $this->account();
        $other->delete();
        Livewire::test(EditUser::class, ['record' => $target->id])->fillForm(['email' => $other->email])
            ->call('save')->assertHasFormErrors(['email' => 'unique']);
        Livewire::test(EditUser::class, ['record' => $target->id])->fillForm(['name' => str_repeat('a', 256)])
            ->call('save')->assertHasFormErrors(['name' => 'max']);
    }
}

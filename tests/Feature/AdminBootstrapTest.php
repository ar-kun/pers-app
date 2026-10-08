<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DevelopmentSeeder;
use Database\Seeders\ShieldSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\DataProvider;
use RuntimeException;
use Tests\TestCase;

class AdminBootstrapTest extends TestCase
{
    use RefreshDatabase;

    public function test_fresh_reference_seed_creates_no_accounts_and_can_be_repeated(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 0);
        foreach (['languages' => 2, 'types' => 3, 'categories' => 5, 'statuses' => 7, 'positions' => 6] as $table => $count) {
            $this->assertDatabaseCount($table, $count);
            $this->assertSame(0, DB::table($table)->whereNotNull('created_by')->count());
        }
        $this->assertDatabaseHas('roles', ['name' => 'super_admin', 'guard_name' => 'web']);
    }

    public function test_reference_seed_preserves_existing_records_and_account_credentials(): void
    {
        $user = User::factory()->create();
        $password = $user->password;
        $this->seed(DatabaseSeeder::class);
        DB::table('categories')->where('id', 1)->update(['name' => 'Edited category', 'created_by' => $user->id]);
        DB::table('types')->where('id', 1)->update(['deleted_at' => now()]);

        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 1);
        $this->assertSame($password, $user->fresh()->password);
        $this->assertDatabaseHas('categories', ['id' => 1, 'name' => 'Edited category', 'created_by' => $user->id]);
        $this->assertNotNull(DB::table('types')->where('id', 1)->value('deleted_at'));
    }

    public function test_development_seed_refuses_production_before_creating_accounts(): void
    {
        $this->app->instance('env', 'production');
        foreach (['Development', 'Company', 'Vision', 'Mission', 'Post', 'PostTranslation', 'Written', 'Department', 'Member'] as $name) {
            try {
                $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\'.$name.'Seeder', '--force' => true])->run();
                $this->fail('Production demo seed should be refused.');
            } catch (RuntimeException $exception) {
                $this->assertStringContainsString('local/testing', $exception->getMessage());
            }
        }
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('companies', 0);
    }

    public function test_development_seed_is_available_in_testing(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DevelopmentSeeder::class);

        $this->assertTrue(User::where('email', 'admin@ummi.ac.id')->firstOrFail()->hasRole('admin'));
        $this->assertTrue(User::where('email', 'test@ummi.ac.id')->firstOrFail()->hasRole('user'));
        $this->assertSame(0, User::role('super_admin')->count());
    }

    public function test_interactive_bootstrap_creates_a_hashed_unverified_first_admin(): void
    {
        Notification::fake();
        $this->seed(ShieldSeeder::class);
        $this->bootstrap(' First Admin ', 'ADMIN@EXAMPLE.TEST', 'Unique-Test-Password-92!')
            ->expectsOutput('First super admin created. Email verification is still required.')
            ->assertExitCode(0);

        $user = User::where('email', 'admin@example.test')->firstOrFail();
        $this->assertSame('First Admin', $user->name);
        $this->assertTrue($user->hasRole('super_admin', 'web'));
        $this->assertTrue(Hash::check('Unique-Test-Password-92!', $user->password));
        $this->assertFalse($user->hasVerifiedEmail());
        Notification::assertNothingSent();
    }

    public function test_verified_bootstrap_requires_explicit_option(): void
    {
        $this->seed(ShieldSeeder::class);
        $this->bootstrap('Admin', 'admin@example.test', 'Unique-Test-Password-92!', ['--verified' => true])
            ->expectsOutput('First super admin created; email marked verified by the operator.')
            ->assertExitCode(0);
        $this->assertTrue(User::firstOrFail()->hasVerifiedEmail());
    }

    #[DataProvider('invalidBootstrapInputs')]
    public function test_bootstrap_rejects_invalid_input_without_mutation(string $name, string $email, string $password): void
    {
        $this->seed(ShieldSeeder::class);
        $this->bootstrap($name, $email, $password)
            ->assertExitCode(1);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_bootstrap_rejects_mismatched_password_confirmation(): void
    {
        $this->seed(ShieldSeeder::class);
        $this->artisan('app:bootstrap-admin')
            ->expectsQuestion('Name', 'Admin')
            ->expectsQuestion('Email', 'admin@example.test')
            ->expectsQuestion('Password (minimum 16 characters)', 'Unique-Test-Password-92!')
            ->expectsQuestion('Confirm password', 'Different-Test-Password-93!')
            ->assertExitCode(1);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_bootstrap_never_promotes_or_resets_an_existing_account(): void
    {
        $this->seed(ShieldSeeder::class);
        $user = User::factory()->create(['email' => 'Existing@Example.Test']);
        $password = $user->password;
        $this->bootstrap('Admin', 'existing@example.test', 'Unique-Test-Password-92!')
            ->expectsOutput('An account already uses this email. No account was changed.')
            ->assertExitCode(1);
        $this->assertSame($password, $user->fresh()->password);
        $this->assertFalse($user->fresh()->hasRole('super_admin'));
        $this->assertDatabaseCount('users', 1);
    }

    public function test_bootstrap_refuses_a_second_admin(): void
    {
        $this->seed(ShieldSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('super_admin');
        $this->bootstrap('Another admin', 'new@example.test', 'Unique-Test-Password-92!')
            ->expectsOutput('A super admin already exists. No account was changed.')
            ->assertExitCode(1);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_bootstrap_requires_seeded_role_and_creates_no_partial_account(): void
    {
        $this->bootstrap('Admin', 'admin@example.test', 'Unique-Test-Password-92!')
            ->expectsOutput('Super admin role is missing. Run the reference seed first.')
            ->assertExitCode(1);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_password_byte_limit_prevents_bcrypt_truncation(): void
    {
        $this->seed(ShieldSeeder::class);
        $this->bootstrap('Admin', 'admin@example.test', str_repeat('é', 37))
            ->expectsOutput('The password must not exceed 72 bytes.')
            ->assertExitCode(1);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_account_creation_rolls_back_if_role_assignment_fails(): void
    {
        $this->seed(ShieldSeeder::class);
        DB::listen(function ($query): void {
            if (str_contains($query->sql, 'insert into "model_has_roles"')) {
                throw new RuntimeException('Simulated role assignment failure');
            }
        });
        try {
            $this->bootstrap('Admin', 'admin@example.test', 'Unique-Test-Password-92!')->run();
            $this->fail('Role assignment failure should abort bootstrap.');
        } catch (RuntimeException $exception) {
            $this->assertSame('Simulated role assignment failure', $exception->getMessage());
        }
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('model_has_roles', 0);
    }

    public function test_non_interactive_bootstrap_is_refused(): void
    {
        $this->artisan('app:bootstrap-admin', ['--no-interaction' => true])
            ->expectsOutput('Bootstrap requires an interactive terminal; passwords are not accepted as arguments.')
            ->assertExitCode(1);
        $this->assertDatabaseCount('users', 0);
    }

    public static function invalidBootstrapInputs(): array
    {
        return [
            'invalid email' => ['Admin', 'not-an-email', 'Unique-Test-Password-92!'],
            'short password' => ['Admin', 'admin@example.test', 'short'],
            'blank name' => ['   ', 'admin@example.test', 'Unique-Test-Password-92!'],
        ];
    }

    private function bootstrap(string $name, string $email, string $password, array $options = []): \Illuminate\Testing\PendingCommand
    {
        return $this->artisan('app:bootstrap-admin', $options)
            ->expectsQuestion('Name', $name)
            ->expectsQuestion('Email', $email)
            ->expectsQuestion('Password (minimum 16 characters)', $password)
            ->expectsQuestion('Confirm password', $password);
    }
}

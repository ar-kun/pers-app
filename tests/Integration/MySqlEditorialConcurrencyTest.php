<?php

namespace Tests\Integration;

use App\Models\Category;
use App\Models\EditorialTransition;
use App\Models\Post;
use App\Models\Status;
use App\Models\Type;
use App\Models\User;
use App\Models\Written;
use App\Support\EditorialWorkflow;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use RuntimeException;
use Tests\TestCase;
use Throwable;

/** Runs only with an explicitly named disposable MySQL database; never the .env database. */
class MySqlEditorialConcurrencyTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (getenv('EDITORIAL_MYSQL_CONCURRENCY') !== '1') {
            $this->markTestSkipped('Opt-in disposable MySQL integration test.');
        }
        $database = getenv('DB_DATABASE');
        if (! extension_loaded('pdo_mysql') || ! function_exists('pcntl_fork')
            || ! is_string($database) || ! preg_match('/^pers_editorial_ci(?:_[a-z0-9]+)?$/', $database)) {
            throw new RuntimeException('Use pdo_mysql/pcntl and a disposable database named pers_editorial_ci or pers_editorial_ci_<suffix>.');
        }
        config(['database.default' => 'mysql', 'database.connections.mysql.database' => $database]);
        DB::purge('mysql');
        Artisan::call('migrate:fresh', ['--database' => 'mysql', '--force' => true]);
        $this->seed(DatabaseSeeder::class);
    }

    private function fixture(): array
    {
        $owner = User::factory()->create();
        $owner->assignRole('user');
        $reviewer = User::factory()->create();
        $reviewer->assignRole('admin');
        $written = Written::create(['user_id' => $owner->id, 'status_id' => Status::PENDING, 'title' => 'Concurrent fixture', 'content' => '<p>Ready for review</p>']);

        return [$owner, $reviewer, $written];
    }

    private function approve(User $actor, Written $written): Post
    {
        return app(EditorialWorkflow::class)->approve($actor, $written, ['image' => 'fixture.png', 'add_another_language' => 0]);
    }

    /** Hold Written in process A, start B while that lock is held, then release A. */
    private function race(int $writtenId, callable $first, callable $second): array
    {
        $pairs = [stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, 0), stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, 0)];
        $children = [];
        DB::disconnect('mysql');
        foreach ([$first, $second] as $index => $operation) {
            $pid = pcntl_fork();
            if ($pid === -1) {
                throw new RuntimeException('Cannot fork concurrency test worker.');
            }
            if ($pid === 0) {
                fclose($pairs[$index][0]);
                foreach ($pairs as $other => $pair) {
                    if ($other !== $index) {
                        if (is_resource($pair[0])) {
                            fclose($pair[0]);
                        }
                        if (is_resource($pair[1])) {
                            fclose($pair[1]);
                        }
                    }
                }
                $socket = $pairs[$index][1];
                stream_set_timeout($socket, 15);
                try {
                    DB::reconnect('mysql');
                    DB::statement('SET SESSION innodb_lock_wait_timeout = 10');
                    if ($index === 0) {
                        DB::beginTransaction();
                        Written::whereKey($writtenId)->lockForUpdate()->firstOrFail();
                    }
                    fwrite($socket, "ready\n");
                    if (fgets($socket) !== "go\n") {
                        throw new RuntimeException('Parent barrier timed out.');
                    }
                    $operation();
                    if ($index === 0) {
                        DB::commit();
                    }
                    fwrite($socket, "ok\n");
                    fclose($socket);
                    exit(0);
                } catch (AuthorizationException) {
                    if (DB::transactionLevel() > 0) {
                        DB::rollBack();
                    }
                    fwrite($socket, "denied\n");
                    fclose($socket);
                    exit(0);
                } catch (Throwable $exception) {
                    fwrite($socket, 'error:'.get_class($exception).':'.$exception->getMessage()."\n");
                    fclose($socket);
                    exit(1);
                }
            }
            $children[] = $pid;
            fclose($pairs[$index][1]);
        }
        try {
            foreach ($pairs as $pair) {
                stream_set_timeout($pair[0], 15);
                $this->assertSame("ready\n", fgets($pair[0]), 'Child reached the barrier.');
            }
            // B must block on the Written row held by A, not mutate independently.
            fwrite($pairs[1][0], "go\n");
            $read = [$pairs[1][0]];
            $write = $except = null;
            $this->assertSame(0, stream_select($read, $write, $except, 0, 300000), 'Second mutation waits for the Written lock.');
            fwrite($pairs[0][0], "go\n");
            $results = [trim((string) fgets($pairs[0][0])), trim((string) fgets($pairs[1][0]))];
            foreach ($children as $pid) {
                pcntl_waitpid($pid, $status);
                $this->assertTrue(pcntl_wifexited($status));
                $this->assertSame(0, pcntl_wexitstatus($status), implode(' | ', $results));
            }

            return $results;
        } finally {
            foreach ($pairs as $pair) {
                if (is_resource($pair[0])) {
                    fclose($pair[0]);
                }
            }
            foreach ($children as $pid) {
                if (pcntl_waitpid($pid, $status, WNOHANG) === 0) {
                    posix_kill($pid, SIGTERM);
                    pcntl_waitpid($pid, $status);
                }
            }
            DB::reconnect('mysql');
        }
    }

    public function test_two_approvals_serialize_and_create_one_post_history_and_notification(): void
    {
        [$owner, $reviewer, $written] = $this->fixture();
        $results = $this->race($written->id, fn () => $this->approve($reviewer, $written), fn () => $this->approve($reviewer, $written));
        $this->assertSame(['ok', 'denied'], $results);
        $this->assertSame(1, Post::where('written_id', $written->id)->count());
        $this->assertSame(1, EditorialTransition::where('action', 'approve')->count());
        $this->assertSame(1, $owner->notifications()->count());
        $this->assertSame(Status::APPROVED, $written->fresh()->status_id);
    }

    public function test_publish_and_archive_serialize_and_keep_post_and_written_consistent(): void
    {
        [$owner, $reviewer, $written] = $this->fixture();
        $post = $this->approve($reviewer, $written);
        $flow = app(EditorialWorkflow::class);
        $results = $this->race($written->id, fn () => $flow->publish($reviewer, $post), fn () => $flow->archive($reviewer, $post));
        $this->assertSame(['ok', 'ok'], $results);
        $this->assertSame(Status::ARCHIVED, $post->fresh()->status_id);
        $this->assertSame(Status::ARCHIVED, $written->fresh()->status_id);
        $this->assertSame($post->fresh()->published_at->toDateString(), $written->fresh()->published_at->toDateString());
        $this->assertSame(['approve', 'publish', 'archive'], EditorialTransition::orderBy('id')->pluck('action')->all());
        $this->assertSame(2, $owner->notifications()->count());
    }

    public function test_unique_constraint_catches_direct_duplicate_insert_on_mysql(): void
    {
        [, $reviewer, $written] = $this->fixture();
        $this->approve($reviewer, $written);
        $this->expectException(QueryException::class);
        Post::create(['slug' => 'direct-duplicate', 'written_id' => $written->id, 'category_id' => Category::KARYA_TULIS, 'type_id' => Type::WRITTEN_WORK, 'status_id' => Status::APPROVED]);
    }

    public function test_migration_roundtrip_keeps_mysql_foreign_key_index_usable(): void
    {
        $migration = require database_path('migrations/2026_10_09_120000_add_editorial_history_and_unique_written_publication.php');
        $migration->down();
        $this->assertFalse(Schema::hasTable('editorial_transitions'));
        $migration->up();
        $this->assertTrue(Schema::hasTable('editorial_transitions'));
        $this->assertTrue(Schema::hasIndex('posts', 'posts_written_publication_unique'));
        [, $reviewer, $written] = $this->fixture();
        $this->assertSame($written->id, $this->approve($reviewer, $written)->written_id);
    }

    /** Force both writers past unique-key lookup before either inserts, exercising duplicate-key retry. */
    private function insertRace(callable $first, callable $second, string $model = Post::class, string $attribute = 'slug', string $value = 'same-race'): array
    {
        $pairs = [stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, 0), stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, 0)];
        $children = [];
        DB::disconnect('mysql');
        foreach ([$first, $second] as $index => $operation) {
            $pid = pcntl_fork();
            if ($pid === -1) {
                throw new RuntimeException('Cannot fork slug worker');
            }
            if ($pid === 0) {
                fclose($pairs[$index][0]);
                foreach ($pairs as $other => $pair) {
                    if ($other !== $index) {
                        foreach ($pair as $end) {
                            if (is_resource($end)) {
                                fclose($end);
                            }
                        }
                    }
                }
                $socket = $pairs[$index][1];
                stream_set_timeout($socket, 15);
                try {
                    DB::reconnect('mysql');
                    DB::statement('SET SESSION innodb_lock_wait_timeout = 10');
                    $model::creating(function ($post) use ($socket, $attribute, $value): void {
                        if ($post->{$attribute} === $value) {
                            fwrite($socket, "candidate\n");
                            if (fgets($socket) !== "insert\n") {
                                throw new RuntimeException('Slug insertion barrier timed out');
                            }
                        }
                    });
                    $post = $operation();
                    fwrite($socket, 'ok:'.$post->{$attribute}."\n");
                    fclose($socket);
                    exit(0);
                } catch (Throwable $exception) {
                    fwrite($socket, 'error:'.$exception->getMessage()."\n");
                    fclose($socket);
                    exit(1);
                }
            }
            $children[] = $pid;
            fclose($pairs[$index][1]);
        }
        try {
            foreach ($pairs as $pair) {
                stream_set_timeout($pair[0], 15);
                $this->assertSame("candidate\n", fgets($pair[0]), 'Both writers selected the same unique candidate');
            }
            foreach ($pairs as $pair) {
                fwrite($pair[0], "insert\n");
            }
            $results = [trim((string) fgets($pairs[0][0])), trim((string) fgets($pairs[1][0]))];
            foreach ($children as $pid) {
                pcntl_waitpid($pid, $status);
                $this->assertTrue(pcntl_wifexited($status));
                $this->assertSame(0, pcntl_wexitstatus($status), implode(' | ', $results));
            }

            return $results;
        } finally {
            foreach ($pairs as $pair) {
                if (is_resource($pair[0])) {
                    fclose($pair[0]);
                }
            }
            foreach ($children as $pid) {
                if (pcntl_waitpid($pid, $status, WNOHANG) === 0) {
                    posix_kill($pid, SIGTERM);
                    pcntl_waitpid($pid, $status);
                }
            }
            DB::reconnect('mysql');
        }
    }

    public function test_same_title_creates_retry_mysql_unique_collision_and_keep_distinct_slugs(): void
    {
        [, $actor] = $this->fixture();
        $create = fn () => app(EditorialWorkflow::class)->createPost($actor, ['slug' => 'same-race', 'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS]);
        $results = $this->insertRace($create, $create);
        foreach ($results as $result) {
            $this->assertStringStartsWith('ok:same-race', $result);
        }
        $this->assertSame(2, Post::count());
        $this->assertSame(2, Post::distinct()->count('slug'));
        $this->assertSame(2, EditorialTransition::where('action', 'create')->count());
    }

    public function test_same_title_approvals_for_different_writtens_retry_slug_collision(): void
    {
        [$owner,$actor,$one] = $this->fixture();
        $one->update(['title' => 'Same race']);
        $two = Written::create(['user_id' => $owner->id, 'title' => 'Same race', 'content' => '<p>Second work</p>', 'status_id' => Status::PENDING]);
        $results = $this->insertRace(fn () => $this->approve($actor, $one), fn () => $this->approve($actor, $two));
        foreach ($results as $result) {
            $this->assertStringStartsWith('ok:same-race', $result);
        }
        $this->assertSame(2, Post::count());
        $this->assertSame(2, Post::distinct()->count('slug'));
        $this->assertSame(2, EditorialTransition::where('action', 'approve')->count());
        $this->assertSame(Status::APPROVED, $one->fresh()->status_id);
        $this->assertSame(Status::APPROVED, $two->fresh()->status_id);
    }

    public function test_mysql_active_translation_constraint_allows_history_and_roundtrip(): void
    {
        [, $actor] = $this->fixture();
        $post = app(EditorialWorkflow::class)->createPost($actor, ['slug' => 'mysql-translation', 'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS]);
        $old = $post->postTranslations()->create(['language_id' => \App\Models\Language::ID, 'title' => 'ID fallback', 'content' => 'Body']);
        $old->delete();
        $new = $post->postTranslations()->create(['language_id' => \App\Models\Language::ID, 'title' => 'Active fallback', 'content' => 'Body']);
        $this->assertSame(2, $post->postTranslations()->withTrashed()->count());
        try {
            DB::table('post_translations')->insert(['post_id' => $post->id, 'language_id' => \App\Models\Language::ID, 'title' => 'Duplicate', 'content' => 'Body']);
            $this->fail('MySQL accepted duplicate');
        } catch (QueryException) {
            $this->assertSame(1, $post->postTranslations()->count());
        }
        $post->update(['status_id' => Status::PUBLISHED, 'published_at' => now()->subDay()]);
        app()->setLocale('en');
        $this->assertSame([$post->id], \App\Support\PublicPosts::archive(false, 'Active fallback', 'title')->pluck('id')->all());
        $translationMigration = require database_path('migrations/2026_10_09_150000_enforce_active_translation_uniqueness.php');
        $translationMigration->down();
        $translationMigration->up();
        $this->assertTrue(Schema::hasIndex('post_translations', 'post_translation_active_unique'));
        $companyMigration = require database_path('migrations/2026_10_09_160000_enforce_singleton_company_and_mutation_permissions.php');
        $company = app(\App\Support\CompanyActions::class)->create($actor, ['name' => 'MySQL company']);
        $companyMigration->down();
        $companyMigration->up();
        $this->assertSame($company->id, \App\Models\Company::current()->id);
        try {
            DB::table('companies')->insert(['name' => 'Duplicate', 'slug' => 'mysql-duplicate']);
            $this->fail('MySQL accepted two active companies');
        } catch (QueryException) {
            $this->assertSame(1, \App\Models\Company::count());
        }
    }

    public function test_concurrent_contact_retries_create_one_durable_inbox_message(): void
    {
        $key = (string) \Illuminate\Support\Str::uuid();
        $payload = ['submission_key' => $key, 'email' => 'reader@example.test', 'message' => 'Concurrent durable message', 'source' => 'home', 'locale' => 'en'];
        $receive = fn () => app(\App\Support\ContactMessages::class)->receive($payload);
        $results = $this->insertRace($receive, $receive, \App\Models\ContactMessage::class, 'submission_key', $key);
        $this->assertSame(['ok:'.$key, 'ok:'.$key], $results);
        $this->assertSame(1, \App\Models\ContactMessage::count());
        $this->assertSame('unread', \App\Models\ContactMessage::firstOrFail()->status);
    }

    public function test_contact_migration_roundtrip_and_permission_grants_preserve_existing_roles(): void
    {
        $role = \Spatie\Permission\Models\Role::findByName('admin', 'web');
        $this->assertTrue($role->hasPermissionTo('ViewAny:ContactMessage'));
        $migration = require database_path('migrations/2026_10_17_140000_create_contact_messages_table.php');
        $migration->down();
        $this->assertFalse(Schema::hasTable('contact_messages'));
        $migration->up();
        $this->assertTrue(Schema::hasTable('contact_messages'));
        $this->assertTrue($role->fresh()->hasPermissionTo('review_writtens'));
        $this->assertSame(5, \Spatie\Permission\Models\Role::findByName('user', 'web')->permissions()->count());
    }
}

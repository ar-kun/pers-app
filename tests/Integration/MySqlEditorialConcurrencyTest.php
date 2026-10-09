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
}

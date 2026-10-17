<?php

namespace Tests\Feature;

use App\Services\InstagramService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StageFourInstagramTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Http::preventStrayRequests();
        $this->app->setLocale('en');
        config(['instagram.access_token' => 'private-test-token', 'instagram.user_id' => '12345', 'instagram.api_version' => 'v24.0', 'instagram.auth_mode' => 'instagram', 'instagram.username' => 'upm.ummi', 'instagram.cache_duration' => 60, 'instagram.stale_duration' => 3600, 'instagram.failure_cooldown' => 60]);
    }

    private function media(string $id = '1001', array $fields = []): array
    {
        return [...['id' => $id, 'caption' => 'Actual media', 'media_type' => 'IMAGE', 'media_url' => 'https://scontent.cdninstagram.com/photo.jpg', 'permalink' => 'https://www.instagram.com/p/actual/', 'timestamp' => '2026-10-17T10:00:00+0000'], ...$fields];
    }

    private function getFeed(int $limit = 10)
    {
        return $this->getJson(route('instagram.posts', ['limit' => $limit]));
    }

    #[DataProvider('invalidLimits')]
    public function test_invalid_limits_return_422_without_contacting_upstream(mixed $limit): void
    {
        $this->json('GET', route('instagram.posts'), ['limit' => $limit])->assertUnprocessable()->assertJsonValidationErrors('limit');
        Http::assertNothingSent();
    }

    public static function invalidLimits(): array
    {
        return [[['10']], ['bad'], ['1.5'], [0], [51], [true], [null]];
    }

    public function test_missing_configuration_is_unavailable_not_mock_success(): void
    {
        config(['instagram.access_token' => '']);
        $this->getFeed()->assertStatus(503)->assertJsonPath('success', false)->assertJsonPath('status', 'unavailable')->assertJsonPath('data', []);
        Http::assertNothingSent();
    }

    public function test_one_canonical_snapshot_serves_every_limit_and_whitelists_output(): void
    {
        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $data[] = $this->media((string) $i, ['access_token' => 'private-test-token', 'extra' => 'private-field']);
        }
        Http::fake(['*' => Http::response(['data' => $data], 200)]);
        $one = $this->getFeed(7)->assertOk()->assertJsonCount(7, 'data')->assertJsonPath('status', 'ok')->assertJsonPath('has_more', true);
        $this->getFeed(11)->assertOk()->assertJsonCount(11, 'data');
        Http::assertSentCount(1);
        Http::assertSent(fn ($request) => $request->url() === 'https://graph.instagram.com/v24.0/12345/media?fields=id%2Ccaption%2Cmedia_type%2Cmedia_url%2Cthumbnail_url%2Cpermalink%2Ctimestamp%2Cusername&limit=50' && $request->hasHeader('Authorization', 'Bearer private-test-token'));
        $this->assertStringNotContainsString('private-test-token', $one->getContent());
        $this->assertStringNotContainsString('private-field', $one->getContent());
    }

    public function test_facebook_mode_uses_fixed_facebook_graph_host(): void
    {
        config(['instagram.auth_mode' => 'facebook']);
        Http::fake(['*' => Http::response(['data' => [$this->media()]], 200)]);
        $this->getFeed()->assertOk();
        Http::assertSent(fn ($r) => str_starts_with($r->url(), 'https://graph.facebook.com/v24.0/12345/media'));
    }

    public function test_real_empty_response_is_distinct_from_unavailable(): void
    {
        Http::fake(['*' => Http::response(['data' => []], 200)]);
        $this->getFeed()->assertOk()->assertJsonPath('status', 'empty')->assertJsonPath('success', true)->assertJsonCount(0, 'data');
    }

    #[DataProvider('failures')]
    public function test_upstream_errors_are_not_mocked_and_negative_cache_protects_all_limits(int $code): void
    {
        Http::fake(['*' => Http::response(['error' => ['message' => 'private-test-token']], $code)]);
        Log::spy();
        $response = $this->getFeed(7)->assertStatus(503)->assertJsonPath('success', false)->assertJsonPath('data', []);
        $this->getFeed(19)->assertStatus(503);
        Http::assertSentCount(1);
        $this->assertStringNotContainsString('private-test-token', $response->getContent());
        Log::shouldHaveReceived('warning')->once()->with('Instagram feed refresh failed', \Mockery::on(fn ($context) => ! str_contains(json_encode($context), 'private-test-token')));
    }

    public static function failures(): array
    {
        return [[401], [403], [429], [500]];
    }

    public function test_timeout_is_cached_without_secret_exception_text(): void
    {
        $calls = 0;
        Http::fake(function () use (&$calls) {
            $calls++;
            throw new \Illuminate\Http\Client\ConnectionException('private-test-token');
        });
        $this->getFeed()->assertStatus(503)->assertDontSee('private-test-token');
        $this->getFeed(7)->assertStatus(503);
        $this->assertSame(1, $calls);
    }

    public function test_outage_uses_explicit_stale_snapshot_then_expires(): void
    {
        Http::fakeSequence()->push(['data' => [$this->media()]], 200)->push([], 503)->push([], 503);
        $this->getFeed()->assertOk();
        $this->travel(61)->seconds();
        $this->getFeed()->assertOk()->assertJsonPath('status', 'stale')->assertJsonPath('success', false)->assertJsonPath('is_stale', true)->assertJsonCount(1, 'data');
        $this->travel(3600)->seconds();
        $this->getFeed()->assertStatus(503)->assertJsonPath('data', []);
    }

    public function test_revoked_authorization_purges_cached_content_including_graph_error_190(): void
    {
        Http::fakeSequence()->push(['data' => [$this->media()]], 200)->push(['error' => ['code' => 190]], 400);
        $this->getFeed()->assertOk();
        $this->travel(61)->seconds();
        $this->getFeed()->assertStatus(503)->assertJsonCount(0, 'data');
        $this->getFeed(7)->assertStatus(503);
    }

    public function test_clear_invalidates_nonstandard_limits_and_inflight_writes(): void
    {
        $service = app(InstagramService::class);
        Cache::put('instagram_posts_7', ['old']);
        $phase = 0;
        Http::fake(function () use ($service, &$phase) {
            if ($phase++ === 0) {
                $service->clearCache();

                return Http::response(['data' => [$this->media('111')]], 200);
            }

            return Http::response(['data' => [$this->media('222')]], 200);
        });
        $this->getFeed(7)->assertOk();
        $this->assertFalse(Cache::has('instagram_posts_7'));
        $this->getFeed(9)->assertJsonPath('data.0.id', '222');
        $service->clearCache();
        $this->getFeed(7)->assertOk();
    }

    public function test_snapshot_isolated_after_account_or_token_changes(): void
    {
        Http::fake(['*' => Http::response(['data' => [$this->media()]], 200)]);
        $this->getFeed()->assertOk();
        config(['instagram.access_token' => 'rotated-private-token']);
        $this->getFeed()->assertOk();
        Http::assertSentCount(2);
    }

    public function test_refresh_lock_prevents_duplicate_upstream_requests(): void
    {
        $service = app(InstagramService::class);
        Http::fake(function () use ($service) {
            $nested = $service->feed(7);
            $this->assertSame('unavailable', $nested['status']);

            return Http::response(['data' => [$this->media()]], 200);
        });
        $this->getFeed()->assertOk();
        Http::assertSentCount(1);
    }

    public function test_video_uses_thumbnail_and_rejects_unsafe_links_or_bad_payload(): void
    {
        Http::fakeSequence()->push(['data' => [$this->media(fields: ['media_type' => 'VIDEO', 'thumbnail_url' => 'https://scontent.cdninstagram.com/thumbnail.jpg', 'media_url' => 'https://scontent.cdninstagram.com/movie.mp4'])]], 200)->push(['data' => [$this->media(fields: ['permalink' => 'javascript:alert(1)'])]], 200)->push(['data' => ['wrong' => 'shape']], 200);
        $this->getFeed()->assertJsonPath('data.0.media_url', 'https://scontent.cdninstagram.com/thumbnail.jpg');
        app(InstagramService::class)->clearCache();
        $this->getFeed()->assertStatus(503);
        app(InstagramService::class)->clearCache();
        $this->getFeed()->assertStatus(503);
    }

    public function test_public_rate_limit_and_cli_input_validation(): void
    {
        config(['instagram.access_token' => '']);
        for ($i = 0; $i < 30; $i++) {
            $this->getFeed()->assertStatus(503);
        }$this->getFeed()->assertStatus(429);
        $this->artisan('instagram:test', ['limit' => 'bad'])->assertFailed();
        Http::assertNothingSent();
    }

    public function test_diagnostic_reports_unavailable_or_empty_honestly_without_secrets(): void
    {
        config(['instagram.access_token' => '']);
        $this->artisan('instagram:test')->expectsOutput('Status: unavailable')->assertFailed();
        config(['instagram.access_token' => 'private-test-token']);
        Http::fake(['*' => Http::response(['data' => []], 200)]);
        $this->artisan('instagram:test')->expectsOutput('Status: empty')->assertSuccessful();
    }

    #[DataProvider('invalidConfigurations')]
    public function test_invalid_configuration_does_not_make_upstream_requests(string $key, mixed $value): void
    {
        config(['instagram.'.$key => $value]);
        $this->getFeed()->assertStatus(503);
        Http::assertNothingSent();
    }

    public static function invalidConfigurations(): array
    {
        return [['auth_mode', 'custom-host'], ['api_version', '../../private'], ['api_version', []], ['user_id', []], ['user_id', '0']];
    }

    public function test_duplicate_upstream_ids_cannot_break_client_list_keys(): void
    {
        Http::fake(['*' => Http::response(['data' => [$this->media(), $this->media()]], 200)]);
        $this->getFeed()->assertOk()->assertJsonCount(1, 'data');
    }
}

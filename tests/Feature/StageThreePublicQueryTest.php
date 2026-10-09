<?php

namespace Tests\Feature;

use App\Filament\PersUser\Pages\Post as NewsPage;
use App\Filament\PersUser\Pages\ShowPost;
use App\Filament\PersUser\Pages\WriteWork;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Models\Category;
use App\Models\Language;
use App\Models\Post;
use App\Models\Status;
use App\Models\Type;
use App\Models\User;
use App\Support\EditorialWorkflow;
use App\Support\PublicPosts;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class StageThreePublicQueryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->app->setLocale('en');
        Filament::setCurrentPanel(Filament::getPanel('persUser'));
        Filament::bootCurrentPanel();
    }

    private function article(string $title, bool $written = false, int $language = Language::ID): Post
    {
        $post = Post::create(['slug' => 'article-'.Post::withTrashed()->count(), 'category_id' => $written ? Category::KARYA_TULIS : Category::INTERNAL,
            'type_id' => $written ? Type::WRITTEN_WORK : Type::NEWS, 'status_id' => Status::PUBLISHED, 'published_at' => now()->subDay()]);
        $post->postTranslations()->create(['language_id' => $language, 'title' => $title, 'content' => '<p>Content '.$title.'</p>']);

        return $post;
    }

    public function test_title_sort_keeps_one_post_correct_ids_total_and_locale(): void
    {
        $z = $this->article('A Indonesian');
        $z->postTranslations()->create(['language_id' => Language::EN, 'title' => 'Z English', 'content' => 'English']);
        $a = $this->article('A English', language: Language::EN);
        $b = $this->article('B fallback');
        $page = PublicPosts::archive(false, '', 'title')->paginate(9);
        $this->assertSame(3, $page->total());
        $this->assertSame([$a->id, $b->id, $z->id], $page->pluck('id')->all());
        $this->assertSame(['A English', 'B fallback', 'Z English'], $page->pluck('postTranslation.title')->all());
        $this->assertSame([$z->id, $b->id, $a->id], PublicPosts::archive(false, '', 'title_desc')->pluck('id')->all());
        $this->assertSame($z->slug, $page->last()->slug);
    }

    public function test_written_pagination_has_stable_ties_and_no_popular_option(): void
    {
        $ids = [];
        for ($i = 0; $i < 11; $i++) {
            $ids[] = $this->article('Same title', true)->id;
        }
        $one = PublicPosts::archive(true, '', 'title_asc')->paginate(9, ['*'], 'page', 1);
        $two = PublicPosts::archive(true, '', 'title_asc')->paginate(9, ['*'], 'page', 2);
        $this->assertSame(11, $one->total());
        $this->assertSame($ids, [...$one->pluck('id')->all(), ...$two->pluck('id')->all()]);
        $this->assertSame($ids, PublicPosts::archive(true, '', 'title_desc')->pluck('id')->all());
        Livewire::test(WriteWork::class)->set('sortBy', 'popular')->assertSet('sortBy', 'latest')->assertDontSee('Most Popular');
    }

    public function test_search_uses_resolved_language_and_literal_wildcards(): void
    {
        $post = $this->article('Indonesian hidden needle');
        $post->postTranslations()->create(['language_id' => Language::EN, 'title' => 'English 100% title', 'content' => 'Visible']);
        $other = $this->article('English 100X title', language: Language::EN);
        $this->assertSame([], PublicPosts::archive(false, 'hidden needle', 'latest')->pluck('id')->all());
        $this->assertSame([$post->id], PublicPosts::archive(false, '100%', 'latest')->pluck('id')->all());
        $this->assertSame([$other->id], PublicPosts::archive(false, '100X', 'latest')->pluck('id')->all());
        $this->app->setLocale('id');
        $this->assertSame([$post->id], PublicPosts::archive(false, 'hidden needle', 'latest')->pluck('id')->all());
    }

    public function test_fallback_is_shared_by_archives_detail_and_recommendations(): void
    {
        $news = $this->article('Indonesian fallback news');
        $work = $this->article('Indonesian fallback work', true);
        Livewire::test(NewsPage::class)->assertSee('Indonesian fallback news');
        Livewire::test(WriteWork::class)->assertSee('Indonesian fallback work');
        $this->get(ShowPost::getUrl(['slug' => $news->slug]))->assertOk()->assertSee('Indonesian fallback news')->assertSee('lang="id"', false)->assertSee('This article is shown in Bahasa Indonesia');
        Livewire::test(ShowPost::class, ['slug' => $work->slug])->assertSee('Indonesian fallback work')->assertSee('Indonesian fallback news');
        $this->app->setLocale('id');
        $english = $this->article('English only fallback', language: Language::EN);
        $this->assertSame('English only fallback', PublicPosts::query()->findOrFail($english->id)->postTranslation->title);
    }

    public function test_incomplete_and_trashed_translation_fall_back_without_empty_detail(): void
    {
        $post = $this->article('Complete fallback');
        $en = $post->postTranslations()->create(['language_id' => Language::EN, 'title' => 'Empty content', 'content' => '']);
        $this->assertSame('Complete fallback', PublicPosts::query()->firstOrFail()->postTranslation->title);
        $en->update(['content' => 'English complete']);
        $this->assertSame('Empty content', PublicPosts::query()->firstOrFail()->postTranslation->title);
        $en->delete();
        $this->assertSame('Complete fallback', PublicPosts::query()->firstOrFail()->postTranslation->title);
        $post->postTranslations()->delete();
        $this->get(ShowPost::getUrl(['slug' => $post->slug]))->assertNotFound();
    }

    public function test_untrusted_filter_sort_and_search_shapes_are_normalized(): void
    {
        $post = $this->article('Visible');
        $this->assertSame([$post->id], PublicPosts::archive(false, ['bad'], 'DROP TABLE posts', ['bad'], '-1')->pluck('id')->all());
        $this->assertSame('', PublicPosts::text(['bad']));
        $this->assertNull(PublicPosts::id('1 OR 1=1'));
        $this->assertSame('latest', PublicPosts::sort(['bad']));
        $this->assertSame(200, mb_strlen(PublicPosts::text(str_repeat('a', 300))));
    }

    public function test_duplicate_titles_including_trashed_slugs_get_distinct_urls(): void
    {
        $actor = User::factory()->create();
        $actor->assignRole('admin');
        $flow = app(EditorialWorkflow::class);
        $data = ['slug' => 'same-title', 'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS];
        $one = $flow->createPost($actor, $data);
        $one->delete();
        $two = $flow->createPost($actor, $data);
        $three = $flow->createPost($actor, $data);
        $this->assertCount(3, array_unique([$one->slug, $two->slug, $three->slug]));
        $this->assertStringStartsWith('same-title-', $two->slug);
        $long = $flow->createPost($actor, [...$data, 'slug' => str_repeat('long-', 100)]);
        $this->assertLessThanOrEqual(255, strlen($long->slug));
    }

    public function test_title_edit_and_forged_slug_keep_published_url(): void
    {
        $actor = User::factory()->create();
        $actor->assignRole('admin');
        $this->actingAs($actor);
        $post = $this->article('Original title');
        $post->update(['image' => 'fixture.png']);
        \Illuminate\Support\Facades\Storage::fake('public');
        \Illuminate\Support\Facades\Storage::disk('public')->put('fixture.png', file_get_contents(public_path('assets/images/logo-ummi.png')));
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
        Livewire::test(EditPost::class, ['record' => $post->id])->fillForm(['slug' => 'forged-url', 'postTranslations' => [
            ['language_id' => Language::ID, 'title' => 'Renamed title', 'content' => '<p>Updated</p>']]])->call('save')->assertHasNoFormErrors();
        $this->assertSame($post->slug, $post->fresh()->slug);
        Filament::setCurrentPanel(Filament::getPanel('persUser'));
        Filament::bootCurrentPanel();
        $this->get(ShowPost::getUrl(['slug' => $post->slug]))->assertOk()->assertSee('Renamed title');
        $this->get(ShowPost::getUrl(['slug' => 'forged-url']))->assertNotFound();
    }

    public function test_active_model_translation_duplicate_is_friendly_error(): void
    {
        $post = $this->article('Original');
        $this->expectException(ValidationException::class);
        $post->postTranslations()->create(['language_id' => Language::ID, 'title' => 'Duplicate', 'content' => 'Body']);
    }

    public function test_database_rejects_duplicate_bypassing_model(): void
    {
        $post = $this->article('Original');
        $this->expectException(\Illuminate\Database\QueryException::class);
        DB::table('post_translations')->insert(['post_id' => $post->id, 'language_id' => Language::ID, 'title' => 'Duplicate', 'content' => 'Body']);
    }

    public function test_replacement_allowed_but_conflicting_restore_is_rejected(): void
    {
        $post = $this->article('Original');
        $old = $post->postTranslations()->firstOrFail();
        $old->delete();
        $new = $post->postTranslations()->create(['language_id' => Language::ID, 'title' => 'Replacement', 'content' => 'Body']);
        try {
            $old->restore();
            $this->fail('Conflicting restore accepted');
        } catch (ValidationException) {
            $this->assertNotNull($old->fresh()->deleted_at);
            $this->assertSame('Replacement', $post->fresh()->postTranslation->title);
        }
        $post->delete();
        $post->restore();
        $this->assertSame(1, $post->postTranslations()->count());
        $this->assertSame($new->id, $post->postTranslation->id);
    }

    public function test_legacy_duplicate_preflight_leaves_records_intact(): void
    {
        $migration = require database_path('migrations/2026_10_09_150000_enforce_active_translation_uniqueness.php');
        $migration->down();
        $post = $this->article('Legacy original');
        DB::table('post_translations')->insert(['post_id' => $post->id, 'language_id' => Language::ID, 'title' => 'Legacy duplicate', 'content' => 'Body']);
        $this->artisan('public-data:check', ['--json' => true])->expectsOutputToContain('duplicate_translations')->assertExitCode(1);
        try {
            $migration->up();
            $this->fail('Duplicate accepted');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('Duplicate active translations', $e->getMessage());
            $this->assertSame(2, $post->postTranslations()->count());
        }
        DB::table('post_translations')->where('title', 'Legacy duplicate')->delete();
        $migration->up();
    }

    public function test_post_restore_does_not_resurrect_manually_deleted_translation(): void
    {
        $post = $this->article('Original');
        $original = $post->postTranslations()->firstOrFail();
        $original->delete();
        $manual = $post->postTranslations()->create(['language_id' => Language::ID, 'title' => 'Manual deletion', 'content' => 'Body']);
        $manual->delete();
        $original->restore();
        $post->delete();
        $post->restore();
        $this->assertSame($original->id, $post->postTranslations()->firstOrFail()->id);
        $this->assertNotNull($manual->fresh()->deleted_at);
        $this->assertSame(1, $post->postTranslations()->count());
    }
}

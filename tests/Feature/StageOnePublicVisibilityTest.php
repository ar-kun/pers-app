<?php

namespace Tests\Feature;

use App\Filament\PersUser\Pages\Post as NewsPage;
use App\Filament\PersUser\Pages\ShowPost;
use App\Filament\PersUser\Pages\WriteWork;
use App\Models\Category;
use App\Models\Language;
use App\Models\Post;
use App\Models\Status;
use App\Models\Type;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StageOnePublicVisibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->seed(DatabaseSeeder::class);
        $this->travelTo(now()->setDate(2026, 10, 8)->setTime(12, 0));
        $this->app->setLocale('en');
        Filament::setCurrentPanel(Filament::getPanel('persUser'));
        Filament::bootCurrentPanel();
    }

    private function article(string $slug, array $attributes = [], int $language = Language::EN): Post
    {
        $post = Post::create([...[
            'slug' => $slug, 'status_id' => Status::PUBLISHED, 'published_at' => now()->subDay(),
            'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS,
        ], ...$attributes]);
        $post->postTranslations()->create(['language_id' => $language, 'title' => 'Title '.$slug, 'content' => '<p>Content '.$slug.'</p>']);

        return $post;
    }

    #[DataProvider('hiddenStates')]
    public function test_nonpublic_slug_is_404_and_excluded_from_archives_and_recommendations(string $state): void
    {
        $main = $this->article('visible-main');
        $hidden = $this->article('hidden-fixture');
        match ($state) {
            'future' => $hidden->update(['published_at' => now()->addDay()]),
            'null date' => \Illuminate\Support\Facades\DB::table('posts')->where('id', $hidden->id)->update(['published_at' => null]),
            'draft' => $hidden->update(['status_id' => Status::DRAFT]),
            'pending' => $hidden->update(['status_id' => Status::PENDING]),
            'archived' => $hidden->update(['status_id' => Status::ARCHIVED]),
            'trashed' => $hidden->delete(),
            'missing locale' => $hidden->postTranslations()->update(['language_id' => Language::ID]),
            'empty title' => $hidden->postTranslations()->update(['title' => '']),
        };
        $this->get(ShowPost::getUrl(['slug' => $hidden->slug]))->assertNotFound();
        Livewire::test(NewsPage::class)->assertSee('Title visible-main')->assertDontSee('Title hidden-fixture');
        $detail = Livewire::test(ShowPost::class, ['slug' => $main->slug])->assertSee('Title visible-main')->assertDontSee('Title hidden-fixture');
        $this->assertFalse($detail->get('relatedPosts')->contains('id', $hidden->id));
        $this->assertFalse($detail->get('randomPosts')->contains('id', $hidden->id));
        $hidden->update(['category_id' => Category::KARYA_TULIS, 'type_id' => Type::WRITTEN_WORK]);
        Livewire::test(WriteWork::class)->assertDontSee('Title hidden-fixture');
    }

    public static function hiddenStates(): array
    {
        return array_combine($states = ['future', 'null date', 'draft', 'pending', 'archived', 'trashed', 'missing locale', 'empty title'], array_map(fn ($state) => [$state], $states));
    }

    public function test_today_is_visible_but_tomorrow_is_hidden_in_application_timezone(): void
    {
        config(['app.timezone' => 'Asia/Jakarta']);
        $this->travelTo(\Illuminate\Support\Carbon::parse('2026-10-08 00:01:00', 'Asia/Jakarta'));
        $today = $this->article('today', ['published_at' => '2026-10-08']);
        $this->article('tomorrow', ['published_at' => '2026-10-09']);
        $this->assertSame([$today->id], Post::publiclyVisible()->pluck('id')->all());
        $this->get(ShowPost::getUrl(['slug' => 'today']))->assertOk();
        $this->get(ShowPost::getUrl(['slug' => 'tomorrow']))->assertNotFound();
        $this->get(ShowPost::getUrl(['slug' => 'does-not-exist']))->assertNotFound();
    }

    public function test_existing_livewire_detail_rechecks_publication_after_archive(): void
    {
        $post = $this->article('then-archived');
        $page = Livewire::test(ShowPost::class, ['slug' => $post->slug]);
        $post->update(['status_id' => Status::ARCHIVED]);
        $page->call('$refresh')->assertNotFound();
    }

    public function test_written_cards_use_their_own_eager_loaded_translation_without_global_queries(): void
    {
        $this->article('internal-first', ['status_id' => Status::PENDING]);
        foreach (['first-work', 'second-work'] as $slug) {
            $this->article($slug, ['category_id' => Category::KARYA_TULIS, 'type_id' => Type::WRITTEN_WORK]);
        }
        $this->article('other-language-work', ['category_id' => Category::KARYA_TULIS, 'type_id' => Type::WRITTEN_WORK], Language::ID);
        DB::enableQueryLog();
        DB::flushQueryLog();
        Livewire::test(WriteWork::class)->assertSee('Title first-work')->assertSee('Title second-work')
            ->assertSee('Content first-work')->assertSee('Content second-work')
            ->assertDontSee('Title internal-first')->assertDontSee('Title other-language-work');
        $queries = array_filter(DB::getQueryLog(), fn ($query) => str_starts_with($query['query'], 'select * from "post_translations"'));
        DB::disableQueryLog();
        $this->assertNotEmpty($queries);
        foreach ($queries as $query) {
            $this->assertStringContainsString('post_id', $query['query']);
        }
    }

    public function test_search_and_title_sort_do_not_select_hidden_or_other_locale_translation(): void
    {
        $post = $this->article('english');
        $post->postTranslations()->create(['language_id' => Language::ID, 'title' => 'Unrelated Indonesian title', 'content' => '<p>Secret matching term</p>']);
        Livewire::test(NewsPage::class)->set('search', 'Secret matching term')->assertDontSee('Title english');
        Livewire::test(NewsPage::class)->set('sortBy', 'title')->assertSee('Title english')->assertDontSee('Unrelated Indonesian title');
    }
}

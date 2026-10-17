<?php

namespace Tests\Feature;

use App\Filament\PersUser\Pages\Dashboard;
use App\Filament\PersUser\Pages\ShowPost;
use App\Models\Category;
use App\Models\Language;
use App\Models\Post;
use App\Models\Status;
use App\Models\Type;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StageFourHomeNewsTest extends TestCase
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

    private function article(string $title, array $attributes = []): Post
    {
        $post = Post::create([...['slug' => 'news-'.Post::withTrashed()->count(), 'status_id' => Status::PUBLISHED, 'published_at' => now()->subDay(), 'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS], ...$attributes]);
        $post->postTranslations()->create(['language_id' => Language::ID, 'title' => $title, 'content' => '<p>Actual CMS body</p>']);

        return $post;
    }

    #[DataProvider('smallCounts')]
    public function test_carousel_supports_zero_one_and_two_items(int $count): void
    {
        for ($i = 0; $i < $count; $i++) {
            $this->article('News '.$i);
        }
        $items = (new Dashboard)->getLatestNews();
        $this->assertCount($count, $items);
        $response = $this->get(Dashboard::getUrl())->assertOk()->assertDontSee('Figma ipsum')->assertDontSee('Lorem ipsum')->assertDontSee('25 2023');
        if ($count === 0) {
            $response->assertSee('No news has been published yet.');
            $response->assertDontSee('data-news-slot=', false);
        } else {
            foreach ($items as $item) {
                $response->assertSee($item['title'])->assertSee('href="'.$item['url'].'"', false);
            }
            $dom = new \DOMDocument;
            @$dom->loadHTML($response->getContent());
            $xpath = new \DOMXPath($dom);
            $slots = $xpath->query('//section[@id="news"]//article[@data-news-slot and not(@inert)]');
            $this->assertSame(3, $slots->length);
            $expected = $count === 1 ? [$items[0]['id'], $items[0]['id'], $items[0]['id']] : [$items[0]['id'], $items[1]['id'], $items[0]['id']];
            $this->assertSame($expected, array_map(fn ($slot) => (int) $slot->getAttribute('data-news-id'), iterator_to_array($slots)));
        }
        if ($count < 2) {
            $response->assertDontSee('aria-label="Next news"', false);
        } else {
            $response->assertSee('aria-label="Next news"', false);
        }
    }

    public static function smallCounts(): array
    {
        return [[0], [1], [2]];
    }

    public function test_carousel_renders_three_ordered_slots_with_only_the_center_featured_and_six_dots(): void
    {
        foreach (range(1, 8) as $i) {
            $this->article('Story '.$i);
        }
        $items = (new Dashboard)->getLatestNews();
        $response = $this->get(Dashboard::getUrl())->assertOk();
        $dom = new \DOMDocument;
        @$dom->loadHTML($response->getContent());
        $xpath = new \DOMXPath($dom);
        $slots = $xpath->query('//section[@id="news"]//article[@data-news-slot and not(@inert)]');
        $this->assertSame(3, $slots->length);
        $buffers = $xpath->query('//section[@id="news"]//article[@inert and @aria-hidden="true"]');
        $this->assertSame(2, $buffers->length);
        $this->assertSame(array_column(array_slice($items, 0, 3), 'id'), array_map(fn ($slot) => (int) $slot->getAttribute('data-news-id'), iterator_to_array($slots)));
        foreach (['left', 'center', 'right'] as $index => $position) {
            $this->assertSame($position, $slots->item($index)->getAttribute('data-news-slot'));
            $this->assertSame($items[$index]['url'], $slots->item($index)->getElementsByTagName('a')->item(0)->getAttribute('href'));
        }
        $featured = $xpath->query('//section[@id="news"]//article[contains(@class,"home-news-card--featured")]');
        $this->assertSame(1, $featured->length);
        $this->assertSame('center', $featured->item(0)->getAttribute('data-news-slot'));
        $dots = $xpath->query('//section[@id="news"]//button[@class="home-news-dot"]');
        $this->assertSame(6, $dots->length);
        foreach ($dots as $index => $dot) {
            $this->assertSame($index === 1 ? 'true' : 'false', $dot->getAttribute('aria-pressed'));
            $this->assertSame('', trim($dot->textContent));
        }
        $this->assertSame(2, $xpath->query('//section[@id="news"]//button[contains(@class,"home-news-arrow")]')->length);
        $response->assertDontSee(':disabled="current', false);
    }

    public function test_news_is_latest_limited_and_ties_are_deterministic(): void
    {
        $ids = [];
        for ($i = 0; $i < 8; $i++) {
            $ids[] = $this->article('Same-day '.$i)->id;
        }
        $latest = $this->article('Newest', ['published_at' => now()]);
        $this->assertSame([$latest->id, ...array_slice($ids, 0, 5)], array_column((new Dashboard)->getLatestNews(), 'id'));
    }

    public function test_home_uses_same_visibility_and_language_resolver_as_detail(): void
    {
        $visible = $this->article('Indonesian fallback');
        foreach (['draft', 'pending', 'archived', 'future', 'no-date', 'trashed', 'no-translation'] as $state) {
            $post = $this->article('Hidden '.$state);
            match ($state) {
                'draft' => $post->update(['status_id' => Status::DRAFT]),'pending' => $post->update(['status_id' => Status::PENDING]),'archived' => $post->update(['status_id' => Status::ARCHIVED]),'future' => $post->update(['published_at' => now()->addDay()]),'no-date' => DB::table('posts')->where('id', $post->id)->update(['published_at' => null]),'trashed' => $post->delete(),'no-translation' => $post->postTranslations()->delete()
            };
        }
        $this->article('Written excluded', ['category_id' => Category::KARYA_TULIS, 'type_id' => Type::WRITTEN_WORK]);
        $this->article('Announcement excluded', ['type_id' => Type::ANNOUNCEMENT]);
        $items = (new Dashboard)->getLatestNews();
        $this->assertSame([$visible->id], array_column($items, 'id'));
        $this->assertSame('id', $items[0]['language']);
        $visible->postTranslations()->create(['language_id' => Language::EN, 'title' => 'English selected', 'content' => 'English body']);
        $items = (new Dashboard)->getLatestNews();
        $this->assertSame('English selected', $items[0]['title']);
        $this->get(ShowPost::getUrl(['slug' => $visible->slug]))->assertOk()->assertSee('English selected');
    }

    public function test_home_does_not_cache_old_publication_or_include_private_attributes(): void
    {
        $post = $this->article('Live story');
        $post->postTranslations()->firstOrFail()->update(['content' => '<p>CMS &amp; body</p>']);
        $page = new Dashboard;
        $this->assertSame('CMS & body', $page->getLatestNews()[0]['excerpt']);
        $this->assertCount(1, $page->getLatestNews());
        $keys = array_keys($page->getLatestNews()[0]);
        $this->assertSame(['id', 'title', 'excerpt', 'language', 'published_at', 'date', 'image', 'url'], $keys);
        $post->update(['status_id' => Status::ARCHIVED]);
        $this->assertCount(0, $page->getLatestNews());
    }
}

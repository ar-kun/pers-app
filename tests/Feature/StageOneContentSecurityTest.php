<?php

namespace Tests\Feature;

use App\Filament\PersUser\Pages\ShowPost;
use App\Filament\Resources\Writtens\Pages\CreateWritten;
use App\Filament\Resources\Writtens\Pages\ViewWritten;
use App\Models\Category;
use App\Models\Language;
use App\Models\Post;
use App\Models\Status;
use App\Models\Type;
use App\Models\User;
use App\Models\Written;
use App\Support\ArticleHtml;
use App\Support\ImageUpload;
use Database\Seeders\DatabaseSeeder;
use DOMDocument;
use DOMXPath;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class StageOneContentSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->seed(DatabaseSeeder::class);
        $this->app->setLocale('id');
    }

    private function unsafeHtml(): string
    {
        return '<h2>Editorial heading</h2><p><strong>Editorial text</strong></p><table><tbody><tr><td>Table cell</td></tr></tbody></table><a href="https://example.test">Safe link</a><img src="/storage/safe.png" onerror="alert(1)"><script>alert(1)</script><a href="javascript:alert(1)">Bad link</a><iframe src="https://example.test"></iframe><svg onload="alert(1)"></svg><p style="background:url(javascript:alert(1))" onclick="alert(1)">Style fixture</p>';
    }

    private function assertSafe(string $html): void
    {
        $dom = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $dom->loadHTML($html);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $xpath = new DOMXPath($dom);
        $this->assertSame(0, $xpath->query('//script|//iframe|//svg|//@onerror|//@onclick|//@onload')->length);
        $this->assertStringNotContainsString('javascript:', strtolower($html));
        $this->assertStringContainsString('<h2>Editorial heading</h2>', $html);
        $this->assertStringContainsString('<strong>Editorial text</strong>', $html);
        $this->assertStringContainsString('<td>Table cell</td>', $html);
        $this->assertStringContainsString('https://example.test', $html);
        $this->assertStringContainsString('/storage/safe.png', $html);
    }

    public function test_allowlist_preserves_editorial_content_and_removes_active_html(): void
    {
        $this->assertSafe(app(ArticleHtml::class)->sanitize($this->unsafeHtml()));
    }

    public function test_written_approval_and_legacy_public_output_are_sanitized(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
        Livewire::test(CreateWritten::class)->fillForm([
            'name_or_pseudonym' => 0, 'author_name' => 'Fixture author', 'institution' => 'Fixture institution',
            'title' => 'Sanitizer pipeline fixture', 'content' => $this->unsafeHtml(),
        ])->call('create')->assertHasNoFormErrors();
        $written = Written::firstOrFail();
        $this->assertSafe($written->content);
        $written->update(['status_id' => Status::PENDING]);
        // Simulate pre-patch/raw persisted content entering approval.
        DB::table('writtens')->where('id', $written->id)->update(['content' => $this->unsafeHtml()]);
        $image = UploadedFile::fake()->createWithContent('poster.png', file_get_contents(public_path('assets/images/logo-ummi.png')));
        Livewire::test(ViewWritten::class, ['record' => $written->id])->callAction('approve', [
            'image' => $image, 'add_another_language' => 0,
        ])->assertHasNoActionErrors();
        $post = Post::where('written_id', $written->id)->firstOrFail();
        $this->assertSafe($post->postTranslations()->firstOrFail()->content);
        $this->assertMatchesRegularExpression('/[0-9a-f-]{36}\.png$/', $post->image);
        $post->update(['status_id' => Status::PUBLISHED, 'published_at' => now()->subDay()]);
        $translation = $post->postTranslations()->firstOrFail();
        DB::table('post_translations')->where('id', $translation->id)->update(['content' => $this->unsafeHtml()]);
        Filament::setCurrentPanel(Filament::getPanel('persUser'));
        Filament::bootCurrentPanel();
        $response = $this->get(ShowPost::getUrl(['slug' => $post->slug]));
        $response->assertOk()->assertSee('Editorial heading')->assertDontSee('javascript:alert(1)', false)->assertDontSee('onerror="alert(1)"', false);
        // Page chrome contains legitimate scripts; inspect the sanitized body separately.
        $this->assertSafe($translation->fresh()->safe_content);
    }

    public function test_same_original_name_does_not_control_storage_paths(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $user = User::factory()->create();
        $user->assignRole('user');
        $this->actingAs($user);
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
        $paths = [];
        for ($i = 0; $i < 2; $i++) {
            $image = UploadedFile::fake()->createWithContent('client-name.png', file_get_contents(public_path('assets/images/logo-ummi.png')));
            Livewire::test(CreateWritten::class)->fillForm([
                'name_or_pseudonym' => 0, 'author_name' => 'Fixture author', 'institution' => 'Fixture institution',
                'title' => 'Upload fixture '.$i, 'content' => '<p>Fixture content.</p>', 'featured_image' => $image,
            ])->call('create')->assertHasNoFormErrors();
            $path = Written::latest('id')->firstOrFail()->featured_image;
            $paths[] = $path;
            $this->assertMatchesRegularExpression('/[0-9a-f-]{36}\.png$/', $path);
            $this->assertStringNotContainsString('client-name', $path);
            Storage::disk(config('filament.default_filesystem_disk', config('filesystems.default')))->assertExists($path);
        }
        $this->assertNotSame($paths[0], $paths[1]);
    }

    public function test_real_file_mime_determines_extension_even_when_original_name_is_executable(): void
    {
        $path = tempnam(sys_get_temp_dir(), 'image-security-');
        try {
            file_put_contents($path, file_get_contents(public_path('assets/images/logo-ummi.png')));
            $file = new UploadedFile($path, 'untrusted.php', null, null, true);
            $this->assertMatchesRegularExpression('/^[0-9a-f-]{36}\\.png$/', ImageUpload::name($file));
            $this->assertNotSame(ImageUpload::name($file), ImageUpload::name($file));
        } finally {
            unlink($path);
        }
    }

    public function test_create_post_form_stores_safe_content_and_uuid_image(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $root = User::factory()->create();
        $root->assignRole('super_admin');
        $this->actingAs($root);
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
        Livewire::test(\App\Filament\Resources\Posts\Pages\CreatePost::class)->fillForm([
            'slug' => 'direct-post-fixture', 'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS,
            'status_id' => Status::PUBLISHED, 'published_at' => now(),
            'image' => UploadedFile::fake()->createWithContent('client.png', file_get_contents(public_path('assets/images/logo-ummi.png'))),
            'postTranslations' => [['language_id' => Language::ID, 'title' => 'Direct post fixture', 'content' => $this->unsafeHtml()]],
        ])->call('create')->assertHasNoFormErrors();
        $post = Post::where('slug', 'direct-post-fixture')->firstOrFail();
        $this->assertMatchesRegularExpression('/[0-9a-f-]{36}\\.png$/', $post->image);
        $this->assertSafe($post->postTranslations()->firstOrFail()->content);
    }

    public function test_nonimage_upload_is_rejected_without_creating_a_written(): void
    {
        Storage::fake('local');
        $user = User::factory()->create();
        $user->assignRole('user');
        $this->actingAs($user);
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
        Livewire::test(CreateWritten::class)->fillForm([
            'name_or_pseudonym' => 0, 'author_name' => 'Fixture author', 'institution' => 'Fixture institution',
            'title' => 'Rejected upload fixture', 'content' => '<p>Fixture content.</p>',
            'featured_image' => UploadedFile::fake()->createWithContent('not-an-image.php', '<?php echo "fixture";'),
        ])->call('create')->assertHasFormErrors(['featured_image']);
        $this->assertDatabaseCount('writtens', 0);
    }
}

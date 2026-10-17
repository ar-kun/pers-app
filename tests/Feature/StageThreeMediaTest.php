<?php

namespace Tests\Feature;

use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Writtens\Pages\CreateWritten;
use App\Models\Category;
use App\Models\Language;
use App\Models\Post;
use App\Models\Type;
use App\Models\User;
use App\Models\Written;
use App\Support\MediaStorage;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class StageThreeMediaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        config(['filesystems.default' => 'local']);
        Storage::fake('local');
        Storage::fake('public');
        $this->app->setLocale('id');
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
    }

    private function image(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('client.png', file_get_contents(public_path('assets/images/logo-ummi.png')));
    }

    public function test_post_image_uses_public_disk_and_integer_type_directory_with_local_default(): void
    {
        $actor = User::factory()->create();
        $actor->assignRole('admin');
        $this->actingAs($actor);
        Livewire::test(CreatePost::class)->fillForm([
            'slug' => 'media-news', 'image' => $this->image(), 'category_id' => Category::INTERNAL, 'type_id' => (string) Type::NEWS,
            'postTranslations' => [['language_id' => Language::ID, 'title' => 'Media news', 'content' => '<p>Body</p>']],
        ])->call('create')->assertHasNoFormErrors();
        $post = Post::firstOrFail();
        $this->assertMatchesRegularExpression('/^post-news\/[a-f0-9-]{36}\.png$/', $post->image);
        Storage::disk('public')->assertExists($post->image);
        Storage::disk('local')->assertMissing($post->image);
        $this->assertSame(Storage::disk('public')->url($post->image), MediaStorage::url($post->image));
        $this->assertSame('post-written-work', MediaStorage::postDirectory((string) Type::WRITTEN_WORK));
    }

    public function test_written_image_is_private_and_download_reads_same_disk(): void
    {
        $actor = User::factory()->create();
        $actor->assignRole('user');
        $this->actingAs($actor);
        Livewire::test(CreateWritten::class)->fillForm([
            'name_or_pseudonym' => 0, 'author_name' => $actor->name, 'institution' => 'Fixture',
            'title' => 'Private draft', 'content' => '<p>Draft</p>', 'featured_image' => $this->image(),
        ])->call('create')->assertHasNoFormErrors();
        $written = Written::firstOrFail();
        Storage::disk('local')->assertExists($written->featured_image);
        Storage::disk('public')->assertMissing($written->featured_image);
        $this->assertInstanceOf(\Symfony\Component\HttpFoundation\StreamedResponse::class, MediaStorage::downloadWritten($written));
        $stranger = User::factory()->create();
        $stranger->assignRole('user');
        $this->actingAs($stranger);
        $this->expectException(\Illuminate\Auth\Access\AuthorizationException::class);
        MediaStorage::downloadWritten($written);
    }

    public function test_inventory_reports_legacy_and_missing_files_without_copying_drafts(): void
    {
        $actor = User::factory()->create();
        $written = Written::create(['user_id' => $actor->id, 'status_id' => \App\Models\Status::DRAFT, 'title' => 'Fixture', 'content' => 'Body', 'featured_image' => 'writtens/legacy.png']);
        Storage::disk('public')->put($written->featured_image, 'legacy');
        Post::create(['slug' => 'legacy-media', 'category_id' => Category::INTERNAL, 'type_id' => Type::NEWS, 'status_id' => \App\Models\Status::PENDING, 'image' => 'post-news/legacy.png']);
        Storage::disk('local')->put('post-news/legacy.png', 'legacy');
        $this->artisan('media:inventory', ['--json' => true])->expectsOutputToContain('copy_required')->assertExitCode(1);
        Storage::disk('local')->assertMissing($written->featured_image);
        Storage::disk('public')->assertMissing('post-news/legacy.png');
    }

    public function test_invalid_paths_cannot_be_used_for_urls_or_downloads(): void
    {
        $this->assertNull(MediaStorage::url('../private.txt'));
        $this->assertNull(MediaStorage::url('https://attacker.test/x'));
        $actor = User::factory()->create();
        $actor->assignRole('user');
        $this->actingAs($actor);
        $written = Written::create(['user_id' => $actor->id, 'status_id' => \App\Models\Status::DRAFT, 'title' => 'Fixture', 'content' => 'Body', 'featured_image' => '../private.txt']);
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        MediaStorage::downloadWritten($written);
    }

    public function test_private_image_from_another_author_cannot_be_attached_to_a_written(): void
    {
        $owner = User::factory()->create();
        $owner->assignRole('user');
        $this->actingAs($owner);
        $stranger = User::factory()->create();
        $path = MediaStorage::writtenDirectory($stranger->id).'/foreign.png';
        Storage::disk('local')->put($path, file_get_contents(public_path('assets/images/logo-ummi.png')));
        $written = Written::create(['user_id' => $owner->id, 'status_id' => \App\Models\Status::DRAFT, 'title' => 'My draft', 'content' => 'Body']);
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        app(\App\Support\WrittenActions::class)->update($owner, $written, ['featured_image' => $path]);
    }
}

<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\Login;
use App\Filament\PersUser\Pages\Post as NewsPage;
use App\Filament\Resources\Writtens\Pages\CreateWritten;
use App\Models\Category;
use App\Models\Language;
use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\Status;
use App\Models\Type;
use App\Models\User;
use App\Models\Written;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class LivewireCompatibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->seed(DatabaseSeeder::class);
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
    }

    public function test_login_authenticates_valid_credentials_through_livewire(): void
    {
        $user = User::factory()->create(['password' => Hash::make('Compatibility-Password-92!')]);
        $user->assignRole('user');

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'Compatibility-Password-92!'])
            ->call('authenticate')
            ->assertHasNoFormErrors();

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_invalid_credentials_through_livewire(): void
    {
        $user = User::factory()->create();
        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'Incorrect-Password-92!'])
            ->call('authenticate')
            ->assertHasFormErrors(['email']);
        $this->assertGuest();
    }

    public function test_contributor_form_creates_a_draft_through_livewire(): void
    {
        $user = $this->contributor();
        Livewire::test(CreateWritten::class)
            ->fillForm($this->writtenInput($user))
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('writtens', [
            'user_id' => $user->id,
            'title' => 'Compatibility written work',
            'status_id' => Status::DRAFT,
        ]);
    }

    public function test_invalid_contributor_form_does_not_create_a_record(): void
    {
        $user = $this->contributor();
        Livewire::test(CreateWritten::class)
            ->fillForm([...$this->writtenInput($user), 'title' => ''])
            ->call('create')
            ->assertHasFormErrors(['title' => 'required']);
        $this->assertDatabaseCount('writtens', 0);
    }

    public function test_featured_image_upload_is_saved_by_the_filament_form(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $user = $this->contributor();
        $image = UploadedFile::fake()->createWithContent(
            'compatibility.png',
            file_get_contents(public_path('assets/images/logo-ummi.png')),
        );

        Livewire::test(CreateWritten::class)
            ->fillForm([...$this->writtenInput($user), 'featured_image' => $image])
            ->call('create')
            ->assertHasNoFormErrors();

        $written = Written::firstOrFail();
        $this->assertNotEmpty($written->featured_image);
        Storage::disk(config('filament.default_filesystem_disk', config('filesystems.default')))
            ->assertExists($written->featured_image);
    }

    public function test_public_archive_pagination_and_search_updates_rendered_results(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('persUser'));
        Filament::bootCurrentPanel();
        $this->app->setLocale('en');
        for ($index = 1; $index <= 10; $index++) {
            $post = Post::create([
                'slug' => 'compatibility-article-'.$index,
                'published_at' => now()->subDay(),
                'category_id' => Category::INTERNAL,
                'type_id' => Type::NEWS,
                'status_id' => Status::PUBLISHED,
            ]);
            PostTranslation::create([
                'post_id' => $post->id,
                'language_id' => Language::EN,
                'title' => sprintf('Compatibility article %02d', $index),
                'content' => '<p>Compatibility content.</p>',
            ]);
        }

        Livewire::test(NewsPage::class)
            ->call('nextPage')
            ->assertSet('paginators.page', 2)
            ->set('search', 'Compatibility article 01')
            ->assertSet('paginators.page', 1)
            ->assertSee('Compatibility article 01')
            ->assertDontSee('Compatibility article 02');
    }

    private function contributor(): User
    {
        $user = User::factory()->create();
        $user->assignRole('user');
        $this->actingAs($user);

        return $user;
    }

    private function writtenInput(User $user): array
    {
        return [
            'name_or_pseudonym' => 0,
            'author_name' => $user->name,
            'institution' => 'Compatibility institution',
            'title' => 'Compatibility written work',
            'content' => '<p>Compatibility content.</p>',
        ];
    }
}

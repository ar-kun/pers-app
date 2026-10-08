<?php

namespace Tests\Feature;

use App\Filament\Resources\Users\Pages\CreateUser;
use App\Models\User;
use Database\Seeders\ShieldSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LaravelSecurityCompatibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
    }

    #[DataProvider('emailValues')]
    public function test_email_rules_reject_line_breaks_and_preserve_normal_addresses(string $email, bool $valid): void
    {
        foreach (['email', 'email:rfc'] as $rule) {
            $this->assertSame($valid, Validator::make(['email' => $email], ['email' => ['required', $rule]])->passes());
        }
    }

    #[DataProvider('unsafeEmailValues')]
    public function test_management_user_form_rejects_line_breaks_without_creating_user(string $email): void
    {
        $this->seed(ShieldSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('super_admin');
        $this->actingAs($admin);
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();

        Livewire::test(CreateUser::class)
            ->fillForm(['name' => 'Email fixture', 'email' => $email, 'password' => 'Fixture-Password-92!'])
            ->call('create')
            ->assertHasFormErrors(['email' => 'email']);

        $this->assertDatabaseCount('users', 1);
    }

    #[DataProvider('filePaths')]
    public function test_private_temporary_file_url_preserves_path_and_enforces_expiry(string $path): void
    {
        $disk = $this->privateDisk();
        $disk->put($path, 'Private security fixture');
        $url = $disk->temporaryUrl($path, now()->addMinute());

        $this->get($url)->assertOk()->assertStreamedContent('Private security fixture');
        $this->get(str_replace('signature=', 'signature=invalid', $url))->assertForbidden();
        $this->travel(2)->minutes();
        $this->get($url)->assertForbidden();
    }

    public function test_temporary_upload_url_cannot_be_used_to_download_private_file(): void
    {
        $disk = $this->privateDisk();
        $path = 'security/private.txt';
        $disk->put($path, 'Private security fixture');
        $upload = $disk->temporaryUploadUrl($path, now()->addMinute());

        $this->get($upload['url'])->assertForbidden();
        $this->assertSame('Private security fixture', $disk->get($path));
    }

    private function privateDisk(): \Illuminate\Filesystem\LocalFilesystemAdapter
    {
        $root = Storage::fake('local')->path('');
        // Rebuild in the isolated fake directory without Storage::fake's unsigned URL callbacks.
        $disk = Storage::build(['driver' => 'local', 'root' => $root])
            ->diskName('local')
            ->shouldServeSignedUrls(true, fn () => app('url'));
        Storage::set('local', $disk);

        return $disk;
    }

    public static function emailValues(): array
    {
        return [
            ...array_map(fn (array $case) => [$case[0], false], self::unsafeEmailValues()),
            'ordinary email' => ['editor+news@example.test', true],
        ];
    }

    public static function unsafeEmailValues(): array
    {
        return [
            'quoted CRLF' => ["\"fixture\r\n injected\"@example.test"],
            'quoted CR' => ["\"fixture\r injected\"@example.test"],
            'quoted LF' => ["\"fixture\n injected\"@example.test"],
            'appended header' => ["editor@example.test\r\nBcc: fixture@example.test"],
        ];
    }

    public static function filePaths(): array
    {
        return [
            'ordinary filename' => ['security/private.txt'],
            'URL delimiters in filename' => ['security/private#fragment?expires=0.txt'],
        ];
    }
}

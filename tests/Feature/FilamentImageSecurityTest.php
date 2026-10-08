<?php

namespace Tests\Feature;

use App\Filament\Resources\Members\Pages\ManageMembers;
use App\Models\Member;
use App\Models\User;
use Database\Seeders\ShieldSeeder;
use DOMDocument;
use DOMXPath;
use Filament\Facades\Filament;
use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ImageColumn;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class FilamentImageSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
        $this->seed(ShieldSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('super_admin');
        $this->actingAs($user);
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
    }

    #[DataProvider('imageValues')]
    public function test_image_column_does_not_create_injected_html(string $value): void
    {
        $page = Livewire::test(ManageMembers::class)->instance();
        $member = new Member(['name' => 'Image fixture', 'photo' => $value]);
        $column = ImageColumn::make('photo')->table($page->getTable())->record($member);
        $this->assertSafeImageMarkup($column->toHtml(), $value);
    }

    #[DataProvider('imageValues')]
    public function test_member_image_entry_does_not_create_injected_html(string $value): void
    {
        $page = Livewire::test(ManageMembers::class)->instance();
        $member = new Member(['name' => 'Image fixture', 'photo' => $value]);
        $entry = ImageEntry::make('photo');
        $schema = Schema::make($page)->record($member)->components([$entry]);
        $schema->getComponents();
        $this->assertSafeImageMarkup($entry->toHtml(), $value);
    }

    public static function imageValues(): array
    {
        return [
            'attribute injection' => ['data:image/png;base64,fixture" onerror="alert(1)'],
            'element injection' => ['data:image/png;base64,fixture"><script>alert(1)</script><img src="x'],
            'ordinary image' => ['https://example.test/member.png'],
        ];
    }

    private function assertSafeImageMarkup(string $html, string $value): void
    {
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        try {
            $document->loadHTML($html);
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previous);
        }
        $xpath = new DOMXPath($document);
        $this->assertSame(0, $xpath->query('//script')->length);
        $this->assertSame(0, $xpath->query('//img[@onerror]')->length);
        $this->assertSame(1, $xpath->query('//img')->length);
        $this->assertSame($value, $xpath->query('//img')->item(0)->getAttribute('src'));
    }
}

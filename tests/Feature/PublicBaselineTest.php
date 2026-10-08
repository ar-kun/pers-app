<?php

namespace Tests\Feature;

use App\Filament\PersUser\Pages\ShowPost;
use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PublicBaselineTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
    }

    public function test_home_is_accessible_to_a_guest(): void
    {
        $this->get(route('filament.persUser.pages.home'))
            ->assertOk();
    }

    public function test_public_root_redirects_to_home(): void
    {
        $this->get(route('filament.persUser.home'))
            ->assertRedirect(route('filament.persUser.pages.home'));
    }

    public function test_empty_news_archive_is_accessible_to_a_guest(): void
    {
        $this->get(route('filament.persUser.pages.post'))
            ->assertOk();
    }

    public function test_empty_written_work_archive_is_accessible_to_a_guest(): void
    {
        $this->get(route('filament.persUser.pages.write-work'))
            ->assertOk();
    }

    public function test_empty_member_directory_is_accessible_to_a_guest(): void
    {
        $this->get(route('filament.persUser.pages.our-member'))
            ->assertOk();
    }

    public function test_contact_page_renders_the_configured_company(): void
    {
        Company::query()->create([
            'name' => 'Baseline Press',
            'slug' => 'baseline-press',
            'about' => 'Profil organisasi untuk fixture pengujian.',
            'about_en' => 'Organization profile for a test fixture.',
        ]);

        $this->get(route('filament.persUser.pages.contact-us'))
            ->assertOk()
            ->assertSeeText('Baseline Press');
    }

    public function test_unknown_article_slug_returns_not_found(): void
    {
        $this->get(ShowPost::getUrl([
            'slug' => 'baseline-missing-article',
        ], panel: 'persUser'))->assertNotFound();
    }

    public function test_management_dashboard_redirects_a_guest_to_login(): void
    {
        $this->get(route('filament.manage.pages.dashboard'))
            ->assertRedirect(route('filament.manage.auth.login'));
    }

    public function test_login_and_registration_forms_are_accessible_to_a_guest(): void
    {
        $this->get(route('filament.manage.auth.login'))->assertOk();
        $this->get(route('filament.manage.auth.register'))->assertOk();
    }
}

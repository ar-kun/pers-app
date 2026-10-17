<?php

namespace Tests\Feature;

use App\Filament\Pages\CompanyView;
use App\Filament\PersUser\Pages\ContactUs;
use App\Filament\PersUser\Pages\OurMember;
use App\Filament\PersUser\Pages\ShowPost;
use App\Filament\PersUser\Pages\WriteWork;
use App\Models\Category;
use App\Models\Company;
use App\Models\Department;
use App\Models\Language;
use App\Models\Member;
use App\Models\Mission;
use App\Models\Position;
use App\Models\Post;
use App\Models\Status;
use App\Models\Type;
use App\Models\User;
use App\Models\Vision;
use App\Support\CompanyActions;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class StageThreeOrganizationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->app->setLocale('id');
        Storage::fake('public');
        Storage::fake('local');
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
    }

    private function actor(string $role = 'admin'): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        return $user;
    }

    private function company(User $actor): Company
    {
        return app(CompanyActions::class)->create($actor, ['name' => 'Fixture company', 'about' => 'Profil Indonesia']);
    }

    public function test_default_seed_renders_public_pages_without_company(): void
    {
        $this->assertNull(Company::current());
        Filament::setCurrentPanel(Filament::getPanel('persUser'));
        Filament::bootCurrentPanel();
        foreach ([ContactUs::class, OurMember::class, WriteWork::class, \App\Filament\PersUser\Pages\Post::class, \App\Filament\PersUser\Pages\Dashboard::class] as $page) {
            $this->get($page::getUrl())->assertOk();
        }
        $this->get(ContactUs::getUrl())->assertSee(__('public_data.company_empty'));
    }

    public function test_bootstrap_company_upload_and_logo_hydration_work_without_development_seed(): void
    {
        $this->actor();
        $image = UploadedFile::fake()->createWithContent('client.png', file_get_contents(public_path('assets/images/logo-ummi.png')));
        $page = Livewire::test(CompanyView::class)->assertActionVisible('createCompany')->assertActionHidden('editCompany');
        $page->callAction('createCompany', ['name' => 'New organization', 'logo' => $image])->assertHasNoActionErrors();
        $company = Company::firstOrFail();
        $this->assertMatchesRegularExpression('/^company-logos\/[a-f0-9-]{36}\.png$/', $company->logo);
        Storage::disk('public')->assertExists($company->logo);
        Storage::disk('local')->assertMissing($company->logo);
        $page->mountAction('editCompany')->assertActionDataSet(['logo' => $company->logo]);
        $page->setActionData(['name' => 'Updated organization'])->callMountedAction()->assertHasNoActionErrors();
        $this->assertSame($company->logo, $company->fresh()->logo);
        $this->assertSame('Updated organization', $company->fresh()->name);
    }

    public function test_view_only_cannot_update_or_bootstrap_company(): void
    {
        $admin = $this->actor();
        $company = $this->company($admin);
        $viewer = $this->actor('user');
        $viewer->givePermissionTo('View:CompanyView');
        Livewire::test(CompanyView::class)->assertActionHidden('editCompany')->call('mountAction', 'editCompany')->call('callMountedAction');
        $this->assertSame('Fixture company', $company->fresh()->name);
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(CompanyActions::class)->update($viewer, $company->id, ['name' => 'Forged']);
    }

    public function test_duplicate_bootstrap_has_friendly_error_and_db_singleton(): void
    {
        $actor = $this->actor();
        $company = $this->company($actor);
        try {
            app(CompanyActions::class)->create($actor, ['name' => 'Second']);
            $this->fail('Duplicate company accepted');
        } catch (\Illuminate\Validation\ValidationException) {
            $this->assertSame(1, Company::count());
        }
        $this->expectException(\Illuminate\Database\QueryException::class);
        DB::table('companies')->insert(['name' => 'Bypassed', 'slug' => 'bypassed']);
    }

    public function test_scoped_statement_actions_work_for_valid_target_and_ignore_link_fields(): void
    {
        $actor = $this->actor();
        $company = $this->company($actor);
        foreach (['vision' => Vision::class, 'mission' => Mission::class] as $kind => $model) {
            app(CompanyActions::class)->createStatements($actor, $company->id, $kind, [['language_id' => Language::ID, 'content' => 'Original', 'is_active' => true, 'company_id' => 999]]);
            $target = $model::firstOrFail();
            Livewire::test(CompanyView::class)->callAction('edit'.ucfirst($kind), ['content' => 'Updated '.$kind, 'is_active' => true], arguments: [$kind => $target->id])->assertHasNoActionErrors();
            $this->assertSame('Updated '.$kind, $target->fresh()->content);
            $this->assertSame($company->id, $target->fresh()->company_id);
            Livewire::test(CompanyView::class)->callAction('delete'.ucfirst($kind), arguments: [$kind => $target->id])->assertHasNoActionErrors();
            $this->assertNotNull($target->fresh()->deleted_at);
        }
    }

    public function test_foreign_missing_and_trashed_targets_are_not_resolved(): void
    {
        $actor = $this->actor();
        $company = $this->company($actor);
        $foreignId = DB::table('companies')->insertGetId(['name' => 'Historical company', 'slug' => 'historical', 'deleted_at' => now()]);
        $foreign = Company::withTrashed()->findOrFail($foreignId);
        foreach (['vision' => Vision::class, 'mission' => Mission::class] as $kind => $model) {
            $other = $model::create(['company_id' => $foreign->id, 'language_id' => Language::ID, 'content' => 'Foreign', 'is_active' => true]);
            $deleted = $model::create(['company_id' => $company->id, 'language_id' => Language::ID, 'content' => 'Deleted', 'is_active' => true]);
            $deleted->delete();
            foreach ([$other->id, $deleted->id, 999999, 'invalid'] as $id) {
                try {
                    app(CompanyActions::class)->mutateStatement($actor, $company->id, $kind, $id, 'delete');
                    $this->fail('Invalid target accepted');
                } catch (\Illuminate\Database\Eloquent\ModelNotFoundException|\Symfony\Component\HttpKernel\Exception\HttpException) {
                    $this->assertNull($other->fresh()->deleted_at);
                }
            }
            Livewire::test(CompanyView::class)->call('mountAction', 'edit'.ucfirst($kind), [$kind => $other->id])->assertNotFound();
        }
    }

    public function test_stale_company_is_rejected_after_delete_and_replacement(): void
    {
        $actor = $this->actor();
        $company = $this->company($actor);
        $page = Livewire::test(CompanyView::class);
        $company->delete();
        $new = $this->company($actor);
        $page->call('$refresh')->assertNotFound();
        $this->assertNotSame($company->id, $new->id);
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(CompanyActions::class)->update($actor, $company->id, ['name' => 'Stale']);
    }

    public function test_revoked_permission_is_checked_at_mutation(): void
    {
        $admin = $this->actor();
        $company = $this->company($admin);
        $actor = $this->actor('user');
        $actor->givePermissionTo(['View:CompanyView', 'Update:CompanyView']);
        $stale = User::findOrFail($actor->id);
        $stale->getAllPermissions();
        $actor->revokePermissionTo('Update:CompanyView');
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(CompanyActions::class)->update($stale, $company->id, ['name' => 'Forged']);
    }

    public function test_deleted_parent_and_inactive_member_are_hidden_then_restore_returns_them(): void
    {
        $dept = Department::factory()->create();
        $position = Position::firstOrFail();
        $member = Member::factory()->create(['name' => 'Valid member', 'is_active' => true, 'department_id' => $dept->id, 'position_id' => $position->id, 'photo' => null]);
        Member::factory()->create(['name' => 'Inactive member', 'is_active' => false, 'department_id' => $dept->id, 'position_id' => $position->id]);
        $page = new OurMember;
        $this->assertSame(['Valid member'], $page->getMembersNames()->pluck('name')->all());
        $dept->delete();
        $this->assertCount(0, $page->getGroupedMembers());
        $this->assertCount(0, $page->getMembersNames());
        Filament::setCurrentPanel(Filament::getPanel('persUser'));
        Filament::bootCurrentPanel();
        $this->get(OurMember::getUrl())->assertOk()->assertDontSee('Valid member')->assertDontSee('Inactive member');
        $dept->restore();
        $position->delete();
        $this->assertCount(0, $page->getMembersNames());
        $position->restore();
        $this->assertSame(['Valid member'], $page->getMembersNames()->pluck('name')->all());
        $this->assertSame($member->id, $page->getGroupedMembers()->first()->first()->id);
    }

    public function test_member_photo_upload_uses_public_disk(): void
    {
        $this->actor();
        $dept = Department::factory()->create();
        Livewire::test(\App\Filament\Resources\Members\Pages\ManageMembers::class)->callAction('create', [
            'name' => 'Photo member', 'is_active' => true, 'department_id' => $dept->id, 'position_id' => Position::firstOrFail()->id,
            'photo' => UploadedFile::fake()->createWithContent('client.png', file_get_contents(public_path('assets/images/logo-ummi.png'))),
        ])->assertHasNoActionErrors();
        $member = Member::firstOrFail();
        Storage::disk('public')->assertExists($member->photo);
        Storage::disk('local')->assertMissing($member->photo);
        $this->assertMatchesRegularExpression('/^members\/[a-f0-9-]{36}\.png$/', $member->photo);
    }

    public function test_written_links_and_breadcrumb_target_the_actual_archive(): void
    {
        $post = Post::create(['slug' => 'linked-work', 'category_id' => Category::KARYA_TULIS, 'type_id' => Type::WRITTEN_WORK, 'status_id' => Status::PUBLISHED, 'published_at' => now()->subDay()]);
        $post->postTranslations()->create(['language_id' => Language::ID, 'title' => 'Linked work', 'content' => '<p>Written content</p>']);
        Filament::setCurrentPanel(Filament::getPanel('persUser'));
        Filament::bootCurrentPanel();
        $url = ShowPost::getUrl(['slug' => $post->slug]);
        $response = $this->get(WriteWork::getUrl())->assertOk();
        $this->assertGreaterThanOrEqual(2, substr_count($response->getContent(), 'href="'.$url.'"'));
        $this->get($url)->assertOk()->assertSee('href="'.WriteWork::getUrl().'"', false)->assertSee('Written content');
        $post->update(['status_id' => Status::ARCHIVED]);
        $this->get($url)->assertNotFound();
    }

    public function test_company_preflight_blocks_legacy_duplicates_and_keeps_custom_permissions(): void
    {
        $migration = require database_path('migrations/2026_10_09_160000_enforce_singleton_company_and_mutation_permissions.php');
        $migration->down();
        $actor = $this->actor();
        $this->company($actor);
        $other = Company::create(['name' => 'Other legacy', 'slug' => 'other-legacy']);
        $this->artisan('public-data:check', ['--json' => true])->expectsOutputToContain('active_company_ids')->assertExitCode(1);
        try {
            $migration->up();
            $this->fail('Duplicate company accepted');
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('Multiple active companies', $e->getMessage());
            $this->assertSame(2, Company::count());
        }
        $other->delete();
        $migration->up();
        $this->assertTrue($actor->fresh()->can('Update:CompanyView'));
    }

    public function test_statement_batch_is_atomic_and_forged_company_language_and_actor_are_rejected(): void
    {
        $actor = $this->actor();
        $company = $this->company($actor);
        try {
            app(CompanyActions::class)->createStatements($actor, $company->id, 'vision', [
                ['language_id' => Language::ID, 'content' => 'Valid', 'is_active' => true],
                ['language_id' => 999, 'content' => 'Invalid', 'is_active' => true],
            ]);
            $this->fail('Invalid language accepted');
        } catch (\Illuminate\Validation\ValidationException) {
            $this->assertSame(0, Vision::count());
        }
        app(CompanyActions::class)->update($actor, $company->id, ['name' => 'Safe', 'slug' => 'forged', 'created_by' => 999]);
        $this->assertSame($company->slug, $company->fresh()->slug);
        $this->assertSame($actor->id, $company->fresh()->created_by);
        $actor->forceFill(['email_verified_at' => null])->save();
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(CompanyActions::class)->update($actor, $company->id, ['name' => 'Unverified']);
    }

    public function test_contact_logo_and_name_remain_sibling_blocks_with_and_without_logo(): void
    {
        $actor = $this->actor();
        $company = $this->company($actor);
        Filament::setCurrentPanel(Filament::getPanel('persUser'));
        Filament::bootCurrentPanel();
        foreach (['company-logos/fixture.png', null] as $logo) {
            $company->update(['logo' => $logo]);
            $response = $this->get(ContactUs::getUrl())->assertOk();
            $dom = new \DOMDocument;
            $previous = libxml_use_internal_errors(true);
            try {
                $dom->loadHTML($response->getContent());
            } finally {
                libxml_clear_errors();
                libxml_use_internal_errors($previous);
            }
            $xpath = new \DOMXPath($dom);
            $this->assertSame(1, $xpath->query('//div[@class="company-header"]/div[@class="company-name-section"]')->length);
            if ($logo) {
                $response->assertSee(\App\Support\MediaStorage::url($logo));
            }
        }
    }
}

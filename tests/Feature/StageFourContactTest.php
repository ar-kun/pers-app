<?php

namespace Tests\Feature;

use App\Filament\Resources\ContactMessages\Pages\ManageContactMessages;
use App\Models\ContactMessage;
use App\Models\User;
use App\Support\ContactMessages;
use Database\Seeders\DatabaseSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class StageFourContactTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Filament::setCurrentPanel(Filament::getPanel('manage'));
        Filament::bootCurrentPanel();
    }

    private function payload(array $overrides = []): array
    {
        return [...['email' => 'reader@example.test', 'message' => 'Please follow up on this message.', 'source' => 'home', 'locale' => 'en', 'website' => '', 'submission_key' => (string) Str::uuid()], ...$overrides];
    }

    private function actor(string $role = 'admin'): User
    {
        $user = User::factory()->create();
        $user->assignRole($role);
        $this->actingAs($user);

        return $user;
    }

    public function test_public_message_is_persisted_only_with_allowlisted_fields(): void
    {
        $data = $this->payload(['email' => 'Reader@Example.test', 'status' => 'resolved', 'processed_by' => 999]);
        $response = $this->postJson(route('contact-messages.store'), $data)->assertCreated()->assertJsonPath('status', 'received')->assertJsonStructure(['next_submission_key']);
        $message = ContactMessage::firstOrFail();
        $this->assertSame('reader@example.test', $message->email);
        $this->assertSame('unread', $message->status);
        $this->assertNull($message->processed_by);
        $this->assertStringNotContainsString('reader@example.test', $response->getContent());
        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_duplicate_retry_is_idempotent_and_conflicting_payload_is_rejected(): void
    {
        $data = $this->payload();
        $this->postJson(route('contact-messages.store'), $data)->assertCreated();
        $this->postJson(route('contact-messages.store'), $data)->assertCreated();
        $this->assertDatabaseCount('contact_messages', 1);
        $this->postJson(route('contact-messages.store'), [...$data, 'submission_key' => strtoupper($data['submission_key'])])->assertCreated();
        $this->assertDatabaseCount('contact_messages', 1);
        $this->postJson(route('contact-messages.store'), [...$data, 'message' => 'Different message'])->assertConflict();
        $this->assertDatabaseCount('contact_messages', 1);
    }

    #[DataProvider('invalidInputs')]
    public function test_invalid_fields_cannot_create_a_message(string $field, mixed $value): void
    {
        $this->postJson(route('contact-messages.store'), $this->payload([$field => $value]))->assertUnprocessable()->assertJsonValidationErrors($field);
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public static function invalidInputs(): array
    {
        return [['email', 'invalid'], ['email', ['array']], ['message', '  '], ['message', str_repeat('x', 10001)], ['website', 'https://spam.test'], ['source', 'other'], ['locale', 'xx'], ['submission_key', 'not-uuid']];
    }

    public function test_contact_rate_limit_blocks_spam(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson(route('contact-messages.store'), $this->payload())->assertCreated();
        }
        $this->postJson(route('contact-messages.store'), $this->payload())->assertStatus(429)->assertHeader('Retry-After');
        $this->assertDatabaseCount('contact_messages', 5);
    }

    public function test_database_failure_is_not_reported_as_success_or_logged_with_message_text(): void
    {
        Log::spy();
        DB::statement('DROP TABLE contact_messages');
        $this->postJson(route('contact-messages.store'), $this->payload())->assertStatus(503)->assertJsonMissing(['status' => 'received']);
        Log::shouldHaveReceived('error')->once()->with('Contact inbox persistence failed', \Mockery::on(fn ($context) => array_keys($context) === ['exception_type']));
    }

    public function test_both_public_forms_use_same_endpoint_and_preserve_error_feedback_contract(): void
    {
        Filament::setCurrentPanel(Filament::getPanel('persUser'));
        Filament::bootCurrentPanel();
        foreach (['home', 'contact-us'] as $page) {
            $this->get(route('filament.persUser.pages.'.$page))->assertOk()->assertSee('action="'.route('contact-messages.store').'"', false)->assertSee('name="submission_key"', false)->assertDontSee('Simulasi pengiriman')->assertSee('response.ok', false);
        }
    }

    public function test_admin_can_read_and_resolve_plain_text_contact_message(): void
    {
        $this->actor();
        $message = app(ContactMessages::class)->receive($this->payload(['message' => '<script>alert(1)</script>Actual message']));
        Livewire::test(ManageContactMessages::class)->assertCanSeeTableRecords([$message])->callAction(\Filament\Actions\Testing\TestAction::make('view')->table($message))->assertSee('&lt;script&gt;', false)->assertDontSee('<script>alert(1)</script>', false);
        Livewire::test(ManageContactMessages::class)->callAction(\Filament\Actions\Testing\TestAction::make('mark_resolved')->table($message))->assertHasNoActionErrors();
        $this->assertSame('resolved', $message->fresh()->status);
        $this->assertSame(auth()->id(), $message->fresh()->processed_by);
    }

    public function test_contributor_is_denied_inbox_and_direct_status_mutation(): void
    {
        $actor = $this->actor('user');
        $message = app(ContactMessages::class)->receive($this->payload());
        $this->assertFalse(Gate::forUser($actor)->allows('viewAny', ContactMessage::class));
        $this->get(\App\Filament\Resources\ContactMessages\ContactMessageResource::getUrl())->assertForbidden();
        $this->expectException(\Illuminate\Auth\Access\AuthorizationException::class);
        app(ContactMessages::class)->setStatus($actor, $message, 'resolved');
    }

    public function test_revoked_permission_and_unverified_account_are_rechecked(): void
    {
        $actor = $this->actor('user');
        $actor->givePermissionTo(['ViewAny:ContactMessage', 'View:ContactMessage', 'Update:ContactMessage']);
        $message = app(ContactMessages::class)->receive($this->payload());
        $stale = $actor->fresh();
        $stale->getAllPermissions();
        $actor->revokePermissionTo('Update:ContactMessage');
        try {
            app(ContactMessages::class)->setStatus($stale, $message, 'read');
            $this->fail('Revoked permission accepted');
        } catch (\Illuminate\Auth\Access\AuthorizationException) {
            $this->assertSame('unread', $message->fresh()->status);
        }
        $actor->forceFill(['email_verified_at' => null])->save();
        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        app(ContactMessages::class)->setStatus($actor, $message, 'read');
    }

    public function test_retention_prunes_only_expired_messages(): void
    {
        config(['contact.retention_days' => 180]);
        $old = app(ContactMessages::class)->receive($this->payload());
        $new = app(ContactMessages::class)->receive($this->payload());
        DB::table('contact_messages')->where('id', $old->id)->update(['created_at' => now()->subDays(181)]);
        $this->artisan('contact:prune')->assertSuccessful();
        $this->assertNull($old->fresh());
        $this->assertNotNull($new->fresh());
    }

    public function test_html_submission_redirects_only_after_persistence(): void
    {
        $this->post(route('contact-messages.store'), $this->payload())->assertRedirect(route('filament.persUser.pages.contact-us'))->assertSessionHas('contact_received');
        $this->assertDatabaseCount('contact_messages', 1);
    }

    public function test_dedicated_read_only_inbox_operator_has_no_editorial_or_status_privileges(): void
    {
        $operator = User::factory()->create();
        $operator->givePermissionTo(['ViewAny:ContactMessage', 'View:ContactMessage']);
        $this->actingAs($operator);
        $this->assertTrue($operator->canAccessPanel(Filament::getPanel('manage')));
        $this->assertFalse(Gate::forUser($operator)->allows('viewAny', \App\Models\Written::class));
        $message = app(ContactMessages::class)->receive($this->payload());
        Livewire::test(ManageContactMessages::class)->assertCanSeeTableRecords([$message])
            ->assertActionHidden(\Filament\Actions\Testing\TestAction::make('mark_read')->table($message));
        $this->expectException(\Illuminate\Auth\Access\AuthorizationException::class);
        app(ContactMessages::class)->setStatus($operator, $message, 'read');
    }
}

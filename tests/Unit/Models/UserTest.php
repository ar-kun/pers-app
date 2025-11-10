<?php

namespace Tests\Unit\Models;

use App\Models\User;
use App\Models\Written;
use Filament\Panel;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class UserTest extends TestCase
{
    use AssertsRelationships;

    public function test_user_has_many_writtens(): void
    {
        $this->assertHasMany(new User, 'writtens', Written::class);
    }

    public function test_can_access_panel_returns_true(): void
    {
        $user = new User;
        $user->email_verified_at = now();
        $panel = $this->createMock(Panel::class);

        $this->assertTrue($user->canAccessPanel($panel));
    }

    public function test_can_access_panel_returns_false_when_unverified(): void
    {
        $user = new User;
        $panel = $this->createMock(Panel::class);

        $this->assertFalse($user->canAccessPanel($panel));
    }

    public function test_can_impersonate_true_when_has_required_role(): void
    {
        $user = $this->getMockBuilder(User::class)
            ->onlyMethods(['hasRole'])
            ->getMock();

        $user->method('hasRole')->with(['super_admin', 'admin'])->willReturn(true);

        $this->assertTrue($user->canImpersonate());
    }

    public function test_can_impersonate_false_without_required_role(): void
    {
        $user = $this->getMockBuilder(User::class)
            ->onlyMethods(['hasRole'])
            ->getMock();

        $user->method('hasRole')->with(['super_admin', 'admin'])->willReturn(false);

        $this->assertFalse($user->canImpersonate());
    }
}

<?php

namespace Tests\Unit\Models;

use App\Models\Department;
use App\Models\Member;
use App\Models\Position;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class MemberTest extends TestCase
{
    use AssertsRelationships;

    public function test_member_belongs_to_department(): void
    {
        $this->assertBelongsTo(new Member, 'department', Department::class);
    }

    public function test_member_belongs_to_position(): void
    {
        $this->assertBelongsTo(new Member, 'position', Position::class);
    }
}

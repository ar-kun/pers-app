<?php

namespace Tests\Unit\Models;

use App\Models\Member;
use App\Models\Position;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class PositionTest extends TestCase
{
    use AssertsRelationships;

    public function test_position_has_many_members(): void
    {
        $this->assertHasMany(new Position, 'members', Member::class);
    }
}

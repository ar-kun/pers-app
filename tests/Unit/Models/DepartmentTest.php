<?php

namespace Tests\Unit\Models;

use App\Models\Department;
use App\Models\Member;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class DepartmentTest extends TestCase
{
    use AssertsRelationships;

    public function test_department_has_many_members(): void
    {
        $this->assertHasMany(new Department, 'members', Member::class);
    }
}

<?php

namespace Tests\Unit\Models;

use App\Models\Company;
use App\Models\Mission;
use App\Models\Vision;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class CompanyTest extends TestCase
{
    use AssertsRelationships;

    public function test_company_has_many_missions(): void
    {
        $this->assertHasMany(new Company, 'missions', Mission::class);
    }

    public function test_company_has_many_visions(): void
    {
        $this->assertHasMany(new Company, 'visions', Vision::class);
    }
}

<?php

namespace Tests\Unit\Models;

use App\Models\Company;
use App\Models\Language;
use App\Models\Mission;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class MissionTest extends TestCase
{
    use AssertsRelationships;

    public function test_mission_belongs_to_company(): void
    {
        $this->assertBelongsTo(new Mission, 'company', Company::class);
    }

    public function test_mission_belongs_to_language(): void
    {
        $this->assertBelongsTo(new Mission, 'language', Language::class);
    }
}

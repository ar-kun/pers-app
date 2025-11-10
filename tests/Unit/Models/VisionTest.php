<?php

namespace Tests\Unit\Models;

use App\Models\Company;
use App\Models\Language;
use App\Models\Vision;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class VisionTest extends TestCase
{
    use AssertsRelationships;

    public function test_vision_belongs_to_company(): void
    {
        $this->assertBelongsTo(new Vision, 'company', Company::class);
    }

    public function test_vision_belongs_to_language(): void
    {
        $this->assertBelongsTo(new Vision, 'language', Language::class);
    }
}

<?php

namespace Tests\Unit\Models;

use App\Models\Language;
use App\Models\Mission;
use App\Models\PostTranslation;
use App\Models\Vision;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class LanguageTest extends TestCase
{
    use AssertsRelationships;

    public function test_language_has_many_missions(): void
    {
        $this->assertHasMany(new Language, 'missions', Mission::class);
    }

    public function test_language_has_many_post_translations(): void
    {
        $this->assertHasMany(new Language, 'postTranslations', PostTranslation::class);
    }

    public function test_language_has_many_visions(): void
    {
        $this->assertHasMany(new Language, 'visions', Vision::class);
    }
}

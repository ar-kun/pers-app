<?php

namespace Tests\Unit\Models;

use App\Models\Language;
use App\Models\Post;
use App\Models\PostTranslation;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class PostTranslationTest extends TestCase
{
    use AssertsRelationships;

    public function test_post_translation_belongs_to_language(): void
    {
        $this->assertBelongsTo(new PostTranslation, 'language', Language::class);
    }

    public function test_post_translation_belongs_to_post(): void
    {
        $this->assertBelongsTo(new PostTranslation, 'post', Post::class);
    }
}

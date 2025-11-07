<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\Status;
use App\Models\Type;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class PostTest extends TestCase
{
    use AssertsRelationships;

    public function test_post_belongs_to_category(): void
    {
        $this->assertBelongsTo(new Post, 'category', Category::class);
    }

    public function test_post_belongs_to_status(): void
    {
        $this->assertBelongsTo(new Post, 'status', Status::class);
    }

    public function test_post_belongs_to_type(): void
    {
        $this->assertBelongsTo(new Post, 'type', Type::class);
    }

    public function test_post_has_many_post_translations(): void
    {
        $this->assertHasMany(new Post, 'postTranslations', PostTranslation::class);
    }
}

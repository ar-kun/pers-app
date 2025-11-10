<?php

namespace Tests\Unit\Models;

use App\Models\Category;
use App\Models\Post;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class CategoryTest extends TestCase
{
    use AssertsRelationships;

    public function test_category_has_many_posts(): void
    {
        $this->assertHasMany(new Category, 'posts', Post::class);
    }
}

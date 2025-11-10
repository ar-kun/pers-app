<?php

namespace Tests\Unit\Models;

use App\Models\Post;
use App\Models\Type;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class TypeTest extends TestCase
{
    use AssertsRelationships;

    public function test_type_has_many_posts(): void
    {
        $this->assertHasMany(new Type, 'posts', Post::class);
    }
}

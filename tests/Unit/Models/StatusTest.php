<?php

namespace Tests\Unit\Models;

use App\Models\Post;
use App\Models\Status;
use App\Models\Written;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class StatusTest extends TestCase
{
    use AssertsRelationships;

    public function test_status_has_many_posts(): void
    {
        $this->assertHasMany(new Status, 'posts', Post::class);
    }

    public function test_status_has_many_writtens(): void
    {
        $this->assertHasMany(new Status, 'writtens', Written::class);
    }
}

<?php

namespace Tests\Unit\Models;

use App\Models\Status;
use App\Models\User;
use App\Models\Written;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class WrittenTest extends TestCase
{
    use AssertsRelationships;

    public function test_written_belongs_to_status(): void
    {
        $this->assertBelongsTo(new Written, 'status', Status::class);
    }

    public function test_written_belongs_to_user(): void
    {
        $this->assertBelongsTo(new Written, 'user', User::class);
    }
}

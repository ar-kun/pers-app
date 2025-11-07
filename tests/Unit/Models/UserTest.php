<?php

namespace Tests\Unit\Models;

use App\Models\User;
use App\Models\Written;
use Tests\TestCase;
use Tests\Traits\AssertsRelationships;

class UserTest extends TestCase
{
  use AssertsRelationships;

  public function test_user_has_many_writtens(): void
  {
    $this->assertHasMany(new User(), 'writtens', Written::class);
  }
}

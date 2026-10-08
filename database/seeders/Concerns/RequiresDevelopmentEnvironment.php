<?php

namespace Database\Seeders\Concerns;

use RuntimeException;

trait RequiresDevelopmentEnvironment
{
    protected function requireDevelopmentEnvironment(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new RuntimeException(static::class.' may only run in local/testing environments.');
        }
    }
}

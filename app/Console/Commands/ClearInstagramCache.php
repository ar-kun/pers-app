<?php

namespace App\Console\Commands;

use App\Services\InstagramService;
use Illuminate\Console\Command;

class ClearInstagramCache extends Command
{
    protected $signature = 'instagram:clear-cache';

    protected $description = 'Invalidate all cached Instagram feed limits for the configured account';

    public function handle(InstagramService $service): int
    {
        $service->clearCache();
        $this->info('Instagram feed cache invalidated.');

        return self::SUCCESS;
    }
}

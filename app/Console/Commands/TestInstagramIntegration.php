<?php

namespace App\Console\Commands;

use App\Services\InstagramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class TestInstagramIntegration extends Command
{
    protected $signature = 'instagram:test {limit=10 : Number of posts to inspect}';

    protected $description = 'Inspect Instagram feed status without printing secrets, captions or upstream error bodies';

    public function handle(InstagramService $service): int
    {
        $validator = Validator::make(['limit' => $this->argument('limit')], ['limit' => ['required', 'integer', 'min:1', 'max:50']]);
        if ($validator->fails()) {
            $this->error('Limit must be an integer from 1 to 50.');

            return self::FAILURE;
        }
        if (! $service->isConfigured()) {
            $this->warn('Check INSTAGRAM_AUTH_MODE, INSTAGRAM_API_VERSION, INSTAGRAM_USER_ID and INSTAGRAM_ACCESS_TOKEN configuration.');
        }
        $feed = $service->feed((int) $this->argument('limit'));
        $this->line('Status: '.$feed['status']);
        $this->line('Posts: '.$feed['count']);
        $this->line('Fetched at: '.($feed['fetched_at'] ?? 'unavailable'));

        return $feed['success'] ? self::SUCCESS : self::FAILURE;
    }
}

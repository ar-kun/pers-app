<?php

namespace App\Console\Commands;

use App\Services\InstagramService;
use Illuminate\Console\Command;

class TestInstagramIntegration extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'instagram:test {limit=10 : Number of posts to fetch}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test Instagram API integration';

    protected InstagramService $instagramService;

    /**
     * Create a new command instance.
     */
    public function __construct(InstagramService $instagramService)
    {
        parent::__construct();
        $this->instagramService = $instagramService;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $limit = (int) $this->argument('limit');

        $this->info('Testing Instagram integration...');
        $this->info("Fetching {$limit} posts from Instagram API");
        $this->newLine();

        $posts = $this->instagramService->getPosts($limit);
        $profileUrl = $this->instagramService->getProfileUrl();
        $username = $this->instagramService->getUsername();

        $this->info("Profile: @{$username}");
        $this->info("Profile URL: {$profileUrl}");
        $this->info('Posts fetched: '.count($posts));
        $this->newLine();

        if (empty($posts)) {
            $this->warn('No posts found. Check your Instagram API configuration.');

            return self::FAILURE;
        }

        // Display posts in a table
        $tableData = [];
        foreach ($posts as $index => $post) {
            $tableData[] = [
                $index + 1,
                $post['id'] ?? 'N/A',
                $post['media_type'] ?? 'N/A',
                substr($post['caption'] ?? 'No caption', 0, 50).'...',
                $post['timestamp'] ?? 'N/A',
            ];
        }

        $this->table(
            ['#', 'ID', 'Type', 'Caption', 'Date'],
            $tableData
        );

        $this->newLine();

        // Check if using mock data
        if (! empty($posts) && isset($posts[0]['id']) && str_starts_with($posts[0]['id'], 'mock_')) {
            $this->warn('⚠️  Using MOCK DATA (Instagram API not configured)');
            $this->info('To use real Instagram data:');
            $this->info('1. Set up Instagram Basic Display API');
            $this->info('2. Add credentials to .env file');
            $this->info('3. Run: php artisan config:clear');
            $this->newLine();
            $this->info('See INSTAGRAM_SETUP.md for detailed instructions.');
        } else {
            $this->info('✅ Successfully fetched real Instagram posts!');
        }

        return self::SUCCESS;
    }
}

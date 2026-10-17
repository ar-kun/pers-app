<?php

namespace App\Console\Commands;

use App\Models\ContactMessage;
use Illuminate\Console\Command;

class PruneContactMessages extends Command
{
    protected $signature = 'contact:prune';

    protected $description = 'Permanently remove messages older than the configured contact retention period';

    public function handle(): int
    {
        $days = (int) config('contact.retention_days', 180);
        if ($days < 1) {
            $this->error('CONTACT_RETENTION_DAYS must be positive.');

            return self::FAILURE;
        }
        $count = ContactMessage::where('created_at', '<', now()->subDays($days))->delete();
        $this->info("Pruned {$count} expired contact messages.");

        return self::SUCCESS;
    }
}

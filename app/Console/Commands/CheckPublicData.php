<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckPublicData extends Command
{
    protected $signature = 'public-data:check {--json}';

    protected $description = 'Read-only preflight for active translations and singleton company data';

    public function handle(): int
    {
        $report = [
            'duplicate_translations' => DB::table('post_translations')->whereNull('deleted_at')->select('post_id', 'language_id')
                ->groupBy('post_id', 'language_id')->havingRaw('COUNT(*) > 1')->get()->all(),
            'active_company_ids' => DB::table('companies')->whereNull('deleted_at')->orderBy('id')->pluck('id')->all(),
        ];
        $this->line(json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $report['duplicate_translations'] || count($report['active_company_ids']) > 1 ? self::FAILURE : self::SUCCESS;
    }
}

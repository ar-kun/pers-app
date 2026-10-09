<?php

namespace App\Console\Commands;

use App\Models\Status;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckEditorialIntegrity extends Command
{
    protected $signature = 'editorial:check {--json : Print record IDs and integrity findings as JSON}';

    protected $description = 'Read-only preflight for duplicate publications, missing publication dates and linked status/date mismatches';

    public function handle(): int
    {
        $findings = [
            'duplicate_written_publications' => DB::table('posts')->whereNotNull('written_id')
                ->select('written_id')->selectRaw('COUNT(*) AS publication_count')->groupBy('written_id')->havingRaw('COUNT(*) > 1')->get()->all(),
            'published_posts_without_date' => DB::table('posts')->whereNull('deleted_at')->where('status_id', Status::PUBLISHED)->whereNull('published_at')->pluck('id')->all(),
            'published_writtens_without_date' => DB::table('writtens')->whereNull('deleted_at')->where('status_id', Status::PUBLISHED)->whereNull('published_at')->pluck('id')->all(),
            'linked_mismatches' => DB::table('posts')->join('writtens', 'writtens.id', '=', 'posts.written_id')->whereNull('posts.deleted_at')
                ->where(function ($query): void {
                    $query->whereColumn('posts.status_id', '!=', 'writtens.status_id')->orWhereNotNull('writtens.deleted_at')
                        ->orWhere(function ($dates): void {
                            $dates->where('posts.status_id', Status::PUBLISHED)->where(function ($difference): void {
                                $difference->whereNull('posts.published_at')->orWhereNull('writtens.published_at')->orWhereColumn('posts.published_at', '!=', 'writtens.published_at');
                            });
                        });
                })->get(['posts.id as post_id', 'posts.written_id', 'posts.status_id as post_status', 'writtens.status_id as written_status'])->all(),
        ];
        if ($this->option('json')) {
            $this->line(json_encode($findings, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR));
        } else {
            foreach ($findings as $name => $rows) {
                $this->line($name.': '.count($rows));
            }
            $this->line('No records changed. Use --json for IDs; reconcile duplicates before migration.');
        }

        return collect($findings)->contains(fn (array $rows): bool => count($rows) > 0) ? self::FAILURE : self::SUCCESS;
    }
}

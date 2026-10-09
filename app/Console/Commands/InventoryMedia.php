<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Member;
use App\Models\Post;
use App\Models\Written;
use App\Support\MediaStorage;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/** Read-only inventory; never promotes a private draft or overwrites a file. */
class InventoryMedia extends Command
{
    protected $signature = 'media:inventory {--json}';

    protected $description = 'Inventory media references on local/public disks before an owner-managed migration';

    public function handle(): int
    {
        $rows = [];
        foreach ([Post::class => 'image', Written::class => 'featured_image', Member::class => 'photo', Company::class => 'logo'] as $model => $column) {
            $model::withTrashed()->whereNotNull($column)->orderBy('id')->chunkById(200, function ($records) use (&$rows, $model, $column): void {
                foreach ($records as $record) {
                    $path = $record->{$column};
                    $valid = MediaStorage::validPath($path);
                    $destination = $model === Written::class ? MediaStorage::WRITTEN_DISK : MediaStorage::PUBLIC_DISK;
                    $local = $valid && Storage::disk('local')->exists($path);
                    $public = $valid && Storage::disk('public')->exists($path);
                    $rows[] = ['table' => $record->getTable(), 'id' => $record->id, 'path' => $path,
                        'trashed' => $record->trashed(), 'destination' => $destination,
                        'local_exists' => $local, 'public_exists' => $public,
                        'state' => ! $valid ? 'invalid' : ($local && $public ? 'review_both' : (($destination === 'local' ? $local : $public) ? 'ready' : (($local || $public) ? 'copy_required' : 'missing')))];
                }
            });
        }
        $this->line(json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return collect($rows)->contains(fn ($row) => $row['state'] !== 'ready') ? self::FAILURE : self::SUCCESS;
    }
}

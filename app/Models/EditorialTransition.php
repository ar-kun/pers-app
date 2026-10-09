<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class EditorialTransition extends Model
{
    protected $fillable = ['actor_id', 'actor_name', 'written_id', 'post_id', 'action', 'from_status_id', 'written_from_status_id', 'publication_date', 'to_status_id', 'note'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Editorial history is append-only.'));
        static::deleting(fn () => throw new LogicException('Editorial history is append-only.'));
    }

    public function fromStatus(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'from_status_id')->withTrashed();
    }

    public function writtenFromStatus(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'written_from_status_id')->withTrashed();
    }

    public function toStatus(): BelongsTo
    {
        return $this->belongsTo(Status::class, 'to_status_id')->withTrashed();
    }
}

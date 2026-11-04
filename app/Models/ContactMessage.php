<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    public const STATUSES = ['unread', 'read', 'resolved'];

    protected $fillable = ['submission_key', 'submission_hash', 'email', 'message', 'source', 'locale', 'status', 'processed_by'];

    protected $hidden = ['submission_key', 'submission_hash'];

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by')->withTrashed();
    }
}

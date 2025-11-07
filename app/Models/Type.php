<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Type extends Model
{
    /** @use HasFactory<\Database\Factories\TypeFactory> */
    use HasFactory;

    public const NEWS = 1;

    public const ANNOUNCEMENT = 2;

    public const WRITTEN_WORK = 3;
}

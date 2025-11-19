<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mattiverse\Userstamps\Traits\Userstamps;

/**
 * Class Status
 *
 * @property int $id
 * @property string $name
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Collection|Post[] $posts
 * @property Collection|Written[] $writtens
 */
class Status extends Model
{
    use HasFactory, SoftDeletes, Userstamps;

    public const DRAFT = 1;

    public const PENDING = 2;

    public const REVISION_NEEDED = 3;

    public const APPROVED = 4;

    public const PUBLISHED = 5;

    public const REJECTED = 6;

    public const ARCHIVED = 7;

    protected $table = 'statuses';

    protected $casts = [
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
    ];

    protected $fillable = [
        'name',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function writtens()
    {
        return $this->hasMany(Written::class);
    }
}

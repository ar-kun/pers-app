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
 * Class Position
 *
 * @property int $id
 * @property string $name
 * @property string|null $name_en
 * @property int $level
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Collection|Member[] $members
 */
class Position extends Model
{
    use HasFactory, SoftDeletes, Userstamps;

    protected $table = 'positions';

    protected $casts = [
        'level' => 'int',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
    ];

    protected $fillable = [
        'name',
        'name_en',
        'level',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function members()
    {
        return $this->hasMany(Member::class);
    }
}

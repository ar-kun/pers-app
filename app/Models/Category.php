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
 * Class Category
 *
 * @property int $id
 * @property string $name
 * @property string|null $name_en
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Collection|Post[] $posts
 */
class Category extends Model
{
    use HasFactory, SoftDeletes, Userstamps;

    public const INTERNAL = 1;

    public const MITRA_MEDIA = 2;

    public const ORGANISASI = 3;

    public const UNIVERSITAS = 4;

    public const KARYA_TULIS = 5;

    protected $table = 'categories';

    protected $casts = [
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
    ];

    protected $fillable = [
        'name',
        'name_en',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}

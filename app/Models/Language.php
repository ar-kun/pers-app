<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mattiverse\Userstamps\Traits\Userstamps;

/**
 * Class Language
 *
 * @property int $id
 * @property string $name
 * @property string $code
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property Collection|Mission[] $missions
 * @property Collection|PostTranslation[] $post_translations
 * @property Collection|Vision[] $visions
 */
class Language extends Model
{
    use HasFactory, Userstamps;

    public const ENGLISH = 'en';

    public const INDONESIAN = 'id';

    public const EN = 1;

    public const ID = 2;

    protected $table = 'languages';

    protected $casts = [
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
    ];

    protected $fillable = [
        'name',
        'code',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function missions()
    {
        return $this->hasMany(Mission::class);
    }

    public function postTranslations()
    {
        return $this->hasMany(PostTranslation::class);
    }

    public function visions()
    {
        return $this->hasMany(Vision::class);
    }
}

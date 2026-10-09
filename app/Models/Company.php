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
 * Class Company
 *
 * @property int $id
 * @property string $name
 * @property string $slug
 * @property string|null $logo
 * @property string|null $email
 * @property string|null $phone
 * @property string|null $address
 * @property string|null $about
 * @property string|null $about_en
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Collection|Mission[] $missions
 * @property Collection|Vision[] $visions
 */
class Company extends Model
{
    use HasFactory, SoftDeletes, Userstamps;

    protected $table = 'companies';

    protected $casts = [
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
    ];

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'email',
        'phone',
        'address',
        'about',
        'about_en',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public static function current(): ?self
    {
        return self::query()->orderBy('id')->first();
    }

    public function missions()
    {
        return $this->hasMany(Mission::class);
    }

    public function visions()
    {
        return $this->hasMany(Vision::class);
    }
}

<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mattiverse\Userstamps\Traits\Userstamps;

/**
 * Class Mission
 *
 * @property int $id
 * @property int $company_id
 * @property string $content
 * @property int $language_id
 * @property bool $is_active
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Company $company
 * @property Language $language
 */
class Mission extends Model
{
    use HasFactory, SoftDeletes, Userstamps;

    protected $table = 'missions';

    protected $casts = [
        'company_id' => 'int',
        'language_id' => 'int',
        'is_active' => 'bool',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
    ];

    protected $fillable = [
        'company_id',
        'content',
        'language_id',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function company()
    {
        return $this->belongsTo(Company::class);
    }

    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}

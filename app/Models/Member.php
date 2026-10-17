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
 * Class Member
 *
 * @property int $id
 * @property string $name
 * @property string|null $photo
 * @property string|null $email
 * @property string|null $phone
 * @property Carbon|null $date_of_birth
 * @property string|null $bio
 * @property string|null $bio_en
 * @property string|null $social_instagram
 * @property string|null $social_twitter
 * @property string|null $social_linkedin
 * @property int $position_id
 * @property int $department_id
 * @property bool $is_active
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Department $department
 * @property Position $position
 */
class Member extends Model
{
    use HasFactory, SoftDeletes, Userstamps;

    protected $table = 'members';

    protected $casts = [
        'date_of_birth' => 'datetime',
        'position_id' => 'int',
        'department_id' => 'int',
        'is_active' => 'bool',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
    ];

    protected $fillable = [
        'name',
        'photo',
        'email',
        'phone',
        'date_of_birth',
        'bio',
        'bio_en',
        'social_instagram',
        'social_twitter',
        'social_linkedin',
        'position_id',
        'department_id',
        'is_active',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function scopePubliclyVisible(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        return $query->where('is_active', true)->whereHas('department')->whereHas('position');
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * Check if today is member's birthday
     */
    public function isBirthdayToday(): bool
    {
        if (! $this->date_of_birth) {
            return false;
        }

        $today = Carbon::now();
        $birthday = Carbon::parse($this->date_of_birth);

        return $today->month === $birthday->month && $today->day === $birthday->day;
    }

    /**
     * Get member's age
     */
    public function getAge(): ?int
    {
        if (! $this->date_of_birth) {
            return null;
        }

        return Carbon::parse($this->date_of_birth)->age;
    }
}

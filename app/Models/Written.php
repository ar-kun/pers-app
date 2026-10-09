<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Mattiverse\Userstamps\Traits\Userstamps;

/**
 * Class Written
 *
 * @property int $id
 * @property int $user_id
 * @property string $title
 * @property string $content
 * @property string|null $featured_image
 * @property Carbon|null $published_at
 * @property int $status_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Status $status
 * @property User $user
 */
class Written extends Model
{
    use HasFactory, SoftDeletes, Userstamps;

    protected $table = 'writtens';

    protected $casts = [
        'user_id' => 'int',
        'published_at' => 'datetime',
        'status_id' => 'int',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
    ];

    protected $fillable = [
        'user_id',
        'title',
        'content',
        'featured_image',
        'published_at',
        'status_id',
        'author_name',
        'pseudonym',
        'institution',
        'instagram_author',
        'twitter_author',
        'linkedin_author',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function setContentAttribute(?string $value): void
    {
        $this->attributes['content'] = app(\App\Support\ArticleHtml::class)->sanitize($value);
    }

    public function getSafeContentAttribute(): string
    {
        return app(\App\Support\ArticleHtml::class)->sanitize($this->content);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function scopeAccessibleTo(\Illuminate\Database\Eloquent\Builder $query, ?User $actor): \Illuminate\Database\Eloquent\Builder
    {
        if (! $actor || ! \Illuminate\Support\Facades\Gate::forUser($actor)->allows('viewAny', self::class)) {
            return $query->whereRaw('1 = 0');
        }

        if ($actor->hasRole('super_admin')) {
            return \Illuminate\Support\Facades\Gate::forUser($actor)->allows('restoreAny', self::class)
                ? $query->withoutGlobalScope(SoftDeletingScope::class)
                : $query->whereNull('writtens.deleted_at');
        }

        // A forged trashed filter cannot remove this explicit deletion constraint.
        return $query->whereNull('writtens.deleted_at')->where(function ($scope) use ($actor) {
            $scope->whereRaw('1 = 0');
            if ($actor->can('View:Written')) {
                $scope->orWhere('writtens.user_id', $actor->id);
            }
            if ($actor->can('review_writtens')) {
                $scope->orWhere('writtens.status_id', Status::PENDING);
            }
        });
    }

    public function transitions()
    {
        return $this->hasMany(EditorialTransition::class)->orderByDesc('id');
    }

    public function user()
    {
        return $this->belongsTo(User::class)->withTrashed();
    }

    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}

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
 * Class Post
 *
 * @property int $id
 * @property string $slug
 * @property Carbon|null $published_at
 * @property string|null $image
 * @property int $category_id
 * @property int $type_id
 * @property int $status_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Category $category
 * @property Status $status
 * @property Type $type
 * @property Collection|PostTranslation[] $post_translations
 */
class Post extends Model
{
    use HasFactory, SoftDeletes, Userstamps;

    protected $table = 'posts';

    protected static function boot()
    {
        parent::boot();

        static::saving(function (Post $post): void {
            if ($post->status_id === Status::PUBLISHED && ! $post->published_at) {
                throw \Illuminate\Validation\ValidationException::withMessages(['published_at' => __('editorial.date_required')]);
            }
        });

        static::updating(function (Post $post): void {
            if ($post->isDirty('slug')) {
                throw \Illuminate\Validation\ValidationException::withMessages(['slug' => __('public_data.slug_stable')]);
            }
        });

        // Ketika post di-delete (soft delete), delete juga semua translations
        static::deleting(function ($post) {
            if (! $post->isForceDeleting()) {
                $post->postTranslations()->update(['deleted_with_post' => true]);
                $post->postTranslations()->delete();
            }
        });

        // Ketika post di-force delete, force delete juga semua translations
        static::forceDeleting(function ($post) {
            $post->postTranslations()->forceDelete();
        });

        // Ketika post di-restore, restore juga semua translations yang terkait
        static::restoring(function ($post) {
            foreach ($post->postTranslations()->onlyTrashed()->where('deleted_with_post', true)->orderByDesc('id')->get() as $translation) {
                if (! $post->postTranslations()->where('language_id', $translation->language_id)->exists()) {
                    $translation->restore();
                }
            }
        });
    }

    protected $casts = [
        'published_at' => 'datetime',
        'category_id' => 'int',
        'type_id' => 'int',
        'status_id' => 'int',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
    ];

    protected $fillable = [
        'slug',
        'published_at',
        'image',
        'category_id',
        'type_id',
        'status_id',
        'written_id',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    public function scopePubliclyVisible(\Illuminate\Database\Eloquent\Builder $query): \Illuminate\Database\Eloquent\Builder
    {
        // published_at is a DATE column: compare in the application's current timezone.
        return $query->where('posts.status_id', Status::PUBLISHED)
            ->whereNotNull('posts.published_at')
            ->whereDate('posts.published_at', '<=', now(config('app.timezone'))->toDateString())
            ->whereHas('postTranslation');
    }

    public function transitions()
    {
        return $this->hasMany(EditorialTransition::class)->orderByDesc('id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function type()
    {
        return $this->belongsTo(Type::class);
    }

    public function postTranslation()
    {
        $relation = $this->hasOne(PostTranslation::class, 'post_id', 'id');
        \App\Support\PublicPosts::constrainTranslation($relation->getQuery());

        return $relation;
    }

    public function postTranslations()
    {
        return $this->hasMany(PostTranslation::class);
    }

    public function creator(): mixed
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function written()
    {
        return $this->belongsTo(Written::class);
    }
}

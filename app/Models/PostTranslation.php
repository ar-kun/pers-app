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
 * Class PostTranslation
 *
 * @property int $id
 * @property int $post_id
 * @property int $language_id
 * @property string $title
 * @property string $content
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $deleted_by
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 * @property string|null $deleted_at
 * @property Language $language
 * @property Post $post
 */
class PostTranslation extends Model
{
    use HasFactory, SoftDeletes, Userstamps;

    protected static function booted(): void
    {
        $guard = function (PostTranslation $translation): void {
            if ($translation->deleted_at) {
                return;
            }
            if (self::where('post_id', $translation->post_id)->where('language_id', $translation->language_id)
                ->when($translation->exists, fn ($query) => $query->whereKeyNot($translation->id))->exists()) {
                throw \Illuminate\Validation\ValidationException::withMessages(['language_id' => __('public_data.translation_duplicate')]);
            }
        };
        static::saving($guard);
        static::restoring(function (PostTranslation $translation) use ($guard): void {
            $translation->deleted_at = null;
            $translation->deleted_with_post = false;
            $guard($translation);
        });
    }

    protected $table = 'post_translations';

    protected $casts = [
        'post_id' => 'int',
        'deleted_with_post' => 'bool',
        'language_id' => 'int',
        'created_by' => 'int',
        'updated_by' => 'int',
        'deleted_by' => 'int',
    ];

    protected $fillable = [
        'post_id',
        'language_id',
        'title',
        'content',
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

    public function language()
    {
        return $this->belongsTo(Language::class);
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}

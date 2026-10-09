<?php

namespace App\Support;

use App\Models\Category;
use App\Models\Language;
use App\Models\Post;
use App\Models\PostTranslation;
use App\Models\Type;
use Illuminate\Database\Eloquent\Builder;

final class PublicPosts
{
    public const SORTS = ['latest', 'oldest', 'title', 'title_asc', 'title_desc'];

    public static function languageIds(): array
    {
        // A complete requested translation wins; otherwise Indonesian, then English.
        return array_values(array_unique([app()->getLocale() === 'en' ? Language::EN : Language::ID, Language::ID, Language::EN]));
    }

    public static function translationQuery(?string $column = null): Builder
    {
        $ids = self::languageIds();
        $query = self::constrainTranslation(PostTranslation::query());
        if ($column !== null) {
            $query->select($column)->whereColumn('post_id', 'posts.id')->limit(1);
        }

        return $query;
    }

    public static function constrainTranslation(Builder $query): Builder
    {
        $ids = self::languageIds();
        $query->whereIn('language_id', $ids)
            ->whereRaw("TRIM(title) <> ''")->whereRaw("TRIM(content) <> ''");
        foreach ($ids as $id) {
            $query->orderByRaw('CASE WHEN language_id = ? THEN 0 ELSE 1 END', [$id]);
        }
        $query->orderBy('id');

        return $query;
    }

    public static function query(): Builder
    {
        return Post::query()->with(['postTranslation', 'category', 'type'])->publiclyVisible();
    }

    public static function text(mixed $value): string
    {
        return is_string($value) ? mb_substr(trim($value), 0, 200) : '';
    }

    public static function id(mixed $value): ?int
    {
        return (is_int($value) || is_string($value)) && preg_match('/^[1-9][0-9]{0,8}$/', (string) $value) ? (int) $value : null;
    }

    public static function sort(mixed $value): string
    {
        return is_string($value) && in_array($value, self::SORTS, true) ? $value : 'latest';
    }

    public static function archive(bool $written, mixed $search, mixed $sort, mixed $category = null, mixed $type = null): Builder
    {
        $query = self::query()->where('posts.category_id', $written ? '=' : '!=', Category::KARYA_TULIS)
            ->where('posts.type_id', $written ? '=' : '!=', Type::WRITTEN_WORK);
        if ($search = self::text($search)) {
            $pattern = '%'.str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search).'%';
            $query->where(function (Builder $query) use ($pattern): void {
                foreach (['title', 'content'] as $column) {
                    $subquery = self::translationQuery($column);
                    $query->orWhereRaw('('.$subquery->toSql().") LIKE ? ESCAPE '!'", [...$subquery->getBindings(), $pattern]);
                }
            });
        }
        if (! $written && ($category = self::id($category))) {
            $query->where('posts.category_id', $category);
        }
        if (! $written && ($type = self::id($type))) {
            $query->where('posts.type_id', $type);
        }
        $sort = self::sort($sort);
        if (in_array($sort, ['title', 'title_asc', 'title_desc'], true)) {
            $query->orderBy(self::translationQuery('title'), $sort === 'title_desc' ? 'desc' : 'asc');
        } else {
            $query->orderBy('posts.published_at', $sort === 'oldest' ? 'asc' : 'desc');
        }

        return $query->orderBy('posts.id');
    }
}

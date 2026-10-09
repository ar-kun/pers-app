<?php

namespace App\Support;

use App\Models\Company;
use App\Models\Language;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

final class CompanyActions
{
    public function authorize(User $actor, string $permission): User
    {
        $actor = User::findOrFail($actor->id);
        abort_unless($actor->hasVerifiedEmail() && $actor->can('View:CompanyView') && $actor->can($permission), 403);

        return $actor;
    }

    public function current(?int $expectedId, bool $lock = false): Company
    {
        abort_unless($expectedId !== null, 404);
        $query = Company::query()->orderBy('id');
        $company = ($lock ? $query->lockForUpdate() : $query)->first();
        abort_unless($company && $company->id === $expectedId, 404);

        return $company;
    }

    public function create(User $actor, array $data): Company
    {
        try {
            return DB::transaction(function () use ($actor, $data): Company {
                $actor = $this->authorize($actor, 'Create:CompanyView');
                Gate::forUser($actor)->authorize('create', Company::class);
                if (Company::query()->lockForUpdate()->exists()) {
                    throw ValidationException::withMessages(['name' => __('public_data.company_exists')]);
                }
                $data = $this->profileData($data);
                $slug = Str::limit(Str::slug($data['name']) ?: 'company', 210, '');
                if (Company::withTrashed()->where('slug', $slug)->exists()) {
                    $slug .= '-'.Str::lower(Str::random(12));
                }

                return Company::create([...$data, 'slug' => $slug, 'created_by' => $actor->id, 'updated_by' => $actor->id]);
            }, 3);
        } catch (UniqueConstraintViolationException $exception) {
            throw ValidationException::withMessages(['name' => __('public_data.company_exists')]);
        }
    }

    public function update(User $actor, ?int $companyId, array $data): Company
    {
        return DB::transaction(function () use ($actor, $companyId, $data): Company {
            $actor = $this->authorize($actor, 'Update:CompanyView');
            $company = $this->current($companyId, true);
            Gate::forUser($actor)->authorize('update', $company);
            $company->update([...$this->profileData($data), 'updated_by' => $actor->id]);

            return $company->fresh(['visions.language', 'missions.language']);
        }, 3);
    }

    public function statement(User $actor, ?int $companyId, string $kind, mixed $id, string $operation, bool $lock = false): Model
    {
        abort_unless(in_array($kind, ['vision', 'mission'], true) && in_array($operation, ['update', 'delete'], true), 404);
        $this->authorize($actor, $operation.'_'.$kind);
        $company = $this->current($companyId, $lock);
        $id = PublicPosts::id($id);
        abort_unless($id, 404);
        $query = $company->{$kind.'s'}()->whereKey($id);

        $target = ($lock ? $query->lockForUpdate() : $query)->first();
        abort_unless($target, 404);

        return $target;
    }

    public function mutateStatement(User $actor, ?int $companyId, string $kind, mixed $id, string $operation, array $data = []): void
    {
        DB::transaction(function () use ($actor, $companyId, $kind, $id, $operation, $data): void {
            $target = $this->statement($actor, $companyId, $kind, $id, $operation, true);
            if ($operation === 'delete') {
                $target->delete();
            } else {
                $data = Validator::make($data, ['content' => ['required', 'string', 'max:20000'], 'is_active' => ['required', 'boolean']])->validate();
                $target->update(Arr::only($data, ['content', 'is_active']));
            }
        }, 3);
    }

    public function createStatements(User $actor, ?int $companyId, string $kind, array $items): void
    {
        abort_unless(in_array($kind, ['vision', 'mission'], true), 404);
        DB::transaction(function () use ($actor, $companyId, $kind, $items): void {
            $this->authorize($actor, 'create_'.$kind);
            $company = $this->current($companyId, true);
            $data = Validator::make(['items' => $items], [
                'items' => ['required', 'array', 'min:1', 'max:20'],
                'items.*.language_id' => ['required', Rule::in([Language::ID, Language::EN])],
                'items.*.content' => ['required', 'string', 'max:20000'],
                'items.*.is_active' => ['required', 'boolean'],
            ])->validate();
            foreach ($data['items'] as $item) {
                $company->{$kind.'s'}()->create(Arr::only($item, ['language_id', 'content', 'is_active']));
            }
        }, 3);
    }

    private function profileData(array $data): array
    {
        $data = Arr::only($data, ['name', 'email', 'phone', 'address', 'about', 'about_en', 'logo']);
        $data = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'], 'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:255'], 'address' => ['nullable', 'string', 'max:20000'],
            'about' => ['nullable', 'string', 'max:20000'], 'about_en' => ['nullable', 'string', 'max:20000'],
            'logo' => ['nullable', 'string', 'max:255'],
        ])->validate();
        if (! empty($data['logo']) && ! MediaStorage::validPath($data['logo'])) {
            throw ValidationException::withMessages(['logo' => __('validation.string', ['attribute' => 'logo'])]);
        }

        return $data;
    }
}

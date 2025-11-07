<?php

namespace Tests\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

trait AssertsRelationships
{
    protected function assertHasMany(Model $model, string $relation, string $relatedClass, ?string $foreignKey = null, ?string $localKey = null): void
    {
        $relationObj = $model->$relation();
        $this->assertInstanceOf(HasMany::class, $relationObj, "$relation() should return a HasMany relation");
        $this->assertSame($relatedClass, get_class($relationObj->getRelated()), "HasMany $relation should relate to $relatedClass");
        if ($foreignKey !== null) {
            $this->assertSame($foreignKey, $relationObj->getForeignKeyName(), 'Unexpected foreign key name');
        }
        if ($localKey !== null) {
            $this->assertSame($localKey, $relationObj->getLocalKeyName(), 'Unexpected local key name');
        }
    }

    protected function assertBelongsTo(Model $model, string $relation, string $relatedClass, ?string $foreignKey = null, ?string $ownerKey = null): void
    {
        $relationObj = $model->$relation();
        $this->assertInstanceOf(BelongsTo::class, $relationObj, "$relation() should return a BelongsTo relation");
        $this->assertSame($relatedClass, get_class($relationObj->getRelated()), "BelongsTo $relation should relate to $relatedClass");
        if ($foreignKey !== null) {
            $this->assertSame($foreignKey, $relationObj->getForeignKeyName(), 'Unexpected foreign key name');
        }
        if ($ownerKey !== null) {
            $this->assertSame($ownerKey, $relationObj->getOwnerKeyName(), 'Unexpected owner key name');
        }
    }
}

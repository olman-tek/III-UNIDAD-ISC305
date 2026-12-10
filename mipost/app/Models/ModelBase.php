<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

abstract class ModelBase extends Model
{
    use SoftDeletes;

    protected static function actorId(): int
    {
        $id = Auth::id();

        if ($id === null) {
            throw new \LogicException('Se requiere un actor autenticado para auditar.');
        }

        return (int) $id;
    }

    protected static function booted(): void
    {
        static::creating(function (Model $model): void {
            $model->created_by = static::actorId();
            $model->updated_by = null;
            $model->deleted_by = null;
            $model->deleted_at = null;
        });

        static::updating(function (Model $model): void {
            $model->updated_by = static::actorId();
        });

        static::deleting(function (Model $model): void {
            if ($model->isForceDeleting()) {
                throw new \LogicException('Solo se permite borrado suave.');
            }

            $model->deleted_by = static::actorId();
            $model->saveQuietly();
        });

        static::restoring(function (Model $model): void {
            static::actorId();
            $model->deleted_by = null;
        });
    }
}

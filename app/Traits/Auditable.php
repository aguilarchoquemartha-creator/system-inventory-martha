<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

trait Auditable
{
    protected static function bootAuditable()
    {
        // Al crear un registro
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->created_by = auth()->id();
            }
        });

        // Al actualizar un registro
        static::updating(function ($model) {
            if (auth()->check()) {
                // Solo asignar updated_by si la columna existe
                if (Schema::hasColumn($model->getTable(), 'updated_by')) {
                    $model->updated_by = auth()->id();
                }

                // Registrar auditoría si hay cambios significativos
                if ($model->isDirty() && $model->getKey()) {
                    $oldValues = [];
                    $newValues = [];

                    foreach ($model->getDirty() as $field => $value) {
                        if (!in_array($field, ['updated_at', 'updated_by'])) {
                            $oldValues[$field] = $model->getOriginal($field);
                            $newValues[$field] = $value;
                        }
                    }

                    if (!empty($oldValues)) {
                        \App\Models\Audit::create([
                            'user_id' => auth()->id(),
                            'action' => 'update',
                            'table_name' => $model->getTable(),
                            'record_id' => $model->getKey(),
                            'old_values' => $oldValues,
                            'new_values' => $newValues,
                            'ip_address' => request()->ip(),
                            'user_agent' => request()->userAgent(),
                            'url' => request()->fullUrl(),
                            'method' => request()->method(),
                        ]);
                    }
                }
            }
        });

        // Al eliminar un registro (soft delete)
        static::deleting(function ($model) {
            if (auth()->check() && in_array(SoftDeletes::class, class_uses($model))) {
                $model->deleted_by = auth()->id();
                $model->save();

                // Registrar auditoría de eliminación
                \App\Models\Audit::create([
                    'user_id' => auth()->id(),
                    'action' => 'delete',
                    'table_name' => $model->getTable(),
                    'record_id' => $model->getKey(),
                    'old_values' => $model->getAttributes(),
                    'new_values' => null,
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'url' => request()->fullUrl(),
                    'method' => request()->method(),
                ]);
            }
        });

        // Al crear un registro
        static::created(function ($model) {
            if (auth()->check()) {
                // Registrar auditoría de creación
                \App\Models\Audit::create([
                    'user_id' => auth()->id(),
                    'action' => 'create',
                    'table_name' => $model->getTable(),
                    'record_id' => $model->getKey(),
                    'old_values' => null,
                    'new_values' => $model->getAttributes(),
                    'ip_address' => request()->ip(),
                    'user_agent' => request()->userAgent(),
                    'url' => request()->fullUrl(),
                    'method' => request()->method(),
                ]);
            }
        });
    }

    // Relación con el usuario que creó
    public function creator()
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    // Relación con el usuario que actualizó
    public function updater()
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }

    // Relación con el usuario que eliminó
    public function deleter()
    {
        return $this->belongsTo(\App\Models\User::class, 'deleted_by');
    }

    /**
     * Get audit trail for this model
     */
    public function audits()
    {
        return \App\Models\Audit::where('table_name', $this->getTable())
                               ->where('record_id', $this->getKey())
                               ->orderBy('created_at', 'desc');
    }
}

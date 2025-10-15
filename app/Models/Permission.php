<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class Permission extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $fillable = [
        'name',
        'display_name',
        'module',
        'action',
        'description',
        'active',
    ];

    protected $casts = [
        'active' => 'boolean',
    ];

    public function roles()
    {
        return $this->belongsToMany(User::class, 'role_permissions', 'permission_id', 'role_id')
                    ->withPivot('allowed')
                    ->withTimestamps();
    }

    public function getFullNameAttribute()
    {
        return $this->module . '.' . $this->action;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Auditable;

class RolePermission extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $table = 'role_permissions';

    protected $fillable = [
        'role_id',
        'permission_id',
        'allowed',
    ];

    protected $casts = [
        'allowed' => 'boolean',
    ];

    public function role()
    {
        return $this->belongsTo(User::class, 'role_id');
    }

    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }
}

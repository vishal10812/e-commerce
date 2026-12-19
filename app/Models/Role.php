<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $table = 'roles';

    protected $fillable = [
        'name',
        'created_by',
        'updated_by',
    ];

    /**
     * One Role has Many Users
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'role_id');
    }
}

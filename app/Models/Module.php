<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Module extends Model
{
    protected $fillable = ['name', 'slug', 'route'];

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
}

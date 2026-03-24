<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'registration_number',
        'email',
        'phone_number',
        'address',
    ];

    public function staffs()
    {
        return $this->hasMany(Staff::class);
    }
}

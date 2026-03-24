<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'staff';
    protected $fillable = [
        'company_id',
        'staf_code',
        'first_name',
        'last_name',
        'email',
        'phone_number',
        'job_title',
        'hire_date',
        'contract_end',
        'status',
        'national_id',
        'tax_number',
        'bpjskes_number',
        'bpjstk_number'
    ];

    protected $casts = [
        'hire_date' => 'date',
    ];

    public function getFullNameAttribute(): string
    {
        return "{$this->first_name} {$this->last_name}";
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
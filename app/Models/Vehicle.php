<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'staff_id',
        'license_plate',
        'registered_owner',
        'brand',
        'model',
        'vehicle_type',
        'manufacture_year',
        'color',
        'vin',
        'engine_number',
        'tax_expiry_date',
        'insurance_name',
        'insurance_expiry_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'tax_expiry_date'      => 'date',
        'insurance_expiry_date'=> 'date',
    ];

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    // Checks if either document is expiring within 30 days
    public function isExpiringSoon(): bool
    {
        $soon = now()->addDays(30);
        return ($this->tax_expiry_date && $this->tax_expiry_date->lte($soon))
            || ($this->insurance_expiry_date && $this->insurance_expiry_date->lte($soon));
    }
}
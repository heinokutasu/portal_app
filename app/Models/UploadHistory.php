<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UploadHistory extends Model
{
    protected $fillable = [
        'original_filename',
        'period_start', 'period_end',
        'total_employees', 'total_present',
        'total_absent', 'total_partial',
    ];

    protected $casts = [
        'period_start' => 'date',
        'period_end'   => 'date',
    ];

    public function entries()
    {
        return $this->hasMany(AttendanceEntry::class);
    }
}

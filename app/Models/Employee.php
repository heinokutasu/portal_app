<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'employee_code', 'card_no', 'name', 'department'
    ];

    public function attendanceEntries()
    {
        return $this->hasMany(AttendanceEntry::class);
    }

    public function absentReasons()
    {
        return $this->hasMany(AbsentReason::class);
    }
}

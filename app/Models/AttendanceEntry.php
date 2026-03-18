<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttendanceEntry extends Model
{
    protected $fillable = [
        'upload_history_id', 'employee_id',
        'date', 'start_work', 'end_work', 'status',
    ];

    protected $casts = ['date' => 'date'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function absentReason()
    {
        return $this->hasOne(AbsentReason::class,
            'employee_id', 'employee_id')
        ->where('date', $this->date)
        ->where('upload_history_id', $this->upload_history_id);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AbsentReason extends Model
{
    protected $fillable = [
        'employee_id', 'upload_history_id', 'date', 'reason', 'reason_category'
    ];

    protected $casts = ['date' => 'date'];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }
}

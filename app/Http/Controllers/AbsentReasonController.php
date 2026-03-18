<?php

namespace App\Http\Controllers;

use App\Models\AbsentReason;
use Illuminate\Http\Request;

class AbsentReasonController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id'       => 'required|exists:employees,id',
            'date'              => 'required|date',
            'reason_category' => 'required|in:Sick Leave,Annual Leave,Permission,Other',
            'reason'          => 'nullable|string|max:500',
        ]);

        AbsentReason::updateOrCreate(
            [
                'employee_id' => $request->employee_id,
                'date'        => $request->date,
            ],
            [
                'reason_category' => $request->reason_category,
                'reason'          => $request->reason,
            ]
        );

        return back()->with('success', 'Reason saved.');
    }

    // AbsentReasonController.php
    public function update(Request $request, AbsentReason $absentReason)
    {
        $request->validate([
            'reason_category' => 'required|in:Sick Leave,Annual Leave,Permission,Other',
            'reason'          => 'nullable|string|max:500',
        ]);

        $absentReason->update([
            'reason_category' => $request->reason_category,
            'reason'          => $request->reason,
        ]);

        return back()->with('success', 'Reason updated.');
    }
}
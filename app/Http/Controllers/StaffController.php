<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use App\Models\Company;
use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function index(Request $request)
    {
        $staffs = Staff::with('company')
            ->when($request->search, fn($q) =>
                $q->where('first_name', 'like', "%{$request->search}%")
                  ->orWhere('last_name',  'like', "%{$request->search}%")
                  ->orWhere('email',      'like', "%{$request->search}%")
                  ->orWhere('staf_code',  'like', "%{$request->search}%")
            )
            ->when($request->status, fn($q) =>
                $q->where('status', $request->status)
            )
            ->when($request->company_id, fn($q) =>
                $q->where('company_id', $request->company_id)
            )
            ->orderBy('first_name')
            ->paginate(15)
            ->withQueryString();

        $companies = Company::orderBy('name')->get();

        return view('staff.index', compact('staffs', 'companies'));
    }

    public function create()
    {
        $companies = Company::orderBy('name')->get();

        return view('staff.create', compact('companies'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id'  => 'required|exists:companies,id',
            'staf_code'   => 'required|string|max:50|unique:staff,staf_code',
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'email'       => 'required|email|unique:staff,email',
            'phone_number'=> 'nullable|string|max:20',
            'job_title'   => 'nullable|string|max:100',
            'hire_date'   => 'nullable|date',
            'contract_end'   => 'nullable|date',
            'status'      => 'required|in:Active,Resigned,On Leave',
            'national_id' => 'nullable|string|max:50',
            'tax_number' => 'nullable|string|max:50',
            'bpjskes_number' => 'nullable|string|max:50',
            'bpjstk_number' => 'nullable|string|max:50',
        ]);

        Staff::create($validated);

        return redirect()->route('staff.index')
                         ->with('success', 'Staff member added successfully.');
    }

    public function show(Staff $staff)
    {
        $staff->load('company');

        return view('staff.show', compact('staff'));
    }

    public function edit(Staff $staff)
    {
        $companies = Company::orderBy('name')->get();

        return view('staff.edit', compact('staff', 'companies'));
    }

    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'company_id'  => 'required|exists:companies,id',
            'staf_code'   => "required|string|max:50|unique:staff,staf_code,{$staff->id}",
            'first_name'  => 'required|string|max:100',
            'last_name'   => 'required|string|max:100',
            'email'       => "required|email|unique:staff,email,{$staff->id}",
            'phone_number'=> 'nullable|string|max:20',
            'job_title'   => 'nullable|string|max:100',
            'hire_date'   => 'nullable|date',
            'contract_end'   => 'nullable|date',
            'status'      => 'required|in:Active,Resigned,On Leave',
            'national_id' => 'nullable|string|max:50',
            'tax_number' => 'nullable|string|max:50',
            'bpjskes_number' => 'nullable|string|max:50',
            'bpjstk_number' => 'nullable|string|max:50',
        ]);

        $staff->update($validated);

        return redirect()->route('staff.index')
                         ->with('success', 'Staff member updated successfully.');
    }

    public function destroy(Staff $staff)
    {
        $staff->delete(); // soft delete — sets deleted_at

        return redirect()->route('staff.index')
                         ->with('success', 'Staff member archived.');
    }

    // Restore soft-deleted staff
    public function restore(int $id)
    {
        $staff = Staff::withTrashed()->findOrFail($id);
        $staff->restore();

        return redirect()->route('staff.index')
                         ->with('success', 'Staff member restored.');
    }

    // Permanently delete
    public function forceDelete(int $id)
    {
        $staff = Staff::withTrashed()->findOrFail($id);
        $staff->forceDelete();

        return redirect()->route('staff.index')
                         ->with('success', 'Staff member permanently deleted.');
    }
}
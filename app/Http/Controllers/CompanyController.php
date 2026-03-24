<?php

namespace App\Http\Controllers;

use App\Models\Company;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        $companies = Company::withCount('staffs')
            ->when($request->search, fn($q) =>
                $q->where('name', 'like', "%{$request->search}%")
                  ->orWhere('email', 'like', "%{$request->search}%")
                  ->orWhere('registration_number', 'like', "%{$request->search}%")
            )
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('companies.index', compact('companies'));
    }

    public function create()
    {
        return view('companies.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'code'                => 'required|string|max:10',
            'registration_number' => 'string|max:100|unique:companies,registration_number',
            'email'               => 'email|unique:companies,email',
            'phone_number'        => 'nullable|string|max:20',
            'address'             => 'nullable|string',
        ]);

        Company::create($validated);

        return redirect()->route('companies.index')
                         ->with('success', 'Company created successfully.');
    }

    public function show(Company $company)
    {
        $company->load('staffs');

        // Staff breakdown by status
        $stats = [
            'total'    => $company->staffs->count(),
            'active'   => $company->staffs->where('status', 'Active')->count(),
            'resigned' => $company->staffs->where('status', 'Resigned')->count(),
            'on_leave' => $company->staffs->where('status', 'On Leave')->count(),
        ];

        return view('companies.show', compact('company', 'stats'));
    }

    public function edit(Company $company)
    {
        return view('companies.edit', compact('company'));
    }

    public function update(Request $request, Company $company)
    {
        $validated = $request->validate([
            'name'                => 'required|string|max:255',
            'code'                => 'required|string|max:10',
            'registration_number' => "required|string|max:100|unique:companies,registration_number,{$company->id}",
            'email'               => "required|email|unique:companies,email,{$company->id}",
            'phone_number'        => 'nullable|string|max:20',
            'address'             => 'nullable|string',
        ]);

        $company->update($validated);

        return redirect()->route('companies.index')
                         ->with('success', 'Company updated successfully.');
    }

    public function destroy(Company $company)
    {
        // Prevent deletion if company still has active staff
        if ($company->staffs()->exists()) {
            return redirect()->route('companies.index')
                             ->with('error', "Cannot delete — {$company->name} still has staff members assigned.");
        }

        $company->delete();

        return redirect()->route('companies.index')
                         ->with('success', 'Company deleted successfully.');
    }
}
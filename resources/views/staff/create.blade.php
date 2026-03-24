@extends('layouts.app')

@section('page-title', 'Add Staff')

@section('content')
<div class="px-6 sm:px-10 lg:px-14 pt-0 md:pt-10 pb-10">
    <div class="max-w-2xl mx-auto space-y-10">

        {{-- ── Page Header ── --}}
        <div class="page-header hidden md:block">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('staff.index') }}" class="section-label hover:text-black transition-colors">Staff</a>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="section-label text-gray-600">New Staff</span>
            </div>
            <h1 class="font-serif-header text-2xl md:text-3xl leading-tight">Add Staff</h1>
            <p class="text-sm text-gray-400 mt-3">Fill in the details to register a new staff member.</p>
        </div>

        {{-- ── Mobile header ── --}}
        <div class="flex items-center gap-2 md:hidden pt-2">
            <a href="{{ route('staff.index') }}" class="section-label hover:text-black transition-colors">Staff</a>
            <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="section-label text-gray-600">New</span>
        </div>

        {{-- ── Validation errors ── --}}
        @if ($errors->any())
        <div class="reveal reveal-1 flex items-start gap-3 border border-red-100 bg-red-50 text-red-600 text-sm px-4 py-3 rounded-2xl">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('staff.store') }}" method="POST">
            @csrf

            {{-- ── Basic Info ── --}}
            <div class="reveal reveal-1 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden mb-5">
                <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                    <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800">Personal Information</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Fields marked <span class="text-red-400">*</span> are required.</p>
                    </div>
                </div>

                <div class="px-6 py-6 space-y-5">

                    {{-- First + Last name --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                First Name <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="first_name" value="{{ old('first_name') }}" required
                                   placeholder="e.g. Budi"
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('first_name') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('first_name')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                Last Name <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="last_name" value="{{ old('last_name') }}" required
                                   placeholder="e.g. Santoso"
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('last_name') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('last_name')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    {{-- Email + Phone --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                Email <span class="text-red-400">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}" required
                                   placeholder="budi@company.com"
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('email') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('email')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Phone Number</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number') }}"
                                   placeholder="+62 812 3456 7890"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>

                    {{-- National ID --}}
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">National ID (KTP)</label>
                        <input type="text" name="national_id" value="{{ old('national_id') }}"
                               placeholder="16-digit KTP number"
                               class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                      focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                    </div>

                </div>
            </div>

            {{-- ── Employment Info ── --}}
            <div class="reveal reveal-2 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden mb-5">
                <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                    <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800">Employment Details</h2>
                        <p class="text-xs text-gray-400 mt-0.5">Position, company and contract information.</p>
                    </div>
                </div>

                <div class="px-6 py-6 space-y-5">

                    {{-- Company --}}
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                            Company <span class="text-red-400">*</span>
                        </label>
                        <select name="company_id" required
                                class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all
                                       focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                       {{ $errors->has('company_id') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            <option value="">Select a company…</option>
                            @foreach ($companies as $company)
                            <option value="{{ $company->id }}" {{ old('company_id', request('company_id')) == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('company_id')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>

                    {{-- Staff code + Job title --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                Staff Code <span class="text-red-400">*</span>
                            </label>
                            <input type="text" name="staf_code" value="{{ old('staf_code') }}" required
                                   placeholder="e.g. EMP-001"
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('staf_code') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('staf_code')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Job Title</label>
                            <input type="text" name="job_title" value="{{ old('job_title') }}"
                                   placeholder="e.g. Software Engineer"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>

                    {{-- Hire date + Contract end --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Hire Date</label>
                            <input type="date" name="hire_date" value="{{ old('hire_date') }}"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Contract End</label>
                            <input type="date" name="contract_end" value="{{ old('contract_end') }}"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                            Status <span class="text-red-400">*</span>
                        </label>
                        <select name="status" required
                                class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all
                                       focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                       {{ $errors->has('status') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            <option value="Active"   {{ old('status','Active') === 'Active'   ? 'selected' : '' }}>Active</option>
                            <option value="On Leave" {{ old('status') === 'On Leave' ? 'selected' : '' }}>On Leave</option>
                            <option value="Resigned" {{ old('status') === 'Resigned' ? 'selected' : '' }}>Resigned</option>
                        </select>
                        @error('status')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>

                </div>
            </div>

            {{-- ── Tax & BPJS ── --}}
            <div class="reveal reveal-3 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden mb-5">
                <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                    <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-sm font-semibold text-gray-800">Tax & BPJS Numbers</h2>
                        <p class="text-xs text-gray-400 mt-0.5">All fields in this section are optional.</p>
                    </div>
                </div>

                <div class="px-6 py-6 space-y-5">
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Tax Number (NPWP)</label>
                        <input type="text" name="tax_number" value="{{ old('tax_number') }}"
                               placeholder="e.g. 00.000.000.0-000.000"
                               class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                      focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">BPJS Kesehatan</label>
                            <input type="text" name="bpjskes_number" value="{{ old('bpjskes_number') }}"
                                   placeholder="BPJS Kes. number"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">BPJS Ketenagakerjaan</label>
                            <input type="text" name="bpjstk_number" value="{{ old('bpjstk_number') }}"
                                   placeholder="BPJS TK number"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Footer actions ── --}}
            <div class="reveal reveal-4 flex items-center justify-between gap-3 px-6 py-5
                        bg-white border border-[#EFEFEF] rounded-2xl shadow-sm">
                <a href="{{ route('staff.index') }}"
                   class="text-xs font-semibold text-gray-400 hover:text-gray-700 transition-colors uppercase tracking-widest">
                    Cancel
                </a>
                <button type="submit"
                        class="flex items-center gap-2 bg-gray-900 hover:bg-black text-white
                               text-xs font-semibold px-6 py-3 rounded-xl transition-colors active:scale-95 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save Staff
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('page-title', 'Edit Staff')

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
                <a href="{{ route('staff.show', $staff) }}" class="section-label hover:text-black transition-colors truncate max-w-[160px]">
                    {{ $staff->first_name }} {{ $staff->last_name }}
                </a>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="section-label text-gray-600">Edit</span>
            </div>
            <h1 class="font-serif-header text-2xl md:text-3xl leading-tight">Edit Staff</h1>
            <p class="text-sm text-gray-400 mt-3">
                Updating <span class="font-medium text-gray-600">{{ $staff->first_name }} {{ $staff->last_name }}</span>.
            </p>
        </div>

        {{-- ── Mobile header ── --}}
        <div class="flex items-center gap-2 md:hidden pt-2">
            <a href="{{ route('staff.index') }}" class="section-label hover:text-black transition-colors">Staff</a>
            <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="section-label text-gray-600 truncate max-w-[140px]">{{ $staff->first_name }}</span>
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

        <form action="{{ route('staff.update', $staff) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- ── Personal Info ── --}}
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
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">First Name <span class="text-red-400">*</span></label>
                            <input type="text" name="first_name" value="{{ old('first_name', $staff->first_name) }}" required
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('first_name') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('first_name')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Last Name <span class="text-red-400">*</span></label>
                            <input type="text" name="last_name" value="{{ old('last_name', $staff->last_name) }}" required
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('last_name') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('last_name')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Email <span class="text-red-400">*</span></label>
                            <input type="email" name="email" value="{{ old('email', $staff->email) }}" required
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('email') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('email')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Phone Number</label>
                            <input type="text" name="phone_number" value="{{ old('phone_number', $staff->phone_number) }}"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">National ID (KTP)</label>
                        <input type="text" name="national_id" value="{{ old('national_id', $staff->national_id) }}"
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
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Company <span class="text-red-400">*</span></label>
                        <select name="company_id" required
                                class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all
                                       focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                       {{ $errors->has('company_id') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            <option value="">Select a company…</option>
                            @foreach ($companies as $company)
                            <option value="{{ $company->id }}" {{ old('company_id', $staff->company_id) == $company->id ? 'selected' : '' }}>
                                {{ $company->name }}
                            </option>
                            @endforeach
                        </select>
                        @error('company_id')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Staff Code <span class="text-red-400">*</span></label>
                            <input type="text" name="staf_code" value="{{ old('staf_code', $staff->staf_code) }}" required
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('staf_code') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('staf_code')<p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Job Title</label>
                            <input type="text" name="job_title" value="{{ old('job_title', $staff->job_title) }}"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Hire Date</label>
                            <input type="date" name="hire_date" value="{{ old('hire_date', $staff->hire_date?->format('Y-m-d')) }}"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Contract End</label>
                            <input type="date" name="contract_end" value="{{ old('contract_end', $staff->contract_end?->format('Y-m-d')) }}"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>

                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">Status <span class="text-red-400">*</span></label>
                        <select name="status" required
                                class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white transition-all
                                       focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                       {{ $errors->has('status') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            <option value="Active"   {{ old('status', $staff->status) === 'Active'   ? 'selected' : '' }}>Active</option>
                            <option value="On Leave" {{ old('status', $staff->status) === 'On Leave' ? 'selected' : '' }}>On Leave</option>
                            <option value="Resigned" {{ old('status', $staff->status) === 'Resigned' ? 'selected' : '' }}>Resigned</option>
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
                        <input type="text" name="tax_number" value="{{ old('tax_number', $staff->tax_number) }}"
                               placeholder="e.g. 00.000.000.0-000.000"
                               class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                      focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">BPJS Kesehatan</label>
                            <input type="text" name="bpjskes_number" value="{{ old('bpjskes_number', $staff->bpjskes_number) }}"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">BPJS Ketenagakerjaan</label>
                            <input type="text" name="bpjstk_number" value="{{ old('bpjstk_number', $staff->bpjstk_number) }}"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>
                </div>
            </div>

            {{-- ── Footer actions ── --}}
            <div class="reveal reveal-4 flex items-center justify-between gap-3 px-6 py-5
                        bg-white border border-[#EFEFEF] rounded-2xl shadow-sm">
                <a href="{{ route('staff.show', $staff) }}"
                   class="text-xs font-semibold text-gray-400 hover:text-gray-700 transition-colors uppercase tracking-widest">
                    Cancel
                </a>
                <button type="submit"
                        class="flex items-center gap-2 bg-gray-900 hover:bg-black text-white
                               text-xs font-semibold px-6 py-3 rounded-xl transition-colors active:scale-95 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Update Staff
                </button>
            </div>

        </form>

        {{-- ── Danger zone ── --}}
        <div class="reveal reveal-5 bg-white border border-red-100 rounded-2xl overflow-hidden">
            <div class="px-6 py-5 border-b border-red-100 flex items-center gap-3">
                <svg class="w-4 h-4 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <p class="text-sm font-semibold text-red-500">Danger Zone</p>
            </div>
            <div class="px-6 py-5 flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <p class="text-sm font-medium text-gray-700">Archive this staff member</p>
                    <p class="text-xs text-gray-400 mt-0.5">The record will be soft-deleted and can be restored later.</p>
                </div>
                <form method="POST" action="{{ route('staff.destroy', $staff) }}"
                      onsubmit="return confirm('Archive {{ addslashes($staff->first_name) }} {{ addslashes($staff->last_name) }}?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="flex items-center gap-2 border border-red-200 text-red-500 hover:bg-red-50
                                   text-xs font-semibold px-5 py-2.5 rounded-xl transition-colors active:scale-95">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Archive Staff
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
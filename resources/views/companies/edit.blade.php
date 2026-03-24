@extends('layouts.app')

@section('page-title', 'Edit Company')

@section('content')
<div class="px-6 sm:px-10 lg:px-14 pt-0 md:pt-10 pb-10">
    <div class="max-w-4xl mx-auto space-y-10">

        {{-- ── Page Header ── --}}
        <div class="page-header hidden md:block">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('companies.index') }}" class="section-label hover:text-black transition-colors">Companies</a>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <a href="{{ route('companies.show', $company) }}" class="section-label hover:text-black transition-colors truncate max-w-[160px]">
                    {{ $company->name }}
                </a>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="section-label text-gray-600">Edit</span>
            </div>
            <h1 class="font-serif-header text-2xl md:text-3xl leading-tight">Edit Company</h1>
            <p class="text-sm text-gray-400 mt-3">Update the details for <span class="font-medium text-gray-600">{{ $company->name }}</span>.</p>
        </div>

        {{-- ── Mobile header ── --}}
        <div class="flex items-center gap-2 md:hidden pt-2">
            <a href="{{ route('companies.index') }}" class="section-label hover:text-black transition-colors">Companies</a>
            <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="section-label text-gray-600 truncate max-w-[140px]">{{ $company->name }}</span>
        </div>

        {{-- ── Validation errors ── --}}
        @if ($errors->any())
        <div class="reveal reveal-1 flex items-start gap-3 border border-red-100 bg-red-50
                    text-red-600 text-sm px-4 py-3 rounded-2xl">
            <svg class="w-4 h-4 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        {{-- ── Form card ── --}}
        <div class="reveal reveal-1 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden">

            {{-- Card header --}}
            <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-sm font-semibold text-gray-800">Company Information</h2>
                    <p class="text-xs text-gray-400 mt-0.5">All fields marked <span class="text-red-400">*</span> are required.</p>
                </div>
            </div>

            <form action="{{ route('companies.update', $company) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="px-6 py-6 space-y-5">

                    {{-- Company name --}}
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                            Company Name <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="name" value="{{ old('name', $company->name) }}" required
                               placeholder="e.g. PT Maju Bersama"
                               class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white
                                      transition-all placeholder:text-gray-300
                                      focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                      {{ $errors->has('name') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                        @error('name')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Company code --}}
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                            Company Code <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="code" value="{{ old('code', $company->code) }}" required
                               placeholder="e.g. BIG"
                               class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white
                                      transition-all placeholder:text-gray-300
                                      focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                      {{ $errors->has('name') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                        @error('code')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Registration number --}}
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                            Registration Number <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="registration_number" value="{{ old('registration_number', $company->registration_number) }}" required
                               placeholder="e.g. NIB / NPWP"
                               class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white
                                      transition-all placeholder:text-gray-300
                                      focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                      {{ $errors->has('registration_number') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                        @error('registration_number')
                        <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Email + Phone (2 col) --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                Email <span class="text-red-400">*</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email', $company->email) }}" required
                                   placeholder="contact@company.com"
                                   class="w-full px-4 py-2.5 text-sm border rounded-xl bg-white
                                          transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                          {{ $errors->has('email') ? 'border-red-200 bg-red-50' : 'border-[#EFEFEF]' }}">
                            @error('email')
                            <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                                Phone Number
                            </label>
                            <input type="text" name="phone_number" value="{{ old('phone_number', $company->phone_number) }}"
                                   placeholder="e.g. +62 21 1234 5678"
                                   class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white
                                          transition-all placeholder:text-gray-300
                                          focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">
                        </div>
                    </div>

                    {{-- Address --}}
                    <div>
                        <label class="block text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-2">
                            Address
                        </label>
                        <textarea name="address" rows="3"
                                  placeholder="Full head office address…"
                                  class="w-full px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white
                                         transition-all placeholder:text-gray-300 resize-none
                                         focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300">{{ old('address', $company->address) }}</textarea>
                    </div>

                </div>

                {{-- Footer --}}
                <div class="flex items-center justify-between gap-3 px-6 py-5 border-t border-[#EFEFEF] bg-[#FAFAFA]">
                    <a href="{{ route('companies.show', $company) }}"
                       class="text-xs font-semibold text-gray-400 hover:text-gray-700 transition-colors uppercase tracking-widest">
                        Cancel
                    </a>
                    <button type="submit"
                            class="flex items-center gap-2 bg-gray-900 hover:bg-black text-white
                                   text-xs font-semibold px-6 py-3 rounded-xl transition-colors
                                   active:scale-95 shadow-sm whitespace-nowrap">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                                d="M5 13l4 4L19 7"/>
                        </svg>
                        Update Company
                    </button>
                </div>
            </form>
        </div>

        {{-- ── Danger zone ── --}}
        <div class="reveal reveal-2 bg-white border border-red-100 rounded-2xl overflow-hidden">
            <div class="px-6 py-5 border-b border-red-100 flex items-center gap-3">
                <svg class="w-4 h-4 text-red-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                <p class="text-sm font-semibold text-red-500">Danger Zone</p>
            </div>
            <div class="px-6 py-5 flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <p class="text-sm font-medium text-gray-700">Delete this company</p>
                    <p class="text-xs text-gray-400 mt-0.5">
                        This is permanent and cannot be undone.
                        @if ($company->staffs_count > 0)
                            <span class="text-red-400 font-medium">
                                Reassign or remove {{ $company->staffs_count }} {{ Str::plural('staff member', $company->staffs_count) }} first.
                            </span>
                        @endif
                    </p>
                </div>
                <form method="POST" action="{{ route('companies.destroy', $company) }}"
                      onsubmit="return confirm('Permanently delete {{ addslashes($company->name) }}? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            {{ $company->staffs_count > 0 ? 'disabled' : '' }}
                            class="flex items-center gap-2 border border-red-200 text-red-500
                                   hover:bg-red-50 text-xs font-semibold px-5 py-2.5 rounded-xl
                                   transition-colors active:scale-95 disabled:opacity-40 disabled:cursor-not-allowed">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete Company
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
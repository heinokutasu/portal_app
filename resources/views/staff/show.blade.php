@extends('layouts.app')

@section('page-title', $staff->first_name . ' ' . $staff->last_name)

@section('content')
<div class="px-6 sm:px-10 lg:px-14 pt-0 md:pt-10 pb-10">
    <div class="max-w-3xl mx-auto space-y-10">

        {{-- ── Page Header ── --}}
        <div class="page-header hidden md:block">
            <div class="flex items-center gap-2 mb-2">
                <a href="{{ route('staff.index') }}" class="section-label hover:text-black transition-colors">Staff</a>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="section-label text-gray-600">{{ $staff->first_name }} {{ $staff->last_name }}</span>
            </div>
            <div class="flex items-end justify-between gap-4 flex-wrap">
                <div class="flex items-center gap-4">
                    {{-- Avatar --}}
                    <div class="w-14 h-14 rounded-full bg-[#F4F4F4] flex items-center justify-center
                                text-xl font-semibold text-gray-500 flex-shrink-0">
                        {{ strtoupper(substr($staff->first_name,0,1).substr($staff->last_name,0,1)) }}
                    </div>
                    <div>
                        <h1 class="font-serif-header text-2xl md:text-3xl leading-tight">
                            {{ $staff->first_name }} {{ $staff->last_name }}
                        </h1>
                        <p class="text-sm text-gray-400 mt-1">{{ $staff->job_title ?? 'Staff Member' }} — {{ $staff->company->name ?? '—' }}</p>
                    </div>
                </div>
                <a href="{{ route('staff.edit', $staff) }}"
                   class="reveal reveal-1 flex items-center gap-2 bg-gray-900 hover:bg-black text-white
                          text-xs font-semibold px-5 py-3 rounded-xl transition-colors whitespace-nowrap
                          active:scale-95 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Edit Staff
                </a>
            </div>
        </div>

        {{-- ── Mobile header ── --}}
        <div class="flex items-center justify-between md:hidden pt-2">
            <div class="flex items-center gap-2 min-w-0">
                <a href="{{ route('staff.index') }}" class="section-label hover:text-black transition-colors shrink-0">Staff</a>
                <svg class="w-3 h-3 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="section-label text-gray-600 truncate">{{ $staff->first_name }}</span>
            </div>
            <a href="{{ route('staff.edit', $staff) }}"
               class="shrink-0 flex items-center gap-1.5 bg-gray-900 text-white text-xs font-semibold
                      px-4 py-2.5 rounded-xl transition-colors active:scale-95 ml-3">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                Edit
            </a>
        </div>

        {{-- ── Flash ── --}}
        @if (session('success'))
        <div class="reveal reveal-1 flex items-center gap-3 border border-green-100 bg-green-50 text-green-700 text-sm px-4 py-3 rounded-2xl">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        {{-- ── Status badge + quick info ── --}}
        <div class="reveal reveal-1 flex flex-wrap items-center gap-3">
            @php $chipClass = match($staff->status) { 'Active' => 'bg-green-50 text-green-700 border-green-100', 'Resigned' => 'bg-red-50 text-red-500 border-red-100', default => 'bg-orange-50 text-orange-600 border-orange-100' }; @endphp
            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-semibold uppercase tracking-wide border {{ $chipClass }}">
                <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                {{ $staff->status }}
            </span>
            <span class="text-xs text-gray-400">
                <span class="font-mono bg-[#F4F4F4] px-2 py-0.5 rounded-md text-gray-500">{{ $staff->staf_code }}</span>
            </span>
            @if ($staff->hire_date)
            <span class="text-xs text-gray-400">Hired {{ $staff->hire_date->format('d M Y') }}</span>
            @endif
        </div>

        {{-- ── Personal info card ── --}}
        <div class="reveal reveal-2 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-800">Personal Information</p>
            </div>
            <div class="divide-y divide-[#EFEFEF]">
                @foreach ([
                    ['label' => 'Full Name',    'value' => $staff->first_name . ' ' . $staff->last_name],
                    ['label' => 'Email',        'value' => $staff->email,         'mailto' => true],
                    ['label' => 'Phone',        'value' => $staff->phone_number   ?? '—'],
                    ['label' => 'National ID',  'value' => $staff->national_id    ?? '—', 'mono' => true],
                ] as $row)
                <div class="flex items-start gap-6 px-6 py-4">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 w-32 shrink-0 pt-0.5">{{ $row['label'] }}</p>
                    @if (!empty($row['mailto']))
                        <a href="mailto:{{ $row['value'] }}" class="text-sm text-gray-700 hover:text-black transition-colors underline underline-offset-2">{{ $row['value'] }}</a>
                    @elseif (!empty($row['mono']))
                        <span class="font-mono text-sm text-gray-700 bg-[#F4F4F4] px-2.5 py-0.5 rounded-lg">{{ $row['value'] }}</span>
                    @else
                        <p class="text-sm text-gray-700">{{ $row['value'] }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- ── Employment card ── --}}
        <div class="reveal reveal-3 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-800">Employment Details</p>
            </div>
            <div class="divide-y divide-[#EFEFEF]">
                @foreach ([
                    ['label' => 'Company',       'value' => $staff->company->name ?? '—', 'company' => true],
                    ['label' => 'Staff Code',    'value' => $staff->staf_code,             'mono' => true],
                    ['label' => 'Job Title',     'value' => $staff->job_title              ?? '—'],
                    ['label' => 'Status',        'value' => $staff->status,                'status' => true],
                    ['label' => 'Hire Date',     'value' => $staff->hire_date?->format('d M Y') ?? '—'],
                    ['label' => 'Contract End',  'value' => $staff->contract_end?->format('d M Y') ?? '—'],
                ] as $row)
                <div class="flex items-start gap-6 px-6 py-4">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 w-32 shrink-0 pt-0.5">{{ $row['label'] }}</p>
                    @if (!empty($row['company']))
                        <a href="{{ route('companies.show', $staff->company) }}" class="text-sm text-gray-700 hover:text-black transition-colors underline underline-offset-2">{{ $row['value'] }}</a>
                    @elseif (!empty($row['mono']))
                        <span class="font-mono text-sm text-gray-700 bg-[#F4F4F4] px-2.5 py-0.5 rounded-lg">{{ $row['value'] }}</span>
                    @elseif (!empty($row['status']))
                        @php $sc = match($staff->status) { 'Active' => 'bg-green-50 text-green-700', 'Resigned' => 'bg-red-50 text-red-500', default => 'bg-orange-50 text-orange-600' }; @endphp
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wide {{ $sc }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>{{ $row['value'] }}
                        </span>
                    @else
                        <p class="text-sm text-gray-700">{{ $row['value'] }}</p>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- ── Tax & BPJS card ── --}}
        @if ($staff->tax_number || $staff->bpjskes_number || $staff->bpjstk_number || $staff->national_id)
        <div class="reveal reveal-4 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden">
            <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-800">Tax & BPJS Numbers</p>
            </div>
            <div class="divide-y divide-[#EFEFEF]">
                @foreach ([
                    ['label' => 'NPWP',              'value' => $staff->tax_number      ?? '—'],
                    ['label' => 'BPJS Kesehatan',    'value' => $staff->bpjskes_number  ?? '—'],
                    ['label' => 'BPJS TK',           'value' => $staff->bpjstk_number   ?? '—'],
                ] as $row)
                <div class="flex items-start gap-6 px-6 py-4">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 w-32 shrink-0 pt-0.5">{{ $row['label'] }}</p>
                    <span class="font-mono text-sm {{ $row['value'] === '—' ? 'text-gray-400' : 'text-gray-700 bg-[#F4F4F4] px-2.5 py-0.5 rounded-lg' }}">
                        {{ $row['value'] }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
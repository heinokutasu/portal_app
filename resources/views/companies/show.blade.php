@extends('layouts.app')

@section('page-title', $company->name)
<style>
    /* Action buttons */
    .btn-view {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 500;
    color: #555; background: #F4F4F4;
    border: 1px solid #EFEFEF;
    padding: 5px 10px; border-radius: 8px;
    text-decoration: none;
    transition: background .15s ease, color .15s ease, transform .15s cubic-bezier(.34,1.56,.64,1);
    }
    .btn-view:hover { background: #EBEBEB; color: #111; transform: translateY(-1px); }
    .btn-delete {
    display: inline-flex; align-items: center; gap: 5px;
    font-size: 11px; font-weight: 500;
    color: #EF4444; background: #FEF2F2;
    border: 1px solid #FECACA;
    padding: 5px 10px; border-radius: 8px;
    cursor: pointer;
    transition: background .15s ease, transform .15s cubic-bezier(.34,1.56,.64,1);
    }
    .btn-delete:hover { background: #FEE2E2; transform: translateY(-1px); }
    /* Scrollbar */
    ::-webkit-scrollbar { width: 5px; }
    ::-webkit-scrollbar-track { background: transparent; }
    ::-webkit-scrollbar-thumb { background: #ddd; border-radius: 10px; }
</style>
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
                <span class="section-label text-gray-600 truncate max-w-[200px]">{{ $company->name }}</span>
            </div>
            <div class="flex items-end justify-between gap-4 flex-wrap">
                <div>
                    <h1 class="font-serif-header text-2xl md:text-3xl leading-tight">{{ $company->name }}</h1>
                    <p class="text-sm text-gray-400 mt-3">{{ $company->email }}</p>
                </div>
                <a href="{{ route('companies.edit', $company) }}"
                   class="reveal reveal-1 flex items-center gap-2 bg-gray-900 hover:bg-black text-white
                          text-xs font-semibold px-5 py-3 rounded-xl transition-colors whitespace-nowrap
                          active:scale-95 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                    </svg>
                    Edit Company
                </a>
            </div>
        </div>

        {{-- ── Mobile header ── --}}
        <div class="flex items-center justify-between md:hidden pt-2">
            <div class="flex items-center gap-2 min-w-0">
                <a href="{{ route('companies.index') }}" class="section-label hover:text-black transition-colors shrink-0">Companies</a>
                <svg class="w-3 h-3 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="section-label text-gray-600 truncate">{{ $company->name }}</span>
            </div>
            <a href="{{ route('companies.edit', $company) }}"
               class="shrink-0 flex items-center gap-1.5 bg-gray-900 text-white text-xs font-semibold
                      px-4 py-2.5 rounded-xl transition-colors active:scale-95 ml-3">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                Edit
            </a>
        </div>

        {{-- ── Flash messages ── --}}
        @if (session('success'))
        <div class="reveal reveal-1 flex items-center gap-3 border border-green-100 bg-green-50
                    text-green-700 text-sm px-4 py-3 rounded-2xl">
            <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        {{-- ── Stats row ── --}}
        <div class="reveal reveal-1 grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach ([
                ['label' => 'Total Staff',  'value' => $stats['total']],
                ['label' => 'Active',        'value' => $stats['active']],
                ['label' => 'On Leave',      'value' => $stats['on_leave']],
                ['label' => 'Resigned',      'value' => $stats['resigned']],
            ] as $stat)
            <div class="bg-white border border-[#EFEFEF] rounded-2xl px-5 py-4 shadow-sm">
                <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 mb-1">
                    {{ $stat['label'] }}
                </p>
                <p class="font-serif-header text-3xl text-gray-800 leading-none">
                    {{ $stat['value'] }}
                </p>
            </div>
            @endforeach
        </div>

        {{-- ── Company details card ── --}}
        <div class="reveal reveal-2 bg-white border border-[#EFEFEF] rounded-2xl shadow-sm overflow-hidden">

            <div class="flex items-center gap-4 px-6 py-5 border-b border-[#EFEFEF]">
                <div class="w-9 h-9 bg-[#F4F4F4] rounded-xl flex items-center justify-center flex-shrink-0">
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <p class="text-sm font-semibold text-gray-800">Company Details</p>
            </div>

            <div class="divide-y divide-[#EFEFEF]">

                {{-- Row helper macro --}}
                @php
                    $rows = [
                        ['label' => 'Legal Name',            'value' => $company->name],
                        ['label' => 'NPWP',   'value' => $company->registration_number, 'mono' => true],
                        ['label' => 'Email',                 'value' => $company->email,               'mailto' => true],
                        ['label' => 'Phone',                 'value' => $company->phone_number ?? '—'],
                        ['label' => 'Address',               'value' => $company->address    ?? '—'],
                        ['label' => 'Registered',            'value' => $company->created_at->format('d M Y')],
                    ];
                @endphp

                @foreach ($rows as $row)
                <div class="flex items-start gap-6 px-6 py-4">
                    <p class="text-[10px] font-semibold uppercase tracking-widest text-gray-400 w-40 shrink-0 pt-0.5">
                        {{ $row['label'] }}
                    </p>
                    @if (!empty($row['mailto']))
                        <a href="mailto:{{ $row['value'] }}"
                           class="text-sm text-gray-700 hover:text-black transition-colors underline underline-offset-2">
                            {{ $row['value'] }}
                        </a>
                    @elseif (!empty($row['mono']))
                        <span class="font-mono text-sm text-gray-700 bg-[#F4F4F4] px-2.5 py-0.5 rounded-lg">
                            {{ $row['value'] }}
                        </span>
                    @else
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $row['value'] }}</p>
                    @endif
                </div>
                @endforeach

            </div>
        </div>

        {{-- ── Staff list ── --}}
        @if ($company->staffs->isNotEmpty())
        <div class="reveal reveal-3">
            <div class="flex items-center justify-between mb-4">
                <p class="section-label">Staff Members</p>
                <a href="{{ route('staff.create') . '?company_id=' . $company->id }}"
                   class="flex items-center gap-1.5 text-xs font-semibold text-gray-500
                          hover:text-gray-900 transition-colors uppercase tracking-widest">
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 5v14M5 12h14"/>
                    </svg>
                    Add Staff
                </a>
            </div>

            <div class="bg-white border border-[#EFEFEF] rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-[#EFEFEF]">
                                <th class="text-left px-5 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400">Name</th>
                                <th class="text-left px-4 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400 hidden sm:table-cell">Code</th>
                                <th class="text-left px-4 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400 hidden md:table-cell">Job Title</th>
                                <th class="text-left px-4 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400">Status</th>
                                <th class="text-right px-5 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFEFEF]">
                            @foreach ($company->staffs as $staff)
                            <tr class="history-row">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-[#F4F4F4] flex items-center justify-center
                                                    text-[11px] font-semibold text-gray-500 flex-shrink-0">
                                            {{ strtoupper(substr($staff->first_name,0,1) . substr($staff->last_name,0,1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-medium text-gray-800">
                                                {{ $staff->first_name }} {{ $staff->last_name }}
                                            </p>
                                            <p class="text-xs text-gray-400 truncate max-w-[160px]">{{ $staff->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 hidden sm:table-cell">
                                    <span class="font-mono text-xs text-gray-500 bg-[#F4F4F4] px-2.5 py-1 rounded-lg">
                                        {{ $staff->staf_code }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-gray-500 text-sm hidden md:table-cell">
                                    {{ $staff->job_title ?? '—' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    @php
                                        $chipClass = match($staff->status) {
                                            'Active'   => 'bg-green-50 text-green-700',
                                            'Resigned' => 'bg-red-50 text-red-500',
                                            default    => 'bg-orange-50 text-orange-600',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full
                                                 text-[10px] font-semibold uppercase tracking-wide {{ $chipClass }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                                        {{ $staff->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('staff.show', $staff) }}" class="btn-view">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            View
                                        </a>
                                        <a href="{{ route('staff.edit', $staff) }}" class="btn-view">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                            </svg>
                                            Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ── Empty staff state ── --}}
        @else
        <div class="reveal reveal-3 bg-white border border-[#EFEFEF] rounded-2xl py-16
                    flex flex-col items-center justify-center text-center shadow-sm">
            <div class="w-12 h-12 bg-[#F4F4F4] rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <p class="text-sm font-semibold text-gray-700">No staff assigned</p>
            <p class="text-xs text-gray-400 mt-1">Add staff members to this company to get started.</p>
            <a href="{{ route('staff.create') . '?company_id=' . $company->id }}"
               class="mt-5 flex items-center gap-2 bg-gray-900 hover:bg-black text-white
                      text-xs font-semibold px-5 py-3 rounded-xl transition-colors active:scale-95">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 5v14M5 12h14"/>
                </svg>
                Add Staff
            </a>
        </div>
        @endif

    </div>
</div>
@endsection
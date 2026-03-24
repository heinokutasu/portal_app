@extends('layouts.app')

@section('page-title', 'Staff')

<style>
    /* Keyframes */
    @keyframes fadeUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes headerDrop {
    from { opacity: 0; transform: translateY(-12px); }
    to   { opacity: 1; transform: translateY(0); }
    }
    .reveal       { animation: fadeUp .7s cubic-bezier(.22,.68,0,1.2) both; }
    .reveal-1     { animation-delay: .10s; }
    .reveal-2     { animation-delay: .24s; }
    .reveal-3     { animation-delay: .38s; }
    .page-header  { animation: headerDrop .6s ease both; }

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
    <div class="max-w-6xl mx-auto space-y-10">

        {{-- ── Page Header ── --}}
        <div class="page-header hidden md:block">
            <div class="flex items-center gap-2 mb-2">
                <span class="section-label">Organisation</span>
                <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="section-label text-gray-600">Staff</span>
            </div>
            <div class="flex items-end justify-between gap-4 flex-wrap">
                <div>
                    <h1 class="font-serif-header text-2xl md:text-3xl leading-tight">Staff Directory</h1>
                    <p class="text-sm text-gray-400 mt-3">Manage all staff members across companies.</p>
                </div>
                <a href="{{ route('staff.create') }}"
                   class="reveal reveal-1 flex items-center gap-2 bg-gray-900 hover:bg-black text-white
                          text-xs font-semibold px-5 py-3 rounded-xl transition-colors whitespace-nowrap
                          active:scale-95 shadow-sm">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 5v14M5 12h14"/>
                    </svg>
                    Add Staff
                </a>
            </div>
        </div>

        {{-- ── Mobile header ── --}}
        <div class="flex items-center justify-between md:hidden pt-2">
            <p class="section-label">Staff</p>
            <a href="{{ route('staff.create') }}"
               class="flex items-center gap-1.5 bg-gray-900 text-white text-xs font-semibold
                      px-4 py-2.5 rounded-xl transition-colors active:scale-95">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 5v14M5 12h14"/>
                </svg>
                Add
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

        {{-- ── Filters ── --}}
        <div class="reveal reveal-1">
            <form method="GET" action="{{ route('staff.index') }}"
                  class="flex flex-col sm:flex-row gap-3 items-stretch sm:items-center">
                <label class="flex-1 relative">
                    <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" stroke-width="1.8"/>
                        <path d="M21 21l-4.35-4.35" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search by name, email or staff code…"
                           class="w-full pl-10 pr-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white
                                  focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                                  placeholder:text-gray-300 transition-all">
                </label>
                <select name="company_id"
                        class="px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white
                               focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                               text-gray-500 transition-all">
                    <option value="">All companies</option>
                    @foreach ($companies as $company)
                    <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>
                        {{ $company->name }}
                    </option>
                    @endforeach
                </select>
                <select name="status"
                        class="px-4 py-2.5 text-sm border border-[#EFEFEF] rounded-xl bg-white
                               focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-300
                               text-gray-500 transition-all">
                    <option value="">All status</option>
                    <option value="Active"   {{ request('status') === 'Active'   ? 'selected' : '' }}>Active</option>
                    <option value="Resigned" {{ request('status') === 'Resigned' ? 'selected' : '' }}>Resigned</option>
                    <option value="On Leave" {{ request('status') === 'On Leave' ? 'selected' : '' }}>On Leave</option>
                </select>
                <button type="submit"
                        class="px-5 py-2.5 text-xs font-semibold uppercase tracking-widest bg-gray-900
                               text-white rounded-xl hover:bg-black transition-colors active:scale-95 whitespace-nowrap">
                    Filter
                </button>
                @if (request()->hasAny(['search', 'status', 'company_id']))
                <a href="{{ route('staff.index') }}"
                   class="px-4 py-2.5 text-xs font-semibold text-gray-400 hover:text-gray-700 transition-colors whitespace-nowrap">
                    Clear
                </a>
                @endif
            </form>
        </div>

        {{-- ── Staff table ── --}}
        @if ($staffs->isNotEmpty())
        <div class="reveal reveal-2">
            <div class="flex items-center justify-between mb-4">
                <p class="section-label">
                    {{ request()->hasAny(['search','status','company_id']) ? 'Filtered Results' : 'All Staff' }}
                </p>
                <span class="text-[11px] text-gray-400">{{ $staffs->total() }} {{ Str::plural('member', $staffs->total()) }}</span>
            </div>

            <div class="bg-white border border-[#EFEFEF] rounded-2xl overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-[#EFEFEF]">
                                <th class="text-left px-5 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400">Name</th>
                                <th class="text-left px-4 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400 hidden sm:table-cell">Code</th>
                                <th class="text-left px-4 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400 hidden md:table-cell">Job Title</th>
                                <th class="text-left px-4 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400 hidden lg:table-cell">Company</th>
                                <th class="text-left px-4 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400">Status</th>
                                <th class="text-right px-5 py-3.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EFEFEF]">
                            @foreach ($staffs as $staff)
                            <tr class="history-row">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-full bg-[#F4F4F4] flex items-center justify-center
                                                    text-[11px] font-semibold text-gray-500 flex-shrink-0">
                                            {{ strtoupper(substr($staff->first_name,0,1).substr($staff->last_name,0,1)) }}
                                        </div>
                                        <div class="min-w-0">
                                            <p class="font-medium text-gray-800">{{ $staff->first_name }} {{ $staff->last_name }}</p>
                                            <p class="text-xs text-gray-400 truncate max-w-[160px]">{{ $staff->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 hidden sm:table-cell">
                                    <span class="font-mono text-xs text-gray-500 bg-[#F4F4F4] px-2.5 py-1 rounded-lg">{{ $staff->staf_code }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-gray-500 hidden md:table-cell">{{ $staff->job_title ?? '—' }}</td>
                                <td class="px-4 py-3.5 hidden lg:table-cell">
                                    <a href="{{ route('companies.show', $staff->company) }}"
                                       class="text-xs text-gray-500 hover:text-gray-900 transition-colors truncate max-w-[140px] block">
                                        {{ $staff->company->name ?? '—' }}
                                    </a>
                                </td>
                                <td class="px-4 py-3.5">
                                    @php $chipClass = match($staff->status) { 'Active' => 'bg-green-50 text-green-700', 'Resigned' => 'bg-red-50 text-red-500', default => 'bg-orange-50 text-orange-600' }; @endphp
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-semibold uppercase tracking-wide {{ $chipClass }}">
                                        <span class="w-1.5 h-1.5 rounded-full bg-current opacity-70"></span>
                                        {{ $staff->status }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('staff.show', $staff) }}" class="btn-view">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                            View
                                        </a>
                                        <a href="{{ route('staff.edit', $staff) }}" class="btn-view">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                            Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($staffs->hasPages())
                <div class="flex items-center justify-between px-5 py-4 border-t border-[#EFEFEF]">
                    <p class="text-xs text-gray-400">
                        Showing <span class="font-medium text-gray-700">{{ $staffs->firstItem() }}–{{ $staffs->lastItem() }}</span>
                        of <span class="font-medium text-gray-700">{{ $staffs->total() }}</span>
                    </p>
                    <div class="flex items-center gap-1">
                        @if ($staffs->onFirstPage())
                            <span class="px-3 py-1.5 text-xs text-gray-300 cursor-not-allowed">← Prev</span>
                        @else
                            <a href="{{ $staffs->previousPageUrl() }}" class="px-3 py-1.5 text-xs font-medium text-gray-500 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">← Prev</a>
                        @endif
                        @foreach ($staffs->getUrlRange(max(1,$staffs->currentPage()-2), min($staffs->lastPage(),$staffs->currentPage()+2)) as $page => $url)
                            @if ($page == $staffs->currentPage())
                                <span class="w-8 h-8 flex items-center justify-center text-xs font-semibold bg-gray-900 text-white rounded-lg">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="w-8 h-8 flex items-center justify-center text-xs font-medium text-gray-500 hover:bg-gray-100 rounded-lg transition-colors">{{ $page }}</a>
                            @endif
                        @endforeach
                        @if ($staffs->hasMorePages())
                            <a href="{{ $staffs->nextPageUrl() }}" class="px-3 py-1.5 text-xs font-medium text-gray-500 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors">Next →</a>
                        @else
                            <span class="px-3 py-1.5 text-xs text-gray-300 cursor-not-allowed">Next →</span>
                        @endif
                    </div>
                </div>
                @endif
            </div>
        </div>

        @else
        <div class="reveal reveal-2 bg-white border border-[#EFEFEF] rounded-2xl py-20
                    flex flex-col items-center justify-center text-center shadow-sm">
            <div class="w-12 h-12 bg-[#F4F4F4] rounded-2xl flex items-center justify-center mb-4">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            @if (request()->hasAny(['search','status','company_id']))
                <p class="text-sm font-semibold text-gray-700">No staff found</p>
                <p class="text-xs text-gray-400 mt-1">Try adjusting your filters.</p>
                <a href="{{ route('staff.index') }}" class="mt-5 text-xs font-semibold text-gray-500 underline underline-offset-2 hover:text-gray-900 transition-colors">Clear filters</a>
            @else
                <p class="text-sm font-semibold text-gray-700">No staff yet</p>
                <p class="text-xs text-gray-400 mt-1">Add your first staff member to get started.</p>
                <a href="{{ route('staff.create') }}" class="mt-5 flex items-center gap-2 bg-gray-900 hover:bg-black text-white text-xs font-semibold px-5 py-3 rounded-xl transition-colors active:scale-95">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 5v14M5 12h14"/></svg>
                    Add Staff
                </a>
            @endif
        </div>
        @endif

    </div>
</div>
@endsection
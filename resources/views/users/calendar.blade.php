@extends('layouts.app')
@section('page-title', 'Dashboard')
@section('content')
@php
    use Carbon\Carbon;

    $year  = $currentYear  ?? now()->year;
    $month = $currentMonth ?? now()->month;

    $firstDay      = Carbon::create($year, $month, 1);
    $daysInMonth   = $firstDay->daysInMonth;
    $today         = now()->startOfDay();

    // Mon=0 … Sun=6 offset so week starts on Monday
    $startOffset   = ($firstDay->dayOfWeek + 6) % 7;

    // Previous month trailing days
    $prevMonthDays = $firstDay->copy()->subMonth()->daysInMonth;

    // Group events by date string for quick lookup
    $eventsByDate  = collect($events ?? [])->groupBy(fn($e) => Carbon::parse($e->date)->format('Y-m-d'));

    $prevMonth = $firstDay->copy()->subMonth();
    $nextMonth = $firstDay->copy()->addMonth();
    $monthName = $firstDay->format('F Y');
@endphp

{{-- ══════════════════════════════════════════════════════════
     EVENT MODAL (view / create / edit)
══════════════════════════════════════════════════════════ --}}
<div id="event-modal" class="fixed inset-0 z-[90] items-center justify-center hidden">
    <div class="absolute inset-0 bg-black/20 backdrop-blur-sm" onclick="closeEventModal()"></div>

    <div id="event-modal-box"
         class="relative bg-white w-full max-w-md mx-4 rounded-2xl shadow-2xl border border-border-light
                transform scale-95 opacity-0 transition-all duration-200 overflow-hidden">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 pt-6 pb-4 border-b border-border-light">
            <div>
                <h3 id="modal-title-heading" class="font-serif-header text-xl text-gray-900">Event</h3>
                <p id="modal-date-label" class="text-[10px] uppercase tracking-widest text-gray-400 mt-0.5"></p>
            </div>
            <button onclick="closeEventModal()"
                    class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 transition-all active:scale-90">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M18 6L6 18M6 6l12 12" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>

        {{-- VIEW panel (read-only) --}}
        <div id="modal-view-panel" class="hidden px-6 py-5 space-y-3">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Title</p>
                <p id="view-title" class="text-sm font-semibold text-gray-800"></p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Date</p>
                <p id="view-date" class="text-sm text-gray-700"></p>
            </div>
            <div id="view-description-wrap" class="hidden">
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Description</p>
                <p id="view-description" class="text-sm text-gray-500 leading-relaxed"></p>
            </div>
            <div>
                <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">By</p>
                <p id="view-creator" class="text-sm text-gray-700"></p>
            </div>
        </div>

        {{-- VIEW footer --}}
        <div id="modal-view-footer" class="hidden px-6 pb-6 flex items-center gap-3">
            <button id="view-edit-btn"
                    class="hidden flex-1 py-3 text-xs font-bold uppercase tracking-widest text-white
                           bg-gray-900 rounded-xl hover:bg-black transition-all active:scale-95">
                Edit
            </button>
            <button id="view-delete-btn"
                    class="hidden py-3 px-5 text-xs font-bold uppercase tracking-widest
                           text-red-400 hover:text-red-600 transition-colors">
                Delete
            </button>
            <button id="view-close-btn"
                    onclick="closeEventModal()"
                    class="hidden flex-1 py-3 text-xs font-bold uppercase tracking-widest text-gray-500
                           bg-gray-100 rounded-xl hover:bg-gray-200 transition-all active:scale-95">
                Close
            </button>
        </div>

        {{-- CREATE / EDIT form --}}
        <form id="event-form" method="POST" action="{{ route('events.store') }}" class="hidden">
            @csrf
            <input type="hidden" name="_method" id="form-method" value="POST">

            <div class="px-6 py-5 space-y-4">
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">
                        Title <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="title" id="modal-title" required
                           placeholder="e.g. Meeting"
                           class="w-full px-3.5 py-2.5 text-sm border border-border-light rounded-xl
                                  focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-400
                                  placeholder:text-gray-300 transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">
                        Date <span class="text-red-400">*</span>
                    </label>
                    <input type="date" name="date" id="modal-date" required
                           class="w-full px-3.5 py-2.5 text-sm border border-border-light rounded-xl
                                  focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-400
                                  transition-all">
                </div>
                <div>
                    <label class="block text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1.5">
                        Description
                    </label>
                    <textarea name="description" id="modal-description" rows="3"
                              placeholder="Optional details…"
                              class="w-full px-3.5 py-2.5 text-sm border border-border-light rounded-xl
                                     focus:outline-none focus:ring-2 focus:ring-gray-900/10 focus:border-gray-400
                                     placeholder:text-gray-300 transition-all resize-none"></textarea>
                </div>
            </div>

            <div class="flex items-center gap-3 px-6 pb-6">
                <button type="submit" id="modal-submit-btn"
                        class="flex-1 py-3 text-xs font-bold uppercase tracking-widest text-white bg-gray-900
                               rounded-xl hover:bg-black transition-all active:scale-95">
                    Save Event
                </button>
                <button type="button" onclick="closeEventModal()"
                        class="px-5 py-3 text-xs font-bold uppercase tracking-widest text-gray-400
                               hover:text-gray-700 transition-colors">
                    Cancel
                </button>
            </div>
        </form>

        {{-- Hidden delete form --}}
        <form id="delete-form" method="POST" action="" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>

{{-- ══════════════════════════════════════════════════════════
     PAGE HEADER
══════════════════════════════════════════════════════════ --}}
<div class="reveal reveal-1 flex flex-col sm:flex-row sm:items-center justify-between gap-4 px-6 md:px-10 pt-8 pb-2">
    <div>
        <h2 class="font-serif-header text-2xl md:text-3xl tracking-tight text-gray-900">
            {{ $greeting ?? 'Hello' }},&nbsp;<em>{{ auth()->user()->name ?? 'there' }}.</em>
        </h2>
        <p class="text-xs text-gray-400 tracking-widest mt-1">Schedule &amp; upcoming events</p>
    </div>

    <div class="flex items-center gap-3">
        <div class="flex items-center gap-1 bg-white border border-border-light rounded-xl px-1 py-1 shadow-sm">
            <a href="{{ request()->fullUrlWithQuery(['month' => $prevMonth->month, 'year' => $prevMonth->year]) }}"
               class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 transition-all active:scale-90">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M15 18l-6-6 6-6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
            <span class="text-xs font-semibold tracking-widest uppercase text-gray-700 px-3 min-w-[130px] text-center">
                {{ $monthName }}
            </span>
            <a href="{{ request()->fullUrlWithQuery(['month' => $nextMonth->month, 'year' => $nextMonth->year]) }}"
               class="w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 transition-all active:scale-90">
                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M9 18l6-6-6-6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        </div>

        <a href="{{ request()->fullUrlWithQuery(['month' => now()->month, 'year' => now()->year]) }}"
           class="hidden sm:inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold tracking-widest
                  uppercase bg-gray-900 text-white rounded-xl hover:bg-black transition-all active:scale-95">
            Today
        </a>

        <button onclick="openCreateModal()"
                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold tracking-widest uppercase
                       bg-white border border-border-light text-gray-700 rounded-xl hover:bg-gray-50
                       hover:border-gray-300 transition-all active:scale-95 shadow-sm">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M12 5v14M5 12h14" stroke-width="2" stroke-linecap="round"/>
            </svg>
            <span class="hidden sm:inline">New Event</span>
        </button>
    </div>
</div>

{{-- Mobile view toggle --}}
<div class="flex items-center gap-2 px-6 md:px-10 pt-4 pb-0 lg:hidden">
    <button id="btn-grid" onclick="setView('grid')"
            class="view-toggle-btn flex items-center gap-1.5 px-3 py-1.5 text-[10px] font-bold uppercase
                   tracking-widest rounded-lg border border-border-light transition-all bg-gray-900 text-white">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <rect x="3" y="3" width="7" height="7" rx="1" stroke-width="2"/>
            <rect x="14" y="3" width="7" height="7" rx="1" stroke-width="2"/>
            <rect x="3" y="14" width="7" height="7" rx="1" stroke-width="2"/>
            <rect x="14" y="14" width="7" height="7" rx="1" stroke-width="2"/>
        </svg>
        Grid
    </button>
    <button id="btn-agenda" onclick="setView('agenda')"
            class="view-toggle-btn flex items-center gap-1.5 px-3 py-1.5 text-[10px] font-bold uppercase
                   tracking-widest rounded-lg border border-border-light text-gray-400 transition-all">
        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" stroke-width="2" stroke-linecap="round"/>
        </svg>
        Agenda
    </button>
</div>

{{-- ══════════════════════════════════════════════════════════
     MAIN LAYOUT
══════════════════════════════════════════════════════════ --}}
<div class="flex flex-col lg:flex-row gap-0 px-6 md:px-10 py-6">

    {{-- ── GRID VIEW ─────────────────────────────────────── --}}
    <section id="view-grid" class="flex-1 min-w-0 reveal reveal-2">
        <div class="bg-white border border-border-light rounded-2xl shadow-sm overflow-hidden">

            {{-- Day headers --}}
            <div class="calendar-grid border-b border-border-light">
                @foreach(['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $day)
                <div class="py-3 text-center text-[10px] font-bold uppercase tracking-[0.18em] text-gray-400">
                    <span class="sm:hidden">{{ substr($day,0,1) }}</span>
                    <span class="hidden sm:inline">{{ $day }}</span>
                </div>
                @endforeach
            </div>

            <div class="calendar-grid divide-x divide-y divide-border-light">

    @php $cellCount = 0; @endphp

    {{-- Leading cells --}}
    @for ($i = $startOffset - 1; $i >= 0; $i--)
        @php $cellCount++ @endphp
        <div class="bg-gray-50/50 h-[80px] sm:h-[90px] p-1.5 overflow-hidden">
            <span class="text-[10px] text-gray-300 select-none">{{ $prevMonthDays - $i }}</span>
        </div>
    @endfor

    {{-- Current month days --}}
    @for ($day = 1; $day <= $daysInMonth; $day++)
        @php
            $cellCount++;
            $date      = Carbon::create($year, $month, $day);
            $dateKey   = $date->format('Y-m-d');
            $isToday   = $date->equalTo($today);
            $dayEvents = $eventsByDate->get($dateKey, collect());
        @endphp

        <div onclick="openCreateModal('{{ $dateKey }}')"
             class="relative bg-white h-[80px] sm:h-[90px] p-1.5 cursor-pointer overflow-hidden
                    transition-colors hover:bg-gray-50/80 group
                    {{ $isToday ? 'ring-2 ring-inset ring-gray-900' : '' }}">

            <span class="inline-flex items-center justify-center text-[10px]
                         {{ $isToday ? 'font-bold text-gray-900' : 'font-medium text-gray-600' }}">
                {{ $day }}
            </span>

            {{-- + hint --}}
            <span class="absolute top-1.5 right-1.5 w-3.5 h-3.5 rounded-full bg-gray-100 text-gray-400
                         text-[9px] hidden group-hover:flex items-center justify-center">+</span>

            {{-- Event chips --}}
            @foreach ($dayEvents->take(2) as $i => $event)
                @php $isOwner = (string) auth()->id() === (string) $event->user_id; @endphp
                <div onclick="event.stopPropagation(); openViewModal({{ json_encode([
                            'id'          => $event->id,
                            'title'       => $event->title,
                            'date'        => Carbon::parse($event->date)->format('Y-m-d'),
                            'description' => $event->description ?? '',
                            'creator'     => $event->user->name ?? '',
                        ]) }}, {{ $isOwner ? 'true' : 'false' }})"
                     class="mt-1 px-1 py-0.5 rounded text-[8px] font-semibold
                            cursor-pointer transition-all truncate
                            {{ $loop->first
                               ? 'bg-gray-900 text-white hover:bg-black'
                               : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    <div class="truncate">{{ $event->title }}</div>
                </div>
            @endforeach

            @if ($dayEvents->count() > 2)
            <span onclick="event.stopPropagation()"
                  class="block mt-0.5 text-[8px] text-gray-400 font-medium select-none">
                +{{ $dayEvents->count() - 2 }} more
            </span>
            @endif
        </div>
    @endfor

    {{-- Trailing cells --}}
    @php $remaining = (7 - ($cellCount % 7)) % 7; @endphp
    @for ($i = 1; $i <= $remaining; $i++)
        <div class="bg-gray-50/50 h-[80px] sm:h-[90px] p-1.5 overflow-hidden">
            <span class="text-[10px] text-gray-300 select-none">{{ $i }}</span>
        </div>
    @endfor
</div>
        </div>
    </section>

    {{-- ── AGENDA VIEW (mobile/tablet) ─────────────────────── --}}
    <section id="view-agenda" class="hidden flex-1 min-w-0 lg:hidden">
        @php
            $agendaEvents = collect($events ?? [])
                ->filter(fn($e) => Carbon::parse($e->date)->month == $month
                                && Carbon::parse($e->date)->year  == $year)
                ->sortBy('date');
        @endphp

        @if ($agendaEvents->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 text-center">
            <div class="w-12 h-12 rounded-full bg-gray-100 flex items-center justify-center mb-4">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2" stroke-width="1.8"/>
                    <line x1="16" y1="2" x2="16" y2="6" stroke-width="1.8" stroke-linecap="round"/>
                    <line x1="8"  y1="2" x2="8"  y2="6" stroke-width="1.8" stroke-linecap="round"/>
                    <line x1="3"  y1="10" x2="21" y2="10" stroke-width="1.8"/>
                </svg>
            </div>
            <p class="text-sm text-gray-400 tracking-wide">No events this month</p>
            <button onclick="openCreateModal()"
                    class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold uppercase
                           tracking-widest bg-gray-900 text-white rounded-xl hover:bg-black transition-all active:scale-95">
                + Add Event
            </button>
        </div>
        @else
            @php $lastDay = null; @endphp
            @foreach ($agendaEvents as $event)
                @php
                    $eDate    = Carbon::parse($event->date);
                    $eDateStr = $eDate->format('Y-m-d');
                    $isFirst  = $eDateStr !== $lastDay;
                    $lastDay  = $eDateStr;
                    $isOwner  = (string) auth()->id() === (string) $event->user_id;
                @endphp

                @if ($isFirst)
                <div class="flex items-center gap-3 mt-6 mb-2">
                    <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">
                        {{ $eDate->isoFormat('ddd, D MMM') }}
                        @if ($eDate->isToday()) — Today @endif
                    </span>
                    <div class="flex-1 h-px bg-border-light"></div>
                    <button onclick="openCreateModal('{{ $eDateStr }}')"
                            class="text-[10px] text-gray-400 hover:text-gray-700 font-semibold transition-colors">
                        + Add
                    </button>
                </div>
                @endif

                <div onclick="openViewModal({{ json_encode([
                            'id'          => $event->id,
                            'title'       => $event->title,
                            'date'        => $eDate->format('Y-m-d'),
                            'description' => $event->description ?? '',
                            'creator'     => $event->user->name ?? '',
                        ]) }}, {{ $isOwner ? 'true' : 'false' }})"
                     class="flex items-start gap-4 p-4 bg-white border border-border-light rounded-xl mb-2
                            cursor-pointer hover:border-gray-300 hover:shadow-sm transition-all active:scale-[.99]">
                    <div class="flex-1 min-w-0">
                        <h4 class="text-sm font-semibold text-gray-800 truncate">{{ $event->title }}</h4>
                        <p class="text-[10px] text-gray-400 mt-0.5">{{ $event->user->name ?? '' }}</p>
                        @if ($event->description)
                        <p class="text-xs text-gray-400 mt-1 line-clamp-2 leading-relaxed">{{ $event->description }}</p>
                        @endif
                    </div>
                    <svg class="w-4 h-4 text-gray-300 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M9 18l6-6-6-6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
            @endforeach
        @endif
    </section>

    {{-- ── UPCOMING SIDEBAR ─────────────────────────────────── --}}
    <aside class="hidden lg:block lg:w-[280px] xl:w-[300px] lg:pl-6 reveal reveal-3">
        <div class="lg:sticky lg:top-8">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-serif-header text-xl text-gray-900">Upcoming</h3>
            </div>

            {{-- Desktop: vertical timeline --}}
            <div class="hidden lg:block space-y-6 max-h-[calc(100vh-8rem)] overflow-y-auto pr-1">
                @forelse (($upcomingEvents ?? collect())->take(8) as $loop_event)
                    @php
                        $eDate   = Carbon::parse($loop_event->date);
                        $isFirst = $loop->first;
                        $isOwner = (string) auth()->id() === (string) $loop_event->user_id;
                    @endphp
                    <div class="relative pl-8
                                {{ !$loop->last ? 'before:content-[\'\'] before:absolute before:left-0 before:top-3 before:bottom-0 before:w-px before:bg-border-light' : '' }}">
                        <div class="absolute left-[-4px] top-2 w-2.5 h-2.5 rounded-full border-2 transition-all
                                    {{ $isFirst ? 'bg-gray-900 border-gray-900' : 'bg-white border-gray-300' }}">
                        </div>

                        <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">
                            {{ $eDate->isoFormat('MMM D, YYYY') }}
                        </span>
                        <p class="text-sm font-semibold text-gray-800 mt-1 leading-snug">{{ $loop_event->title }}</p>
                        <p class="text-[10px] text-gray-400 mt-0.5">{{ $loop_event->user->name ?? '' }}</p>
                        @if ($loop_event->description)
                        <p class="text-xs text-gray-400 mt-1.5 leading-relaxed line-clamp-2">
                            {{ Str::limit($loop_event->description, 80) }}
                        </p>
                        @endif

                        @if ($isOwner)
                        <div class="flex items-center gap-2 mt-2">
                            <button onclick="openEditModal({{ json_encode([
                                        'id'          => $loop_event->id,
                                        'title'       => $loop_event->title,
                                        'date'        => Carbon::parse($loop_event->date)->format('Y-m-d'),
                                        'description' => $loop_event->description ?? '',
                                    ]) }})"
                                    class="inline-flex items-center gap-1 px-2 py-1 text-[10px] font-semibold uppercase
                                           tracking-widest text-gray-400 hover:text-gray-800 bg-gray-100 hover:bg-gray-200
                                           rounded-lg transition-all active:scale-95">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Edit
                            </button>
                            <button onclick="confirmDelete('{{ $loop_event->id }}')"
                                    class="inline-flex items-center gap-1 px-2 py-1 text-[10px] font-semibold uppercase
                                           tracking-widest text-gray-400 hover:text-red-500 bg-gray-100 hover:bg-red-50
                                           rounded-lg transition-all active:scale-95">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                Delete
                            </button>
                        </div>
                        @endif
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-10 text-center">
                        <p class="text-xs text-gray-400 tracking-wide mb-3">No upcoming events</p>
                        <button onclick="openCreateModal()"
                                class="text-xs font-semibold uppercase tracking-widest text-gray-900
                                       underline underline-offset-2 hover:no-underline transition-all">
                            Create one
                        </button>
                    </div>
                @endforelse
            </div>
        </div>
    </aside>

</div>

{{-- Toast --}}
@if (session('success'))
<div id="toast"
     class="fixed bottom-6 right-6 z-[200] flex items-center gap-3 px-5 py-3.5
            bg-gray-900 text-white text-xs font-semibold uppercase tracking-widest
            rounded-2xl shadow-xl opacity-0 translate-y-2 transition-all duration-300">
    <svg class="w-4 h-4 shrink-0 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path d="M20 6L9 17l-5-5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
    <span>{{ session('success') }}</span>
    <button onclick="dismissToast()" class="ml-2 text-white/40 hover:text-white transition-colors">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path d="M18 6L6 18M6 6l12 12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>
</div>
@endif
@endsection

@section('scripts')
const calStyle = document.createElement('style');
calStyle.textContent = `
  .calendar-grid { display:grid; grid-template-columns:repeat(7,1fr); }
  .scrollbar-hide::-webkit-scrollbar { display:none; }
  .scrollbar-hide { -ms-overflow-style:none; scrollbar-width:none; }
  .line-clamp-2 { display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden; }
`;
document.head.appendChild(calStyle);

const pad = n => String(n).padStart(2,'0');
const todayYmd = () => { const n=new Date(); return `${n.getFullYear()}-${pad(n.getMonth()+1)}-${pad(n.getDate())}`; };
const fmtLabel = ymd => new Date(ymd+'T00:00:00').toLocaleDateString('en-US',{weekday:'long',year:'numeric',month:'long',day:'numeric'});

/* ── Show / hide modal ──────────────────────────────── */
function showModal() {
    const modal = document.getElementById('event-modal');
    const box   = document.getElementById('event-modal-box');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    requestAnimationFrame(() => {
        box.classList.remove('scale-95','opacity-0');
        box.classList.add('scale-100','opacity-100');
    });
}

function closeEventModal() {
    const modal = document.getElementById('event-modal');
    const box   = document.getElementById('event-modal-box');
    box.classList.remove('scale-100','opacity-100');
    box.classList.add('scale-95','opacity-0');
    setTimeout(() => { modal.classList.add('hidden'); modal.classList.remove('flex'); }, 200);
}

/* ── Panel switcher ─────────────────────────────────── */
function showViewPanel() {
    document.getElementById('modal-view-panel').classList.remove('hidden');
    document.getElementById('modal-view-footer').classList.remove('hidden');
    document.getElementById('event-form').classList.add('hidden');
}

function showFormPanel() {
    document.getElementById('modal-view-panel').classList.add('hidden');
    document.getElementById('modal-view-footer').classList.add('hidden');
    document.getElementById('event-form').classList.remove('hidden');
}

/* ── VIEW mode ──────────────────────────────────────── */
function openViewModal(ev, isOwner) {
    document.getElementById('modal-title-heading').textContent = ev.title;
    document.getElementById('modal-date-label').textContent    = fmtLabel(ev.date);
    document.getElementById('view-title').textContent          = ev.title;
    document.getElementById('view-date').textContent           = fmtLabel(ev.date);
    document.getElementById('view-creator').textContent        = ev.creator;

    const descWrap = document.getElementById('view-description-wrap');
    if (ev.description) {
        descWrap.classList.remove('hidden');
        document.getElementById('view-description').textContent = ev.description;
    } else {
        descWrap.classList.add('hidden');
    }

    const editBtn   = document.getElementById('view-edit-btn');
    const deleteBtn = document.getElementById('view-delete-btn');
    const closeBtn  = document.getElementById('view-close-btn');

    if (isOwner) {
        editBtn.classList.remove('hidden');
        deleteBtn.classList.remove('hidden');
        closeBtn.classList.add('hidden');
        editBtn.onclick   = () => openEditModal(ev);
        deleteBtn.onclick = () => confirmDelete(ev.id);
    } else {
        editBtn.classList.add('hidden');
        deleteBtn.classList.add('hidden');
        closeBtn.classList.remove('hidden');
    }

    showViewPanel();
    showModal();
}

/* ── CREATE mode ────────────────────────────────────── */
function openCreateModal(dateStr) {
    const ymd = dateStr || todayYmd();
    document.getElementById('modal-title-heading').textContent = 'New Event';
    document.getElementById('modal-date-label').textContent    = fmtLabel(ymd);
    document.getElementById('modal-submit-btn').textContent    = 'Save Event';
    document.getElementById('event-form').action               = '{{ route("events.store") }}';
    document.getElementById('form-method').value               = 'POST';
    document.getElementById('modal-title').value               = '';
    document.getElementById('modal-date').value                = ymd;
    document.getElementById('modal-description').value         = '';
    showFormPanel();
    showModal();
    setTimeout(() => document.getElementById('modal-title').focus(), 150);
}

/* ── EDIT mode ──────────────────────────────────────── */
function openEditModal(ev) {
    document.getElementById('modal-title-heading').textContent = 'Edit Event';
    document.getElementById('modal-date-label').textContent    = fmtLabel(ev.date);
    document.getElementById('modal-submit-btn').textContent    = 'Update Event';
    const updateUrl = '{{ route("events.update", ":id") }}'.replace(':id', ev.id);
    document.getElementById('event-form').action               = updateUrl;
    document.getElementById('form-method').value               = 'PUT';
    document.getElementById('modal-title').value               = ev.title;
    document.getElementById('modal-date').value                = ev.date;
    document.getElementById('modal-description').value         = ev.description;
    showFormPanel();
    showModal();
    setTimeout(() => document.getElementById('modal-title').focus(), 150);
}

/* ── DELETE ─────────────────────────────────────────── */
function confirmDelete(eventId) {
    if (!confirm('Delete this event? This cannot be undone.')) return;
    const form  = document.getElementById('delete-form');
    form.action = '{{ route("events.destroy", ":id") }}'.replace(':id', eventId);
    form.submit();
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeEventModal(); });

/* ── Grid / Agenda toggle ───────────────────────────── */
function setView(v) {
    const grid=document.getElementById('view-grid'), agenda=document.getElementById('view-agenda');
    const btnG=document.getElementById('btn-grid'),  btnA=document.getElementById('btn-agenda');
    if (v==='grid') {
        grid.classList.remove('hidden');  grid.classList.add('block');
        agenda.classList.remove('block'); agenda.classList.add('hidden');
        btnG.classList.add('bg-gray-900','text-white','border-gray-900'); btnG.classList.remove('text-gray-400');
        btnA.classList.remove('bg-gray-900','text-white','border-gray-900'); btnA.classList.add('text-gray-400');
    } else {
        agenda.classList.remove('hidden'); agenda.classList.add('block');
        grid.classList.remove('block');    grid.classList.add('hidden');
        btnA.classList.add('bg-gray-900','text-white','border-gray-900'); btnA.classList.remove('text-gray-400');
        btnG.classList.remove('bg-gray-900','text-white','border-gray-900'); btnG.classList.add('text-gray-400');
    }
}

/* ── Toast ──────────────────────────────────────────── */
function dismissToast() {
    const t = document.getElementById('toast');
    if (!t) return;
    t.classList.add('opacity-0','translate-y-2');
    setTimeout(() => t.remove(), 300);
}
const toast = document.getElementById('toast');
if (toast) {
    requestAnimationFrame(() => toast.classList.remove('opacity-0','translate-y-2'));
    setTimeout(dismissToast, 3000);
}

setTimeout(() => { document.querySelectorAll('.progress-fill').forEach(el => el.classList.add('animate')); }, 300);
@endsection
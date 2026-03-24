@extends('layouts.app')
@section('page-title', 'Attendance')
@section('content')

<div class="flex-1 overflow-y-auto pb-28 md:pb-12">
    <div class="max-w-full mx-auto px-6 sm:px-10 lg:px-14 py-10 space-y-10">

        {{-- Page Header --}}
        <div class="reveal reveal-1 flex items-start justify-between gap-4 flex-wrap">
            <div class="hidden md:block">
                <div class="flex items-center gap-2 mb-2">
                    <a href="{{ route('attendance.index') }}" class="section-label hover:text-black transition-colors">Attendance</a>
                    <svg class="w-3 h-3 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                    <span class="section-label text-gray-600">Report</span>
                </div>
                <h1 class="text-2xl md:text-3xl font-serif-header leading-tight">Attendance Report</h1>
                <p class="text-[13px] text-gray-400 font-medium mt-2 tracking-wide">
                    {{ $uploadHistory->period_start->format('d M Y') }}
                    <span class="mx-1 text-gray-300">—</span>
                    {{ $uploadHistory->period_end->format('d M Y') }}
                    <span class="mx-2 text-gray-300">·</span>
                    {{ $uploadHistory->original_filename }}
                </p>
            </div>
            <a href="{{ route('attendance.index') }}"
               class="flex items-center gap-2 bg-white border border-border-light text-gray-700 text-xs font-semibold px-4 py-2.5 rounded-xl hover:bg-gray-50 hover:text-black transition-all active:scale-95 shadow-sm mt-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Uploads
            </a>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="reveal reveal-2 flex items-center gap-3 bg-green-50/50 border border-green-100 text-green-700 text-[13px] font-medium px-4 py-3 rounded-xl">
                <span class="w-1.5 h-1.5 bg-green-400 rounded-full status-pill"></span>
                {{ session('success') }}
            </div>
        @endif

        {{-- Filter Form --}}
        <div class="reveal reveal-4 bg-white border border-border-light rounded-2xl p-5 shadow-sm">
            <form method="GET" action="{{ route('attendance.show', $uploadHistory) }}" class="flex flex-col sm:flex-row sm:items-end gap-4 flex-wrap">

                {{-- Employee --}}
                <div class="flex flex-col gap-2 flex-1 min-w-[180px]">
                    <label for="employee_id" class="section-label">Employee</label>
                    <select name="employee_id" id="employee_id"
                            class="text-[13px] border border-border-light rounded-xl px-3 py-2.5 bg-sidebar-gray text-gray-700 focus:outline-none focus:ring-1 focus:ring-black focus:bg-white transition">
                        <option value="">All Employees</option>
                        @foreach ($allEmployees as $emp)
                            <option value="{{ $emp->id }}" {{ ($filters['employee_id'] ?? '') == $emp->id ? 'selected' : '' }}>
                                {{ $emp->name }} ({{ $emp->department }})
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- From --}}
                <div class="flex flex-col gap-2">
                    <label for="from" class="section-label">From</label>
                    <input type="date" name="from" id="from"
                           value="{{ $filters['from'] ?? $uploadHistory->period_start->format('Y-m-d') }}"
                           min="{{ $uploadHistory->period_start->format('Y-m-d') }}"
                           max="{{ $uploadHistory->period_end->format('Y-m-d') }}"
                           class="text-[13px] border border-border-light rounded-xl px-3 py-2.5 bg-sidebar-gray text-gray-700 focus:outline-none focus:ring-1 focus:ring-black focus:bg-white transition">
                </div>

                {{-- To --}}
                <div class="flex flex-col gap-2">
                    <label for="to" class="section-label">To</label>
                    <input type="date" name="to" id="to"
                           value="{{ $filters['to'] ?? $uploadHistory->period_end->format('Y-m-d') }}"
                           min="{{ $uploadHistory->period_start->format('Y-m-d') }}"
                           max="{{ $uploadHistory->period_end->format('Y-m-d') }}"
                           class="text-[13px] border border-border-light rounded-xl px-3 py-2.5 bg-sidebar-gray text-gray-700 focus:outline-none focus:ring-1 focus:ring-black focus:bg-white transition">
                </div>

                {{-- Buttons --}}
                <div class="flex items-center gap-2 pb-1">
                    <button type="submit"
                            class="flex items-center gap-2 bg-gray-900 text-white text-xs font-semibold px-5 py-2.5 rounded-xl hover:bg-black transition-all active:scale-95 shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                        </svg>
                        Filter
                    </button>
                    @if (!empty($filters['employee_id']) || !empty($filters['from']) || !empty($filters['to']))
                        <a href="{{ route('attendance.show', $uploadHistory) }}"
                           class="flex items-center gap-2 bg-sidebar-gray text-gray-500 text-xs font-semibold px-5 py-2.5 rounded-xl hover:bg-gray-200 hover:text-black transition-all active:scale-95">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Clear
                        </a>
                    @endif
                </div>

            </form>
        </div>

        {{-- Attendance Table --}}
        <div class="reveal reveal-5 bg-white border border-border-light rounded-2xl overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-border-light bg-sidebar-gray/50">
                            <th class="sticky left-0 z-10 bg-[#FBFBFB] px-5 py-3 text-left text-[10px] font-semibold uppercase tracking-widest text-gray-400 whitespace-nowrap">Name</th>
                            <th class="px-4 py-3 text-left text-[10px] font-semibold uppercase tracking-widest text-gray-400 whitespace-nowrap">Dept</th>
                            @foreach ($dates as $date)
                                <th class="px-3 py-3 text-center text-[10px] font-semibold uppercase tracking-widest whitespace-nowrap {{ $date->isWeekend() ? 'text-gray-300' : 'text-gray-400' }}">
                                    <span class="block text-[11px] text-gray-600 mb-0.5">{{ $date->format('d M') }}</span>
                                    <span class="block">{{ $date->format('D') }}</span>
                                </th>
                            @endforeach
                            <th class="px-4 py-3 text-center text-[10px] font-semibold uppercase tracking-widest text-gray-400 whitespace-nowrap">Present</th>
                            <th class="px-4 py-3 text-center text-[10px] font-semibold uppercase tracking-widest text-gray-400 whitespace-nowrap">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border-light">
                        @foreach ($employees as $emp)
                            @php
                                $empEntries   = $byEmployee[$emp->id] ?? collect();
                                $presentCount = $empEntries->where('status', 'present')->count();
                                $workingDays  = $dates->filter(fn($d) => !$d->isWeekend())->count();
                                $attendanceRate = $workingDays > 0 ? round(($presentCount / $workingDays) * 100) : 0;
                            @endphp
                            <tr class="hover:bg-gray-50/60 transition-colors group">

                                {{-- Name --}}
                                <td class="sticky left-0 z-10 bg-white group-hover:bg-[#FCFCFC] px-5 py-3.5 whitespace-nowrap border-r border-transparent group-hover:border-border-light transition-colors">
                                    <span class="font-medium text-gray-800">{{ $emp->name }}</span>
                                </td>

                                {{-- Department --}}
                                <td class="px-4 py-3.5 whitespace-nowrap">
                                    <span class="tag text-[10px] font-semibold bg-gray-100 text-gray-500 px-2 py-1 rounded-md tracking-wide uppercase">
                                        {{ $emp->department }}
                                    </span>
                                </td>

                                {{-- Daily Cells --}}
                                @foreach ($dates as $date)
                                    @php
                                        $entry     = $empEntries[$date->format('Y-m-d')] ?? null;
                                        $isWeekend = $date->isWeekend();
                                        $reasonKey = $emp->id . '_' . $date->format('Y-m-d');
                                        $reason    = $reasons[$reasonKey] ?? null;
                                    @endphp

                                    @if ($isWeekend)
                                        <td class="px-3 py-3.5 text-center bg-sidebar-gray/30">
                                            @if ($entry && $entry->status !== 'absent')
                                                <div class="inline-block rounded-lg px-2 py-1 text-[11px] leading-tight {{ $entry->status === 'partial' ? 'bg-[#F9F7F0]' : 'bg-[#EFF3F3]' }}">
                                                    <span class="block font-semibold {{ $entry->status === 'partial' ? 'text-yellow-700' : 'text-green-700' }}">{{ $entry->start_work ?? '--:--' }}</span>
                                                    <span class="block {{ $entry->status === 'partial' ? 'text-yellow-500' : 'text-green-500' }}">{{ $entry->end_work ?? 'no EW' }}</span>
                                                </div>
                                            @else
                                                <span class="text-gray-300 text-[10px]">—</span>
                                            @endif
                                        </td>
                                    @elseif (!$entry || $entry->status === 'absent')
                                        <td class="px-3 py-3.5 text-center">
                                            <div class="flex flex-col items-center gap-1.5">
                                                @if ($reason)
                                                    <span class="inline-flex items-center gap-1 text-[10px] font-semibold bg-[#FFF4F4] text-red-500 px-2 py-1 rounded-md tracking-wide uppercase" title="{{ $reason->reason }}">
                                                        {{ $reason->reason_category }}
                                                    </span>
                                                    <button class="text-xs text-gray-300 hover:text-black w-6 h-6 rounded-lg hover:bg-gray-100 flex items-center justify-center transition-colors"
                                                            data-emp="{{ $emp->id }}" data-date="{{ $date->format('Y-m-d') }}" data-upload="{{ $uploadHistory->id }}"
                                                            data-reason-id="{{ $reason->id }}" data-reason-text="{{ $reason->reason }}" data-reason-category="{{ $reason->reason_category }}"
                                                            onclick="openReasonModal(this, true)" title="Edit reason">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                                                    </button>
                                                @else
                                                    <span class="text-[10px] font-semibold text-red-400 uppercase tracking-wide">Absent</span>
                                                    <button class="toolbar-btn w-6 h-6 flex items-center justify-center rounded-lg text-gray-400 bg-sidebar-gray hover:text-black"
                                                            data-emp="{{ $emp->id }}" data-date="{{ $date->format('Y-m-d') }}" data-upload="{{ $uploadHistory->id }}"
                                                            onclick="openReasonModal(this, false)" title="Add reason">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    @elseif ($entry->status === 'partial')
                                        <td class="px-3 py-3.5 text-center">
                                            <div class="inline-block bg-[#F9F7F0] rounded-lg px-2 py-1 text-[11px] leading-tight">
                                                <span class="block font-semibold text-yellow-700">{{ $entry->start_work ?? '--:--' }}</span>
                                                <span class="block text-yellow-500">{{ $entry->end_work ?? 'no EW' }}</span>
                                            </div>
                                        </td>
                                    @else
                                        <td class="px-3 py-3.5 text-center">
                                            <div class="inline-block bg-[#EFF3F3] rounded-lg px-2 py-1 text-[11px] leading-tight">
                                                <span class="block font-semibold text-green-700">{{ $entry->start_work }}</span>
                                                <span class="block text-green-500">{{ $entry->end_work }}</span>
                                            </div>
                                        </td>
                                    @endif
                                @endforeach

                                {{-- Present count --}}
                                <td class="px-4 py-3.5 text-center whitespace-nowrap">
                                    <span class="text-[11px] font-bold {{ $attendanceRate >= 80 ? 'text-green-600' : ($attendanceRate >= 50 ? 'text-yellow-600' : 'text-red-500') }}">
                                        {{ $presentCount }}/{{ $workingDays }}
                                    </span>
                                    <div class="progress-bar w-12 mx-auto mt-1.5 h-1">
                                        <div class="progress-fill {{ $attendanceRate >= 80 ? 'bg-green-400' : ($attendanceRate >= 50 ? 'bg-yellow-400' : 'bg-red-400') }}"
                                             style="transform: scaleX({{ $attendanceRate / 100 }})" data-width="{{ $attendanceRate / 100 }}"></div>
                                    </div>
                                </td>

                                {{-- Print button --}}
                                <td class="px-4 py-3.5 text-center">
                                    <a href="{{ route('attendance.print', [$uploadHistory, $emp]) }}" target="_blank"
                                       class="toolbar-btn inline-flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-black hover:bg-gray-100 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

           
        </div>

    </div>
</div>

{{-- Absent Reason Modal --}}
<div id="reason-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/20 backdrop-blur-sm transition-opacity opacity-0">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden transform scale-95 transition-transform" id="modal-content">

        {{-- Modal Header --}}
        <div class="flex items-center justify-between px-6 py-5 border-b border-border-light bg-[#FDFDFD]">
            <div>
                <h3 id="modal-title" class="text-lg font-serif-header tracking-tight">Add Reason</h3>
                <p id="modal-subtitle" class="text-[11px] text-gray-400 mt-1 font-medium tracking-wide"></p>
            </div>
            <button onclick="closeModal()" class="w-8 h-8 flex items-center justify-center rounded-xl text-gray-400 hover:text-black hover:bg-gray-100 transition-colors active:scale-90">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Modal Body --}}
        <form id="reason-form" method="POST" class="p-6 space-y-5">
            @csrf
            <input type="hidden" name="_method" id="modal-method" value="POST">
            <input type="hidden" name="employee_id" id="modal-emp">
            <input type="hidden" name="upload_history_id" id="modal-upload">
            <input type="hidden" name="date" id="modal-date">

            <div>
                <label class="section-label mb-2 block">Absence Category</label>
                <select name="reason_category" id="modal-reason-category" required
                        class="w-full text-[13px] border border-border-light rounded-xl px-4 py-3 bg-sidebar-gray text-gray-800 focus:outline-none focus:ring-1 focus:ring-black focus:bg-white transition-all shadow-sm">
                    <option value="">Select category...</option>
                    @foreach(['Sick Leave', 'Annual Leave', 'Permission', 'Other'] as $cat)
                        <option value="{{ $cat }}">{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            
            <div>
                <label class="section-label mb-2 block flex items-center justify-between">
                    Details
                    <span class="normal-case tracking-normal text-[10px] text-gray-300">Optional</span>
                </label>
                <textarea name="reason" id="modal-reason" rows="3" placeholder="Additional notes..."
                          class="w-full text-[13px] border border-border-light rounded-xl px-4 py-3 bg-sidebar-gray text-gray-800 focus:outline-none focus:ring-1 focus:ring-black focus:bg-white resize-none transition-all shadow-sm"></textarea>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="closeModal()"
                        class="text-xs font-semibold text-gray-600 hover:text-black bg-sidebar-gray hover:bg-gray-200 px-5 py-2.5 rounded-xl transition-all active:scale-95">
                    Cancel
                </button>
                <button type="submit" id="modal-submit"
                        class="text-xs font-semibold text-white bg-gray-900 hover:bg-black px-5 py-2.5 rounded-xl transition-all active:scale-95 shadow-sm">
                    Save Reason
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openReasonModal(btn, isEdit) {
        const modal = document.getElementById('reason-modal');
        const content = document.getElementById('modal-content');
        
        // Populate inputs
        document.getElementById('modal-emp').value = btn.dataset.emp;
        document.getElementById('modal-upload').value = btn.dataset.upload;
        document.getElementById('modal-date').value = btn.dataset.date;
        
        document.getElementById('modal-title').innerText = isEdit ? 'Edit Reason' : 'Add Reason';
        document.getElementById('modal-subtitle').innerText = 'For ' + btn.dataset.date;
        
        if(isEdit) {
            document.getElementById('modal-method').value = 'PUT';
            document.getElementById('modal-reason-category').value = btn.dataset.reasonCategory;
            document.getElementById('modal-reason').value = btn.dataset.reasonText;
        } else {
            document.getElementById('modal-method').value = 'POST';
            document.getElementById('modal-reason-category').value = '';
            document.getElementById('modal-reason').value = '';
        }

        // Animate in
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            content.classList.remove('scale-95');
        }, 10);
    }

    function closeModal() {
        const modal = document.getElementById('reason-modal');
        const content = document.getElementById('modal-content');
        
        // Animate out
        modal.classList.add('opacity-0');
        content.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 200);
    }
</script>

@php
    $allPrintData = [];
    foreach ($employees as $emp) {
        $empEntries = $byEmployee[$emp->id] ?? collect();
        $printDates = [];
        foreach ($dates as $d) {
            if ($d->isWeekend()) continue;
            $key   = $d->format('Y-m-d');
            $entry = $empEntries[$key] ?? null;
            $rsn   = $reasons[$emp->id . '_' . $key] ?? null;
            $printDates[] = [
                'date'       => $d->format('d M Y'),
                'day'        => $d->format('D'),
                'status'     => $entry?->status ?? 'absent',
                'start_work' => $entry?->start_work ?? null,
                'end_work'   => $entry?->end_work ?? null,
                'category'   => $rsn?->reason_category ?? null,
                'reason'     => $rsn?->reason ?? null,
            ];
        }
        $allPrintData[$emp->id] = [
            'name'       => $emp->name,
            'department' => $emp->department,
            'period'     => $uploadHistory->period_start->format('d M Y') . ' – ' . $uploadHistory->period_end->format('d M Y'),
            'dates'      => $printDates,
        ];
    }
@endphp

<script>
const storeRoute  = "{{ route('attendance.absent-reason.store') }}";
const updateRoute = "{{ url('attendance/absent-reason') }}"; // will append /{id}
const employeePrintData = @json($allPrintData);

function openReasonModal(btn, isEdit) {
        const date = btn.dataset.date;
        const modal = document.getElementById('reason-modal');
        const content = document.getElementById('modal-content'); // used for scaling animation

        // Populate base hidden fields
        document.getElementById('modal-emp').value    = btn.dataset.emp;
        document.getElementById('modal-date').value   = date;
        document.getElementById('modal-upload').value = btn.dataset.upload;
        document.getElementById('modal-subtitle').textContent = date;

        // Handle Edit vs Add states
        if (isEdit) {
            document.getElementById('modal-title').textContent   = 'Edit Absence Reason';
            document.getElementById('modal-submit').textContent  = 'Update Reason';
            document.getElementById('modal-method').value        = 'PUT';
            document.getElementById('modal-reason').value        = btn.dataset.reasonText || '';
            document.getElementById('reason-form').action        = `${updateRoute}/${btn.dataset.reasonId}`;
            document.getElementById('modal-reason-category').value = btn.dataset.reasonCategory || '';
        } else {
            document.getElementById('modal-title').textContent   = 'Add Absence Reason';
            document.getElementById('modal-submit').textContent  = 'Save Reason';
            document.getElementById('modal-method').value        = 'POST';
            document.getElementById('modal-reason').value        = '';
            document.getElementById('reason-form').action        = storeRoute;
            document.getElementById('modal-reason-category').value = '';
        }

        // 1. Display the modal container
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        
        // 2. Trigger the fade/scale animations after a tiny delay
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            if (content) content.classList.remove('scale-95');
        }, 10);
    }

    function closeModal() {
        const modal = document.getElementById('reason-modal');
        const content = document.getElementById('modal-content');

        // 1. Trigger the fade/scale out animations
        modal.classList.add('opacity-0');
        if (content) content.classList.add('scale-95');
        
        // 2. Hide the container after the CSS transition duration completes (200ms)
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }, 200);
    }

    // Close modal when clicking on the backdrop
    document.getElementById('reason-modal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });

function triggerPrint(empId) {
    const data = employeePrintData[empId];
    if (!data) return;

    const rows = data.dates.map(row => {
        const statusLabel = row.status === 'absent'
            ? 'Absent'
            : row.status === 'partial'
                ? 'Partial'
                : 'Present';

        const statusColor = row.status === 'absent'
            ? '#ef4444'
            : row.status === 'partial'
                ? '#d97706'
                : '#16a34a';

        return `
            <tr>
                <td>${row.date} <span style="color:#9ca3af">${row.day}</span></td>
                <td style="color:${statusColor}; font-weight:600">${statusLabel}</td>
                <td style="text-align:center">${row.start_work ?? '—'}</td>
                <td style="text-align:center">${row.end_work ?? '—'}</td>
                <td>${row.category ?? '—'}</td>
                <td>${row.reason ?? '—'}</td>
            </tr>`;
    }).join('');

    const win = window.open('', '_blank');
    win.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Attendance — ${data.name}</title>
            <style>
                * { box-sizing: border-box; margin: 0; padding: 0; }
                body { font-family: sans-serif; padding: 32px; color: #111; background: #fff; }
                .header { margin-bottom: 24px; }
                .header h1 { font-size: 18px; font-weight: 700; color: #1f2937; }
                .header p  { font-size: 12px; color: #6b7280; margin-top: 4px; }
                table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 8px; }
                thead tr { background: #f9fafb; border-bottom: 2px solid #e5e7eb; }
                th { text-align: left; padding: 10px 14px; font-size: 10px;
                     text-transform: uppercase; letter-spacing: .05em; color: #6b7280; }
                td { padding: 9px 14px; border-bottom: 1px solid #f3f4f6; color: #374151; }
                tbody tr:hover { background: #f9fafb; }
                @media print {
                    body { padding: 16px; }
                    thead tr { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>${data.name} &mdash; ${data.department}</h1>
                <p>${data.period}</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Category</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>${rows}</tbody>
            </table>
        </body>
        </html>
    `);
    win.document.close();
    win.focus();
}

</script>

@endsection
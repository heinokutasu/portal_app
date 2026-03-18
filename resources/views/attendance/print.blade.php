<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance — {{ $employee->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <style>
        /* ── Base ── */
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
            background: #fff;
            color: #18181B;
            font-size: 10px;
            line-height: 1.4;
        }
        .font-serif { font-family: 'Playfair Display', serif; }

        /* ── Page wrapper — mirrors A4 proportions on screen ── */
        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0 auto;
            padding: 14mm 14mm 12mm;
            background: #fff;
        }

        /* ── Typography scale (consistent across screen + print) ── */
        .t-xs   { font-size: 7px;  line-height: 1.3; }
        .t-sm   { font-size: 9px;  line-height: 1.4; }
        .t-base { font-size: 10px; line-height: 1.4; }
        .t-lg   { font-size: 12px; line-height: 1.3; }

        /* ── Header ── */
        .report-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            padding-bottom: 8px;
            margin-bottom: 10px;
            border-bottom: 1.5px solid #E4E4E7;
        }

        /* ── Summary bar ── */
        .summary-bar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            border: 1px solid #E4E4E7;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 10px;
        }
        .summary-cell {
            text-align: center;
            padding: 6px 4px;
            border-right: 1px solid #E4E4E7;
        }
        .summary-cell:last-child { border-right: none; }
        .summary-label {
            font-size: 7px; font-weight: 800;
            text-transform: uppercase; letter-spacing: .06em;
            color: #71717A; display: block; margin-bottom: 2px;
        }
        .summary-value {
            font-size: 14px; font-weight: 800; display: block; line-height: 1;
        }

        /* ── Attendance table ── */
        .att-table {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #E4E4E7;
            border-radius: 8px;
            overflow: hidden;
        }
        .att-table thead tr {
            background: #F4F4F5;
        }
        .att-table th {
            font-size: 7px; font-weight: 800;
            text-transform: uppercase; letter-spacing: .07em;
            color: #52525B;
            padding: 5px 6px;
            border-bottom: 1px solid #E4E4E7;
            white-space: nowrap;
        }
        .att-table th:first-child  { padding-left: 10px; }
        .att-table th:last-child   { padding-right: 10px; }

        .att-table td {
            font-size: 9px;
            padding: 4px 6px;
            border-bottom: 1px solid #F4F4F5;
            vertical-align: middle;
            white-space: nowrap;
        }
        .att-table td:first-child  { padding-left: 10px; }
        .att-table td:last-child   { padding-right: 10px; white-space: normal; }
        .att-table tbody tr:last-child td { border-bottom: none; }
        .att-table tbody tr.weekend td   { background: #FAFAFA; }
        .att-table tbody tr:not(.weekend):hover td { background: #FAFAFA; }

        /* ── Status pill ── */
        .pill {
            display: inline-block;
            font-size: 7px; font-weight: 800;
            text-transform: uppercase; letter-spacing: .05em;
            padding: 1px 5px; border-radius: 3px;
        }
        .pill-present  { color: #15803D; background: #F0FDF4; }
        .pill-absent   { color: #B91C1C; background: #FEF2F2; }
        .pill-partial  { color: #B45309; background: #FFFBEB; }
        .pill-off      { color: #A1A1AA; background: #F4F4F5; }

        /* ── Reason tag ── */
        .reason-tag {
            display: inline-block;
            font-size: 7px; font-weight: 800;
            text-transform: uppercase; letter-spacing: .04em;
            background: #F4F4F5; color: #3F3F46;
            padding: 1px 4px; border-radius: 3px;
            margin-right: 3px;
        }

        /* ── Footer ── */
        .report-footer {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            padding-top: 6px;
            border-top: 1px solid #E4E4E7;
        }

        /* ── No-print UI ── */
        .no-print-bar {
            position: fixed; top: 0; left: 0; right: 0;
            background: #fff; border-bottom: 1px solid #E4E4E7;
            display: flex; justify-content: flex-end; gap: 8px;
            padding: 10px 20px; z-index: 50;
        }
        .btn {
            font-size: 11px; font-weight: 700;
            padding: 7px 16px; border-radius: 10px;
            cursor: pointer; border: none; transition: all .15s;
        }
        .btn-ghost { background: #F4F4F5; color: #3F3F46; }
        .btn-ghost:hover { background: #E4E4E7; }
        .btn-dark  { background: #18181B; color: #fff; box-shadow: 0 2px 8px rgba(0,0,0,.12); }
        .btn-dark:hover { background: #000; }
        .btn-dark:active { transform: scale(.97); }

        /* ── Print styles ── */
        @media print {
            @page {
                size: A4 portrait;
                margin: 14mm 14mm 12mm;
            }
            body { font-size: 9px; }
            .no-print-bar { display: none !important; }
            .page { width: 100%; min-height: auto; padding: 0; margin: 0; }
            .att-table thead tr { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .pill, .reason-tag { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .summary-bar { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            tr { page-break-inside: avoid; }
        }
    </style>
</head>
<body>

    {{-- Screen-only toolbar --}}
    <div class="no-print-bar" style="margin-top: 0;">
        <button onclick="window.close()" class="btn btn-ghost">Close</button>
        <button onclick="window.print()" class="btn btn-dark">Print Report</button>
    </div>

    <div class="page" style="margin-top: 48px;">
        {{-- when printing, remove the margin-top --}}
        <script>
            if (window.matchMedia('print').matches) {
                document.querySelector('.page').style.marginTop = '0';
            }
            window.onbeforeprint = () => document.querySelector('.page').style.marginTop = '0';
            window.onafterprint  = () => document.querySelector('.page').style.marginTop = '48px';
        </script>

        {{-- ── Report Header ── --}}
        <div class="report-header">
            <div>
                <h1 class="font-serif" style="font-size:22px; font-weight:700; line-height:1; color:#18181B;">
                    {{ $employee->name }}
                </h1>
                <div style="display:flex; align-items:center; gap:8px; margin-top:4px;">
                    <span class="t-xs" style="font-weight:800; text-transform:uppercase; letter-spacing:.08em; color:#71717A;">
                        {{ $employee->employee_code }}
                    </span>
                    <span style="width:3px;height:3px;background:#D4D4D8;border-radius:50%;display:inline-block;"></span>
                    <span class="t-xs" style="font-weight:800; text-transform:uppercase; letter-spacing:.08em; color:#71717A;">
                        {{ $employee->department }}
                    </span>
                </div>
            </div>
            <div style="text-align:right;">
                <div class="t-xs" style="font-weight:800; text-transform:uppercase; letter-spacing:.08em; color:#A1A1AA;">
                    Report Period
                </div>
                <div class="t-lg" style="font-weight:700; color:#18181B; margin-top:2px;">
                    {{ $uploadHistory->period_start->format('d M') }} — {{ $uploadHistory->period_end->format('d M Y') }}
                </div>
            </div>
        </div>

        {{-- ── Summary Bar ── --}}
        @php
            $presentCount    = $entries->where('status', 'present')->count();
            $absentCount     = $entries->where('status', 'absent')->count();
            $partialCount    = $entries->where('status', 'partial')->count();
            $workingDays     = $dates->filter(fn($d) => !\Carbon\Carbon::parse($d)->isWeekend())->count();
            $attendanceRate  = $workingDays > 0 ? round(($presentCount / $workingDays) * 100) : 0;
            $reasonsAll      = collect($reasons);
            $sickCount       = $reasonsAll->where('reason_category', 'Sick Leave')->count();
            $annualCount     = $reasonsAll->where('reason_category', 'Annual Leave')->count();
            $permissionCount = $reasonsAll->where('reason_category', 'Permission')->count();
            $otherCount      = $reasonsAll->where('reason_category', 'Other')->count();
        @endphp

        <div class="summary-bar">
            <div class="summary-cell">
                <span class="summary-label">Present</span>
                <span class="summary-value" style="color:#15803D;">{{ $presentCount }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Absent</span>
                <span class="summary-value" style="color:#B91C1C;">{{ $absentCount }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Missing</span>
                <span class="summary-value" style="color:#B45309;">{{ $partialCount }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Sick</span>
                <span class="summary-value" style="color:#1D4ED8;">{{ $sickCount }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Leave</span>
                <span class="summary-value" style="color:#7C3AED;">{{ $annualCount }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Permission</span>
                <span class="summary-value" style="color:#C2410C;">{{ $permissionCount }}</span>
            </div>
            <div class="summary-cell">
                <span class="summary-label">Rate</span>
                <span class="summary-value" style="color:#18181B;">{{ $attendanceRate }}%</span>
            </div>
        </div>

        {{-- ── Attendance Table ── --}}
        <table class="att-table">
            <thead>
                <tr>
                    <th style="text-align:left;">Date</th>
                    <th style="text-align:center;">Status</th>
                    <th style="text-align:center;">In</th>
                    <th style="text-align:center;">Out</th>
                    <th style="text-align:center;">Raw</th>
                    <th style="text-align:center; color:#A1A1AA;">Break</th>
                    <th style="text-align:center; color:#18181B;">Net</th>
                    <th style="text-align:left;">Remarks</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($dates as $date)
                    @php
                        $d         = \Carbon\Carbon::parse($date);
                        $entry     = $entries[$d->format('Y-m-d')] ?? null;
                        $reason    = $reasons[$d->format('Y-m-d')] ?? null;
                        $status    = $entry?->status ?? 'absent';
                        $isWeekend = $d->isWeekend();

                        $workH = '—'; $breakH = '—'; $totalH = '—';
                        if ($entry?->start_work && $entry?->end_work) {
                            $start     = \Carbon\Carbon::parse($entry->start_work);
                            $end       = \Carbon\Carbon::parse($entry->end_work);
                            if ($end->lessThan($start)) {
                                $end->addDay();
                            }
                            $rawMins   = $start->diffInMinutes($end);
                            $breakMins = $entry->break_minutes ?? 60;
                            $workH     = floor($rawMins/60).'h '.($rawMins%60).'m';
                            $breakH    = $breakMins.'m';
                            $totalMins = max(0, $rawMins - $breakMins);
                            $totalH    = floor($totalMins/60).'h '.($totalMins%60).'m';
                        }
                    @endphp
                    <tr class="{{ $isWeekend ? 'weekend' : '' }}">
                        {{-- Date --}}
                        <td>
                            <span style="font-weight:700; color:{{ $isWeekend ? '#A1A1AA' : '#18181B' }};">
                                {{ $d->format('d/m') }}
                            </span>
                            <span class="t-xs" style="font-weight:800; text-transform:uppercase; color:#A1A1AA; margin-left:3px;">
                                {{ $d->format('D') }}
                            </span>
                        </td>

                        {{-- Status --}}
                        <td style="text-align:center;">
                            @if($isWeekend && $status === 'absent')
                                <span class="pill pill-off">Off</span>
                            @elseif($status === 'present')
                                <span class="pill pill-present">Present</span>
                            @elseif($status === 'absent')
                                <span class="pill pill-absent">Absent</span>
                            @else
                                <span class="pill pill-partial">Missing</span>
                            @endif
                        </td>

                        {{-- Times --}}
                        <td style="text-align:center; color:#3F3F46; font-weight:600;">{{ $entry?->start_work ?? '—' }}</td>
                        <td style="text-align:center; color:#3F3F46; font-weight:600;">{{ $entry?->end_work ?? '—' }}</td>

                        {{-- Hours --}}
                        <td style="text-align:center; color:#71717A;">{{ $workH }}</td>
                        <td style="text-align:center; color:#A1A1AA; font-style:italic;">{{ $breakH }}</td>
                        <td style="text-align:center; font-weight:800; color:#18181B;">{{ $totalH }}</td>

                        {{-- Remarks --}}
                        <td>
                            @if($reason)
                                <span class="reason-tag">{{ $reason->reason_category }}</span>
                                <span class="t-xs" style="color:#71717A; font-style:italic;">{{ $reason->reason }}</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- ── Footer ── --}}
        <div class="report-footer">
            <div class="t-xs" style="font-weight:800; text-transform:uppercase; letter-spacing:.07em; color:#A1A1AA; display:flex; gap:12px;">
                <span>Printed By: {{ auth()->user()->name ?? 'System' }}</span>
                <span>·</span>
                <span>ID: {{ now()->format('YmdHi') }}</span>
            </div>
            <div class="t-xs" style="font-weight:800; text-transform:uppercase; letter-spacing:.07em; color:#A1A1AA;">
                Generated {{ now()->format('d M Y · H:i') }}
            </div>
        </div>

    </div>
</body>
</html>
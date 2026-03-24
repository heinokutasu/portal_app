<?php

namespace App\Http\Controllers;

use App\Models\{Employee, AttendanceEntry, UploadHistory};
use App\Services\AttendanceParserService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function __construct(
        private AttendanceParserService $parser
    ) {}

    /** GET / — upload form + history list */
    public function index()
    {
        $uploads = UploadHistory::latest()->get();
        return view('attendance.index', compact('uploads'));
    }

    /** POST /upload — handle file upload */
    public function upload(Request $request)
    {
        $request->validate([
            'attendance_file' => [
                'required', 'file',
                'mimes:xls,xlsx,xlt',
                'max:10240',
            ],
        ]);

        $file   = $request->file('attendance_file');
        $stored = $file->store('attendance_pending', 'local');

        try {
            $fullPath = Storage::disk('local')->path($stored);
            $parsed   = $this->parser->parse($fullPath);
        } catch (\InvalidArgumentException $e) {
            Storage::disk('local')->delete($stored);
            return back()->withErrors(['attendance_file' => $e->getMessage()]);
        } catch (\Exception $e) {
            Storage::disk('local')->delete($stored);
            return back()->withErrors([
                'attendance_file' => 'Could not read the file. Please make sure it is a valid .xls or .xlsx attendance export.',
            ]);
        }

        $duplicates = $this->findDuplicates($parsed);

        if ($duplicates['count'] > 0) {
            // Clean up any previously pending file before storing a new one
            $this->clearPendingUpload();

            session([
                'pending_upload' => [
                    'stored_path'       => $stored,
                    'original_filename' => $file->getClientOriginalName(),
                    'parsed'            => $parsed,
                ],
            ]);

            return redirect()->route('attendance.upload.confirm')
                ->with('duplicate_info', [
                    'count'     => $duplicates['count'],
                    'employees' => $duplicates['employees'],
                ]);
        }

        // No duplicates — delete temp file immediately after parsing
        $uploadId = $this->persistUpload($parsed, $file->getClientOriginalName(), replace: false);
        Storage::disk('local')->delete($stored);

        return redirect()->route('attendance.show', $uploadId)
            ->with('success', 'File uploaded and parsed successfully!');
    }

    /** GET /upload/confirm — show duplicate confirmation page */
    public function confirmView()
    {
        if (!session()->has('pending_upload')) {
            return redirect()->route('attendance.index')
                ->with('error', 'No pending upload found. Please upload again.');
        }

        $duplicateInfo = session('duplicate_info');

        return view('attendance.confirm', compact('duplicateInfo'));
    }

    private function clearPendingUpload(): void
    {
        $pending = session('pending_upload');
        if ($pending && !empty($pending['stored_path'])) {
            Storage::disk('local')->delete($pending['stored_path']);
        }
        session()->forget(['pending_upload', 'duplicate_info']);
    }

    /** POST /upload/confirm — user confirmed: replace duplicates */
    public function confirmUpload(Request $request)
    {
        $request->validate([
            'action' => 'required|in:replace,cancel',
        ]);

        $pending = session('pending_upload');

        if (!$pending) {
            return redirect()->route('attendance.index')
                ->with('error', 'Session expired. Please upload the file again.');
        }

        if ($request->action === 'cancel') {
            $this->clearPendingUpload();
            return redirect()->route('attendance.index')
                ->with('info', 'Upload cancelled. No changes were made.');
        }

        $uploadId = $this->persistUpload(
            $pending['parsed'],
            $pending['original_filename'],
            replace: true
        );

        $this->clearPendingUpload(); // always cleans file + session

        return redirect()->route('attendance.show', $uploadId)
            ->with('success', 'Duplicate entries replaced and file uploaded successfully!');
    }

    /**
     * Core logic: persist parsed data to DB.
     * If $replace is true, delete existing entries for matching employee+date pairs first.
     */
    private function persistUpload(array $parsed, string $originalFilename, bool $replace): int
    {
        $uploadId = null;

        DB::transaction(function () use ($parsed, $originalFilename, $replace, &$uploadId) {

            // 1. Upsert employees
            $employeeMap = [];
            foreach ($parsed['employees'] as $emp) {
                $employee = Employee::updateOrCreate(
                    ['employee_code' => $emp['employee_code']],
                    [
                        'card_no'    => $emp['card_no'],
                        'name'       => $emp['name'],
                        'department' => $emp['department'],
                    ]
                );
                $employeeMap[$emp['employee_code']] = $employee->id;
            }

            // 2. If replacing, delete existing entries for each employee+date pair
            if ($replace) {
                foreach ($parsed['entries'] as $entry) {
                    $empId = $employeeMap[$entry['employee_code']] ?? null;
                    if (!$empId) continue;

                    AttendanceEntry::where('employee_id', $empId)
                        ->whereDate('date', $entry['date'])
                        ->delete();
                }
            }

            // 3. Create upload history record
            $upload = UploadHistory::create([
                'original_filename' => $originalFilename,
                'period_start'      => $parsed['dates'][0],
                'period_end'        => end($parsed['dates']),
                'total_employees'   => count($parsed['employees']),
                'total_present'     => $parsed['stats']['present'],
                'total_absent'      => $parsed['stats']['absent'],
                'total_partial'     => $parsed['stats']['partial'],
            ]);

            // 4. Bulk insert attendance entries
            $insertData = [];
            $now = now();
            foreach ($parsed['entries'] as $entry) {
                $empId = $employeeMap[$entry['employee_code']] ?? null;
                if (!$empId) continue;

                $insertData[] = [
                    'upload_history_id' => $upload->id,
                    'employee_id'       => $empId,
                    'date'              => $entry['date'],
                    'start_work'        => $entry['start_work'],
                    'end_work'          => $entry['end_work'],
                    'status'            => $entry['status'],
                    'created_at'        => $now,
                    'updated_at'        => $now,
                ];
            }

            foreach (array_chunk($insertData, 100) as $chunk) {
                AttendanceEntry::insert($chunk);
            }

            $uploadId = $upload->id;
        });

        return $uploadId;
    }

    /**
     * Check how many employee+date pairs from the parsed data already exist in DB.
     * Returns count and a human-readable list of affected employees.
     */
    private function findDuplicates(array $parsed): array
    {
        // Build a map: employee_code → [dates]
        $codeToDate = [];
        foreach ($parsed['entries'] as $entry) {
            $codeToDate[$entry['employee_code']][] = $entry['date'];
        }

        // Fetch employee IDs for the codes in this upload
        $employeeCodes = array_keys($codeToDate);
        $employees = Employee::whereIn('employee_code', $employeeCodes)
            ->get()
            ->keyBy('employee_code');

        $duplicateCount     = 0;
        $affectedEmployees  = [];

        foreach ($codeToDate as $code => $dates) {
            $employee = $employees->get($code);
            if (!$employee) continue; // New employee, can't be a duplicate

            $existing = AttendanceEntry::where('employee_id', $employee->id)
                ->whereIn('date', $dates)
                ->count();

            if ($existing > 0) {
                $duplicateCount += $existing;
                $affectedEmployees[] = "{$employee->name} ({$existing} date(s))";
            }
        }

        return [
            'count'     => $duplicateCount,
            'employees' => $affectedEmployees,
        ];
    }

    /** GET /report/{id} — show attendance report */
    public function show(Request $request, UploadHistory $uploadHistory)
    {
        $filters = $request->validate([
            'employee_id' => 'nullable|exists:employees,id',
            'from'        => 'nullable|date',
            'to'          => 'nullable|date|after_or_equal:from',
        ]);

        $query = AttendanceEntry::with('employee')
            ->where('upload_history_id', $uploadHistory->id);

        if (!empty($filters['employee_id'])) {
            $query->where('employee_id', $filters['employee_id']);
        }
        if (!empty($filters['from'])) {
            $query->whereDate('date', '>=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $query->whereDate('date', '<=', $filters['to']);
        }

        $entries = $query->orderBy('date')->get();
        $dates   = $entries->pluck('date')->unique()->sort()->values();

        $byEmployee = $entries->groupBy('employee_id')
            ->map(fn($e) => $e->keyBy(fn($r) => $r->date->format('Y-m-d')));

        $employees = Employee::whereIn('id', $byEmployee->keys())->get();

        // Fetch reasons by employee + date — NOT by upload_history_id
        // This preserves reason history across replacements
        $reasons = \App\Models\AbsentReason::whereIn('employee_id', $byEmployee->keys())
            ->whereIn('date', $dates)
            ->get()
            ->keyBy(fn($r) => $r->employee_id . '_' . $r->date->format('Y-m-d'));

        $allEmployees = Employee::whereIn('id',
            AttendanceEntry::where('upload_history_id', $uploadHistory->id)
                ->pluck('employee_id')
        )->orderBy('name')->get();

        return view('attendance.show', compact(
            'uploadHistory', 'employees', 'dates',
            'byEmployee', 'reasons', 'allEmployees', 'filters'
        ));
    }

    /** DELETE /upload/{id} */
    public function destroy(UploadHistory $uploadHistory)
    {
        $uploadHistory->delete();
        return back()->with('success', 'Upload deleted.');
    }

    /** PRINT Result */
    public function printEmployee(UploadHistory $uploadHistory, Employee $employee)
    {
        $entries = AttendanceEntry::where('upload_history_id', $uploadHistory->id)
            ->where('employee_id', $employee->id)
            ->orderBy('date')
            ->get()
            ->keyBy(fn($e) => $e->date->format('Y-m-d'));

        $dates = AttendanceEntry::where('upload_history_id', $uploadHistory->id)
            ->where('employee_id', $employee->id)
            ->pluck('date')
            ->sort()
            ->values();

        $reasons = \App\Models\AbsentReason::where('employee_id', $employee->id)
            ->whereIn('date', $dates)
            ->get()
            ->keyBy(fn($r) => $r->date->format('Y-m-d'));

        return view('attendance.print', compact(
            'uploadHistory', 'employee', 'dates', 'entries', 'reasons'
        ));
    }
}
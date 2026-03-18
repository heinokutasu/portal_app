<?php

namespace App\Services;

use PhpOffice\PhpSpreadsheet\IOFactory;
use Carbon\Carbon;

class AttendanceParserService
{
    /**
     * Parse an XLS/CSV attendance file.
     * Returns array with 'dates', 'employees', 'entries', 'stats'.
     */
    public function parse(string $filePath): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows  = $sheet->toArray(null, true, true, false);

        if (empty($rows)) {
            throw new \InvalidArgumentException('The file is empty.');
        }

        $firstCell = trim((string) ($rows[0][0] ?? ''));

        if ($firstCell === 'Emp No.') {
            return $this->parseFlatFormat($rows);
        }

        // Validate matrix format before attempting to parse
        $headerRow = $rows[3] ?? [];
        $hasDateColumns = false;
        for ($col = 4; $col < count($headerRow); $col++) {
            try {
                Carbon::parse($headerRow[$col]);
                $hasDateColumns = true;
                break;
            } catch (\Exception $e) {}
        }

        if (!$hasDateColumns) {
            throw new \InvalidArgumentException(
                'Unrecognized file format. Please upload a valid attendance machine export.'
            );
        }

        $result = $this->parseMatrixFormat($rows);

        if (empty($result['employees']) || empty($result['entries'])) {
            throw new \InvalidArgumentException(
                'No attendance data found. The file may be in the wrong format or empty.'
            );
        }

        return $result;
    }

    /**
     * Parses the new Flat/Tabular format (Emp No., AC-No., Name, Date, Clock In, Clock Out)
     */
    private function parseFlatFormat(array $rows): array
    {
        $employeeMap = [];
        $dateMap = [];
        $entries = [];
        $stats = ['present' => 0, 'absent' => 0, 'partial' => 0];

        // Row 0 is the header, start processing from Row 1
        for ($rowIdx = 1; $rowIdx < count($rows); $rowIdx++) {
            $row = $rows[$rowIdx];
            
            // Stop/skip if employee code column is empty
            if (empty($row[0])) continue;

            $empCode = trim((string) $row[0]);
            $cardNo  = trim((string) ($row[1] ?? ''));
            $name    = trim((string) ($row[3] ?? '')); // Index 3 is 'Name'
            $rawDate = trim((string) ($row[5] ?? '')); // Index 5 is 'Date'
            
            // Register employee uniquely
            if (!isset($employeeMap[$empCode])) {
                $employeeMap[$empCode] = [
                    'employee_code' => $empCode,
                    'card_no'       => $cardNo ?: null,
                    'name'          => $name,
                    'department'    => '', // Not provided in this format
                ];
            }

            // Parse Date (Format from sample: DD/MM/YYYY)
            $parsedDate = null;
            if ($rawDate) {
                try {
                    // Try parsing DD/MM/YYYY format explicitly
                    $parsedDate = Carbon::createFromFormat('d/m/Y', $rawDate)->format('Y-m-d');
                    $dateMap[$parsedDate] = true;
                } catch (\Exception $e) {
                    continue; // Skip rows with invalid dates
                }
            }

            if (!$parsedDate) continue;

            // Extract Clock In (Index 9) and Clock Out (Index 10)
            $clockInRaw  = trim((string) ($row[9] ?? ''));
            $clockOutRaw = trim((string) ($row[10] ?? ''));

            $validate = fn($t) => $t && preg_match('/^\d{2}:\d{2}$/', $t) ? $t : null;
            $sw = $validate($clockInRaw);
            $ew = $validate($clockOutRaw);

            $status = $this->determineStatus($sw, $ew);
            $stats[$status]++;

            $entries[] = [
                'employee_code' => $empCode,
                'date'          => $parsedDate,
                'start_work'    => $sw,
                'end_work'      => $ew,
                'status'        => $status,
            ];
        }

        // Sort dates to maintain order
        $dates = array_keys($dateMap);
        sort($dates);

        if (empty($employeeMap) || empty($entries)) {
            throw new \InvalidArgumentException(
                'No attendance data found. The file may be in the wrong format or empty.'
            );
        }

        return [
            'dates'     => array_values($dates),
            'employees' => array_values($employeeMap),
            'entries'   => $entries,
            'stats'     => $stats,
        ];
    }

    /**
     * Parses the original Matrix format (Dates on top row)
     */
    private function parseMatrixFormat(array $rows): array
    {
        // Row index 3 (0-based) = header row with dates
        $headerRow = $rows[3] ?? [];

        // Extract dates from columns 4 onwards
        $dates = [];
        for ($col = 4; $col < count($headerRow); $col++) {
            $raw = $headerRow[$col] ?? null;
            if ($raw) {
                try {
                    $dates[$col] = Carbon::parse($raw)->format('Y-m-d');
                } catch (\Exception $e) {
                    // Skip unparseable columns
                }
            }
        }

        $employees = [];
        $entries   = [];
        $stats     = ['present' => 0, 'absent' => 0, 'partial' => 0];

        // Employee rows start at index 5 (0-based)
        for ($rowIdx = 5; $rowIdx < count($rows); $rowIdx++) {
            $row = $rows[$rowIdx];

            // Stop if employee code column is empty
            if (empty($row[0])) continue;

            $empCode = trim((string) $row[0]);
            $cardNo  = trim((string) ($row[1] ?? ''));
            $name    = trim((string) ($row[2] ?? ''));
            $dept    = trim((string) ($row[3] ?? ''));

            $employees[] = [
                'employee_code' => $empCode,
                'card_no'       => $cardNo ?: null,
                'name'          => $name,
                'department'    => $dept,
            ];

            // Parse each date column
            foreach ($dates as $col => $date) {
                $cellRaw = (string) ($row[$col] ?? '');

                // Cell may have multiple lines — only take the first
                $firstLine = trim(strtok($cellRaw, "\n"));

                [$sw, $ew] = $this->parseTimes($firstLine);

                $status = $this->determineStatus($sw, $ew);
                $stats[$status]++;

                $entries[] = [
                    'employee_code' => $empCode,
                    'date'          => $date,
                    'start_work'    => $sw,
                    'end_work'      => $ew,
                    'status'        => $status,
                ];
            }
        }

        return [
            'dates'     => array_values($dates),
            'employees' => $employees,
            'entries'   => $entries,
            'stats'     => $stats,
        ];
    }

    /**
     * Parse "HH:MM HH:MM" format.
     * Returns [start_work|null, end_work|null]
     */
    private function parseTimes(string $cell): array
    {
        // Strip empty placeholder
        $cell = str_replace('--:--', '', $cell);
        $parts = array_values(array_filter(explode(' ', trim($cell))));

        $sw = $parts[0] ?? null;
        $ew = $parts[1] ?? null;

        // Validate HH:MM format
        $validate = fn($t) => $t && preg_match('/^\d{2}:\d{2}$/', $t) ? $t : null;

        return [$validate($sw), $validate($ew)];
    }

    private function determineStatus(?string $sw, ?string $ew): string
    {
        if ($sw && $ew) return 'present';
        if ($sw || $ew) return 'partial';
        return 'absent';
    }
}
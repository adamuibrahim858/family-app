<?php

namespace App\Services;

use App\Models\Person;
use App\Models\Marriage;
use App\Models\Child;
use App\Models\Event;
use App\Models\ActivityLog;
use Illuminate\Support\Collection;

class ReportService
{
    public function generateReportData(string $reportType, array $filters = []): array
    {
        return match ($reportType) {
            'persons' => [
                'title' => 'Persons & Lineage Report',
                'columns' => ['ID', 'Full Name', 'Gender', 'Status', 'Date of Birth', 'Occupation', 'Village', 'State'],
                'data' => Person::all()->map(fn($p) => [
                    'ID' => $p->id,
                    'Full Name' => $p->full_name,
                    'Gender' => ucfirst($p->gender),
                    'Status' => ucfirst($p->status),
                    'Date of Birth' => $p->date_of_birth ? $p->date_of_birth->format('Y-m-d') : 'N/A',
                    'Occupation' => $p->occupation ?? 'N/A',
                    'Village' => $p->village ?? 'N/A',
                    'State' => $p->state ?? 'N/A',
                ]),
            ],
            'marriages' => [
                'title' => 'Marriages & Union Report',
                'columns' => ['ID', 'Husband', 'Wife', 'Type', 'Status', 'Marriage Date', 'Place'],
                'data' => Marriage::with(['husband.person', 'wife.person'])->get()->map(fn($m) => [
                    'ID' => $m->id,
                    'Husband' => $m->husband?->person?->full_name ?? 'N/A',
                    'Wife' => $m->wife?->person?->full_name ?? 'N/A',
                    'Type' => ucfirst($m->marriage_type),
                    'Status' => str_replace('_', ' ', ucfirst($m->status)),
                    'Marriage Date' => $m->marriage_date ? $m->marriage_date->format('Y-m-d') : 'N/A',
                    'Place' => $m->marriage_place ?? 'N/A',
                ]),
            ],
            'births' => [
                'title' => 'Birth Statistics Report',
                'columns' => ['ID', 'Full Name', 'Date of Birth', 'Father', 'Mother', 'Place of Birth'],
                'data' => Person::whereNotNull('date_of_birth')->with(['father', 'mother'])->get()->map(fn($p) => [
                    'ID' => $p->id,
                    'Full Name' => $p->full_name,
                    'Date of Birth' => $p->date_of_birth->format('Y-m-d'),
                    'Father' => $p->father?->full_name ?? 'N/A',
                    'Mother' => $p->mother?->full_name ?? 'N/A',
                    'Place of Birth' => $p->place_of_birth ?? 'N/A',
                ]),
            ],
            'deaths' => [
                'title' => 'Deceased Members Report',
                'columns' => ['ID', 'Full Name', 'Date of Birth', 'Date of Death', 'Age at Death'],
                'data' => Person::where('status', 'dead')->get()->map(fn($p) => [
                    'ID' => $p->id,
                    'Full Name' => $p->full_name,
                    'Date of Birth' => $p->date_of_birth ? $p->date_of_birth->format('Y-m-d') : 'N/A',
                    'Date of Death' => $p->date_of_death ? $p->date_of_death->format('Y-m-d') : 'N/A',
                    'Age at Death' => $p->age ?? 'N/A',
                ]),
            ],
            'events' => [
                'title' => 'Events & Attendance Report',
                'columns' => ['ID', 'Title', 'Type', 'Status', 'Start Date', 'Location'],
                'data' => Event::all()->map(fn($e) => [
                    'ID' => $e->id,
                    'Title' => $e->title,
                    'Type' => ucfirst($e->type),
                    'Status' => ucfirst($e->status),
                    'Start Date' => $e->starts_at ? $e->starts_at->format('Y-m-d H:i') : 'N/A',
                    'Location' => $e->location ?? 'N/A',
                ]),
            ],
            default => [
                'title' => 'System Audit Report',
                'columns' => ['ID', 'User ID', 'Action', 'Subject Type', 'IP Address', 'Timestamp'],
                'data' => ActivityLog::latest()->take(100)->get()->map(fn($a) => [
                    'ID' => $a->id,
                    'User ID' => $a->user_id ?? 'System',
                    'Action' => $a->action,
                    'Subject Type' => class_basename($a->subject_type),
                    'IP Address' => $a->ip_address ?? 'N/A',
                    'Timestamp' => $a->created_at->format('Y-m-d H:i:s'),
                ]),
            ],
        };
    }

    public function exportCsv(array $report): string
    {
        $output = implode(',', $report['columns']) . "\n";
        foreach ($report['data'] as $row) {
            $escapedRow = array_map(function ($value) {
                return '"' . str_replace('"', '""', (string)$value) . '"';
            }, array_values($row));
            $output .= implode(',', $escapedRow) . "\n";
        }
        return $output;
    }
}

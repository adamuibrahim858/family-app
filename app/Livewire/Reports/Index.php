<?php

namespace App\Livewire\Reports;

use Livewire\Component;
use App\Services\ReportService;

class Index extends Component
{
    public string $selectedReport = 'persons';
    public array $reportData = [];
    public bool $loaded = false;

    public function generateReport(ReportService $service): void
    {
        $this->reportData = $service->generateReportData($this->selectedReport);
        $this->loaded = true;
    }

    public function exportCsv(ReportService $service)
    {
        if (empty($this->reportData)) {
            $this->reportData = $service->generateReportData($this->selectedReport);
        }

        $csvContent = $service->exportCsv($this->reportData);

        return response()->streamDownload(function () use ($csvContent) {
            echo $csvContent;
        }, $this->selectedReport . '-report-' . date('Y-m-d') . '.csv', ['Content-Type' => 'text/csv']);
    }

    public function render()
    {
        return view('livewire.reports.index')
            ->layout('components.layouts.app', ['title' => 'Reports & Exports']);
    }
}

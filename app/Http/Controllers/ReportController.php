<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService,
    ) {
    }

    public function index(): View
    {
        abort_unless(auth()->user()->can('reports.view'), 403);

        $reportTypes = $this->reportTypes();

        return view('reports.index', compact('reportTypes'));
    }

    public function show(Request $request, string $type): View
    {
        abort_unless(auth()->user()->can('reports.view'), 403);

        $reportTypes = $this->reportTypes();
        abort_unless(isset($reportTypes[$type]), 404);

        $filters = $request->only(['status', 'source', 'stage', 'owner_id', 'assigned_to', 'priority', 'organizer_id', 'date_from', 'date_to']);
        $data = $this->getReportData($type, $filters);

        return view('reports.show', [
            'type' => $type,
            'title' => $reportTypes[$type],
            'data' => $data,
            'filters' => $filters,
        ]);
    }

    public function export(Request $request, string $type, string $format): Response|StreamedResponse
    {
        abort_unless(auth()->user()->can('reports.export'), 403);

        $reportTypes = $this->reportTypes();
        abort_unless(isset($reportTypes[$type]), 404);

        $filters = $request->only(['status', 'source', 'stage', 'owner_id', 'assigned_to', 'priority', 'organizer_id', 'date_from', 'date_to']);
        $data = $this->getReportData($type, $filters);
        $title = $reportTypes[$type];
        $filename = str_replace(' ', '_', strtolower($title)).'_'.now()->format('Y-m-d');

        return match ($format) {
            'pdf' => $this->exportPdf($title, $data, $filename),
            'excel' => $this->exportExcel($data, $filename),
            'csv' => $this->exportCsv($data, $filename),
            default => abort(404),
        };
    }

    /**
     * @return array<string, string>
     */
    protected function reportTypes(): array
    {
        return [
            'customers' => 'Customer Report',
            'leads' => 'Lead Report',
            'sales' => 'Sales Report',
            'tasks' => 'Task Report',
            'meetings' => 'Meeting Report',
            'revenue' => 'Revenue Report',
            'performance' => 'Performance Report',
        ];
    }

    protected function getReportData(string $type, array $filters): Collection
    {
        return match ($type) {
            'customers' => $this->reportService->customerReport($filters),
            'leads' => $this->reportService->leadReport($filters),
            'sales' => $this->reportService->salesReport($filters),
            'tasks' => $this->reportService->taskReport($filters),
            'meetings' => $this->reportService->meetingReport($filters),
            'revenue' => $this->reportService->revenueReport($filters),
            'performance' => $this->reportService->performanceReport($filters),
            default => collect(),
        };
    }

    protected function exportPdf(string $title, Collection $data, string $filename): Response
    {
        $pdf = Pdf::loadView('reports.exports.pdf', [
            'title' => $title,
            'data' => $data,
            'generatedAt' => now()->format('Y-m-d H:i'),
        ]);

        return $pdf->download("{$filename}.pdf");
    }

    protected function exportExcel(Collection $data, string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $rows = $data->map(fn ($item) => (array) $item->toArray());

        return Excel::download(
            new class($rows) implements \Maatwebsite\Excel\Concerns\FromCollection, \Maatwebsite\Excel\Concerns\WithHeadings
            {
                public function __construct(protected Collection $rows) {}

                public function collection(): Collection
                {
                    return $this->rows;
                }

                public function headings(): array
                {
                    $first = $this->rows->first();

                    return $first ? array_keys($first) : [];
                }
            },
            "{$filename}.xlsx"
        );
    }

    protected function exportCsv(Collection $data, string $filename): StreamedResponse
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ];

        return response()->stream(function () use ($data): void {
            $handle = fopen('php://output', 'w');
            $first = true;

            foreach ($data as $row) {
                $array = (array) $row->toArray();

                if ($first) {
                    fputcsv($handle, array_keys($array));
                    $first = false;
                }

                fputcsv($handle, array_values($array));
            }

            fclose($handle);
        }, 200, $headers);
    }
}

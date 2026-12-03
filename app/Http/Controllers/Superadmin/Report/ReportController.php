<?php

namespace App\Http\Controllers\Superadmin\Report;

use App\Http\Controllers\Controller;
use App\Services\Analytics\PageViewReport;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $r, PageViewReport $report)
    {
        $period = $r->validate([
            'period' => 'nullable|in:' . implode(',', array_keys(config('analytics.periods')))
        ])['period'] ?? 'week';

        return view('superadmin.report.index', ['period' => $period, 'data' => $report->build($period)]);
    }

    public function export(Request $r, PageViewReport $report)
    {
        $period = $r->validate([
            'period' => 'required|in:' . implode(',', array_keys(config('analytics.periods')))
        ])['period'];

        $data = $report->build($period);

        return response()->streamDownload(function () use ($data) {
            $o = fopen('php://output', 'w');
            fputcsv($o, ['Menu', 'Submenu', 'Path', 'Views', 'Unique Visitors', 'Rata2 Durasi (dtk)', 'Quick Exit %']);
            foreach ($data['top'] as $r) {
                fputcsv($o, [$r->menu, $r->submenu, $r->path, $r->views, $r->visitors, $r->avg_duration, $r->quick_exit]);
            }
            fclose($o);
        }, "report-$period-" . now()->format('Ymd') . '.csv', ['Content-Type' => 'text/csv']);
    }
}

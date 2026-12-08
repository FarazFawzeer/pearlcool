<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Document;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $monthStart = now()->startOfMonth();
        $chartStart = $monthStart->copy()->subMonths(5);

        // Invoice totals for the last 6 months (grouped in PHP so it works on MySQL and SQLite)
        $byMonth = Document::ofType('invoice')
            ->where('issue_date', '>=', $chartStart)
            ->get(['issue_date', 'total'])
            ->groupBy(fn ($d) => $d->issue_date->format('Y-m'))
            ->map(fn ($g) => ['total' => (float) $g->sum('total'), 'count' => $g->count()]);

        $months = [];
        for ($m = $chartStart->copy(); $m <= $monthStart; $m->addMonth()) {
            $key = $m->format('Y-m');
            $months[] = [
                'label' => $m->format('M'),
                'name' => $m->format('F'),
                'total' => $byMonth[$key]['total'] ?? 0,
                'count' => $byMonth[$key]['count'] ?? 0,
            ];
        }

        $current = end($months);
        $previous = $months[count($months) - 2];
        $change = $previous['total'] > 0
            ? round(($current['total'] - $previous['total']) / $previous['total'] * 100)
            : null;

        $stats = [
            'month_total' => $current['total'],
            'month_count' => $current['count'],
            'prev_name' => $previous['name'],
            'change' => $change,
            'quotations' => Document::ofType('quotation')->where('issue_date', '>=', $monthStart)->count(),
            'warranties' => Document::ofType('warranty')->count(),
            'average' => $current['count'] ? $current['total'] / $current['count'] : 0,
            'customers' => Customer::count(),
            'year_total' => Document::ofType('invoice')->whereYear('issue_date', now()->year)->sum('total'),
        ];

        $chartMax = max(array_column($months, 'total')) ?: 1;
        $recent = Document::latest('issue_date')->latest('id')->limit(6)->get();

        return view('dashboard', compact('stats', 'months', 'chartMax', 'recent'));
    }
}

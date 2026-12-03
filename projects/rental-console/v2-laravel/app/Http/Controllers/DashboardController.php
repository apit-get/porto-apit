<?php
// Summary cards plus rolling 30-day rental metrics and inventory/rental-state aggregates.
namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'units' => DB::table('console_units')->where('availability_status', '<>', 'inactive')->count(),
            'available' => DB::table('console_units')->where('availability_status', 'available')->count(),
            'active' => DB::table('rentals')->whereIn('rental_status', ['active', 'overdue'])->count(),
            'customers' => DB::table('customers')->count(),
        ];

        $statuses = DB::table('rentals')
            ->select('rental_status', DB::raw('COUNT(*) as total'))
            ->groupBy('rental_status')->pluck('total', 'rental_status');
        $dynamicOverdue = DB::table('rentals')->where('rental_status', 'active')->where('due_at', '<', now())->count();
        if ($dynamicOverdue > 0) {
            $statuses['active'] = max(0, (int) ($statuses['active'] ?? 0) - $dynamicOverdue);
            $statuses['overdue'] = (int) ($statuses['overdue'] ?? 0) + $dynamicOverdue;
        }

        $conditionCounts = DB::table('console_units')
            ->select('condition_status', DB::raw('COUNT(*) as total'))
            ->groupBy('condition_status')->pluck('total', 'condition_status');

        $from = now()->subDays(29)->startOfDay();
        $to = now()->endOfDay();
        $dailyRows = DB::table('rentals')
            ->selectRaw('DATE(created_at) as day, COUNT(*) as rental_count, SUM(grand_total) as gross_total')
            ->whereBetween('created_at', [$from, $to])
            ->groupByRaw('DATE(created_at)')
            ->get()->keyBy('day');

        $chartLabels = [];
        $dailyCounts = [];
        $dailyRevenue = [];
        for ($offset = 29; $offset >= 0; $offset--) {
            $date = now()->subDays($offset);
            $key = $date->toDateString();
            $chartLabels[] = $date->format('d M');
            $dailyCounts[] = (int) ($dailyRows[$key]->rental_count ?? 0);
            $dailyRevenue[] = (float) ($dailyRows[$key]->gross_total ?? 0);
        }
        $stats['month_rentals'] = array_sum($dailyCounts);
        $stats['month_revenue'] = array_sum($dailyRevenue);
        $statusChartKeys = $statuses->keys()->values()->all();
        $statusChartValues = $statuses->values()->map(fn ($value) => (int) $value)->values()->all();
        $conditionChartKeys = $conditionCounts->keys()->values()->all();
        $conditionChartValues = $conditionCounts->values()->map(fn ($value) => (int) $value)->values()->all();

        $recent = DB::table('rentals as r')->join('customers as c', 'c.id', '=', 'r.customer_id')
            ->orderByDesc('r.id')->limit(8)
            ->get(['r.id', 'r.rental_code', 'r.rental_status', 'r.grand_total', 'c.full_name']);

        return view('dashboard', compact(
            'stats', 'statuses', 'conditionCounts', 'chartLabels', 'dailyCounts', 'dailyRevenue', 'statusChartKeys', 'statusChartValues', 'conditionChartKeys', 'conditionChartValues', 'recent'
        ));
    }
}

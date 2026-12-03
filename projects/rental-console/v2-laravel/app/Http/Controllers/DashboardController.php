<?php
// Dashboard aggregates transaction activity over the selected date range and current inventory state.
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $periodOptions = [7 => '7 hari', 14 => '14 hari', 30 => '30 hari', 90 => '3 bulan', 180 => '6 bulan', 365 => '1 tahun'];
        $period = (int) $request->query('period', 30);
        if (!array_key_exists($period, $periodOptions)) {
            $period = 30;
        }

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

        $from = now()->subDays($period - 1)->startOfDay();
        $to = now()->endOfDay();
        $dailyRows = DB::table('rentals')
            ->selectRaw("DATE(created_at) as day, COUNT(*) as rental_count, SUM(CASE WHEN rental_status <> 'cancelled' THEN grand_total ELSE 0 END) as gross_total")
            ->whereBetween('created_at', [$from, $to])
            ->groupByRaw('DATE(created_at)')
            ->get();

        // Use daily buckets up to 30 days, weekly up to 6 months, and monthly for 1 year.
        $bucket = $period <= 30 ? 'day' : ($period <= 180 ? 'week' : 'month');
        $bucketLabels = [];
        $dailyCounts = [];
        $dailyRevenue = [];
        $bucketKeys = [];
        $cursor = $from->copy()->startOfDay();
        while ($cursor <= $to) {
            $bucketDate = $bucket === 'week' ? $cursor->copy()->startOfWeek() : ($bucket === 'month' ? $cursor->copy()->startOfMonth() : $cursor->copy());
            $key = $bucketDate->format('Y-m-d');
            if (!isset($bucketKeys[$key])) {
                $bucketKeys[$key] = count($bucketLabels);
                $bucketLabels[] = $bucket === 'month' ? $bucketDate->format('M Y') : $bucketDate->format('d M');
                $dailyCounts[] = 0;
                $dailyRevenue[] = 0;
            }
            $cursor->addDay();
        }

        foreach ($dailyRows as $row) {
            $date = Carbon::parse($row->day);
            $bucketDate = $bucket === 'week' ? $date->copy()->startOfWeek() : ($bucket === 'month' ? $date->copy()->startOfMonth() : $date);
            $key = $bucketDate->format('Y-m-d');
            if (isset($bucketKeys[$key])) {
                $index = $bucketKeys[$key];
                $dailyCounts[$index] += (int) $row->rental_count;
                $dailyRevenue[$index] += (float) $row->gross_total;
            }
        }

        $stats['period_rentals'] = array_sum($dailyCounts);
        $stats['period_revenue'] = array_sum($dailyRevenue);

        $statusChartKeys = $statuses->keys()->values()->all();
        $statusChartValues = $statuses->values()->map(fn ($value) => (int) $value)->values()->all();
        $conditionChartKeys = $conditionCounts->keys()->values()->all();
        $conditionChartValues = $conditionCounts->values()->map(fn ($value) => (int) $value)->values()->all();

        $recent = DB::table('rentals as r')->join('customers as c', 'c.id', '=', 'r.customer_id')
            ->orderByDesc('r.id')->limit(8)
            ->get(['r.id', 'r.rental_code', 'r.rental_status', 'r.grand_total', 'c.full_name']);

        $periodLabel = $periodOptions[$period];

        return view('dashboard', compact(
            'stats', 'statuses', 'conditionCounts', 'bucketLabels', 'dailyCounts',
            'dailyRevenue', 'statusChartKeys', 'statusChartValues', 'conditionChartKeys', 'conditionChartValues',
            'recent', 'periodOptions', 'period', 'periodLabel'
        ));
    }
}

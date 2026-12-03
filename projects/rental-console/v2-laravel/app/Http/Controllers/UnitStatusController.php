<?php
// Read-only inventory status list with safe sorting and page-size controls.
namespace App\Http\Controllers;

use App\Support\TableListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UnitStatusController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('status', 'all');
        if (!in_array($filter, ['all', 'rented', 'available', 'maintenance', 'inactive'], true)) {
            $filter = 'all';
        }

        $listing = TableListing::resolve($request, [
            'asset_code' => 'u.asset_code', 'type_name' => 't.type_name',
            'condition_status' => 'u.condition_status', 'availability_status' => 'u.availability_status',
            'customer_name' => 'c.full_name', 'due_at' => 'r.due_at',
        ], 'asset_code');

        $query = DB::table('console_units as u')->join('console_types as t', 't.id', '=', 'u.console_type_id')
            ->leftJoin('rental_items as ri', 'ri.console_unit_id', '=', 'u.id')
            ->leftJoin('rentals as r', function ($join) {
                $join->on('r.id', '=', 'ri.rental_id')->whereIn('r.rental_status', ['active', 'overdue']);
            })
            ->leftJoin('customers as c', 'c.id', '=', 'r.customer_id')
            ->select('u.*', 't.type_name', 'r.id as rental_id', 'r.rental_code', 'r.rental_status', 'r.due_at', 'c.full_name as customer_name');
        if ($filter !== 'all') {
            $query->where('u.availability_status', $filter);
        }
        $units = $query->orderBy($listing['column'], $listing['direction'])
            ->paginate($listing['perPage'])->withQueryString();

        $counts = DB::table('console_units')->select('availability_status', DB::raw('COUNT(*) as total'))
            ->groupBy('availability_status')->pluck('total', 'availability_status');

        return view('units.status', compact('units', 'counts', 'filter', 'listing'));
    }
}

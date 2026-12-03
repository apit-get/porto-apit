<?php
// Dashboard counters and chart series are read directly from rental transactions.
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
    public function index(){
        $stats=[
            'units'=>DB::table('console_units')->where('availability_status','<>','inactive')->count(),
            'available'=>DB::table('console_units')->where('availability_status','available')->count(),
            'active'=>DB::table('rentals')->whereIn('rental_status',['active','overdue'])->count(),
            'customers'=>DB::table('customers')->count(),
        ];
        $statuses=DB::table('rentals')->select('rental_status',DB::raw('COUNT(*) as total'))->groupBy('rental_status')->pluck('total','rental_status');
        $days=collect(range(6,0))->map(function($ago){
            $date=now()->subDays($ago)->toDateString();
            return ['label'=>now()->subDays($ago)->format('D'),'value'=>DB::table('rentals')->whereDate('created_at',$date)->count()];
        });
        $recent=DB::table('rentals as r')->join('customers as c','c.id','=','r.customer_id')->orderByDesc('r.id')->limit(8)->get(['r.id','r.rental_code','r.rental_status','r.grand_total','c.full_name']);
        return view('dashboard',compact('stats','statuses','days','recent'));
    }
}
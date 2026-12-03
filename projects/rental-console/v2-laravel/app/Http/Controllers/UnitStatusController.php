<?php
// Inventory status comes from console_units and active rental records.
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class UnitStatusController extends Controller
{
    public function index(Request $request){
        $filter=$request->query('status','all');
        if(!in_array($filter,['all','rented','available','maintenance','inactive'],true))$filter='all';
        $query=DB::table('console_units as u')->join('console_types as t','t.id','=','u.console_type_id')
            ->leftJoin('rental_items as ri','ri.console_unit_id','=','u.id')
            ->leftJoin('rentals as r',function($join){$join->on('r.id','=','ri.rental_id')->whereIn('r.rental_status',['active','overdue']);})
            ->leftJoin('customers as c','c.id','=','r.customer_id')
            ->select('u.*','t.type_name','r.id as rental_id','r.rental_code','r.rental_status','r.due_at','c.full_name as customer_name')
            ->orderByRaw("FIELD(u.availability_status,'rented','available','maintenance','inactive')")->orderBy('t.type_name')->orderBy('u.asset_code');
        if($filter!=='all')$query->where('u.availability_status',$filter);
        $units=$query->get();
        $counts=DB::table('console_units')->select('availability_status',DB::raw('COUNT(*) as total'))->groupBy('availability_status')->pluck('total','availability_status');
        return view('units.status',compact('units','counts','filter'));
    }
}
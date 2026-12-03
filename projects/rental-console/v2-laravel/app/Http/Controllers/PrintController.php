<?php
// Invoice and receipt share a printable Blade template and never mutate transactions.
namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
class PrintController extends Controller
{
    public function show(int $id,string $document='invoice'){
        abort_unless(in_array($document,['invoice','receipt'],true),404);
        $rental=DB::table('rentals as r')->join('customers as c','c.id','=','r.customer_id')->where('r.id',$id)->first(['r.*','c.full_name','c.phone','c.address']);abort_unless($rental,404);
        $items=DB::table('rental_items as i')->join('console_units as u','u.id','=','i.console_unit_id')->join('console_types as t','t.id','=','u.console_type_id')->where('i.rental_id',$id)->get(['i.*','u.asset_code','t.type_name']);
        $payments=DB::table('payments')->where('rental_id',$id)->orderBy('id')->get();
        return view('print.document',compact('rental','items','payments','document'));
    }
}
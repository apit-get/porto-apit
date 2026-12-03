<?php
// Only administrators may update rate cards; each change is effective from today.
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class RateController extends Controller
{
    private function admin(){abort_unless(auth()->user()->role()->value('role_key')==='admin',403);}
    public function index(){ $this->admin();$types=DB::table('console_types')->where('is_active',1)->orderBy('type_name')->get();$rates=DB::table('rate_cards as rc')->join('console_types as t','t.id','=','rc.console_type_id')->where('rc.is_active',1)->orderBy('t.type_name')->get(['rc.*','t.type_name']);return view('rates.index',compact('types','rates')); }
    public function store(Request $request){
        $this->admin();$data=$request->validate(['console_type_id'=>'required|exists:console_types,id','hourly_rate'=>'required|numeric|min:0','daily_rate'=>'required|numeric|min:0','late_hourly_rate'=>'required|numeric|min:0','deposit_amount'=>'required|numeric|min:0']);
        DB::transaction(function()use($data){DB::table('rate_cards')->where('console_type_id',$data['console_type_id'])->where('is_active',1)->update(['is_active'=>0,'effective_until'=>now()->subDay()->toDateString()]);DB::table('rate_cards')->insert($data+['effective_from'=>now()->toDateString(),'effective_until'=>null,'is_active'=>1]);});
        return redirect()->route('rates.index')->with('success','Tarif berhasil diperbarui.');
    }
}
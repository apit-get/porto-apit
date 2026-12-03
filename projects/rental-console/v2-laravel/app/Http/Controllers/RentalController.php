<?php
// Rental lifecycle, payment balance, and unit availability are changed transactionally.
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class RentalController extends Controller
{
    public function index(){ $rentals=DB::table('rentals as r')->join('customers as c','c.id','=','r.customer_id')->orderByDesc('r.id')->paginate(20,['r.*','c.full_name']);return view('rentals.index',compact('rentals')); }
    public function create(){ $customers=DB::table('customers')->orderBy('full_name')->get();$units=DB::table('console_units as u')->join('console_types as t','t.id','=','u.console_type_id')->where('u.availability_status','available')->orderBy('t.type_name')->get(['u.id','u.asset_code','t.type_name']);return view('rentals.create',compact('customers','units')); }
    public function store(Request $request){
        $data=$request->validate(['customer_id'=>'required|exists:customers,id','console_unit_id'=>'required|exists:console_units,id','started_at'=>'required|date','billing_unit'=>'required|in:hour,day','quantity'=>'required|integer|min:1|max:720']);
        $id=DB::transaction(function()use($data){
            $unit=DB::table('console_units')->where('id',$data['console_unit_id'])->lockForUpdate()->first();
            if(!$unit||$unit->availability_status!=='available')throw \Illuminate\Validation\ValidationException::withMessages(['console_unit_id'=>'Unit sedang tidak tersedia.']);
            $rate=DB::table('rate_cards')->where('console_type_id',$unit->console_type_id)->where('is_active',1)->whereDate('effective_from','<=',today())->where(fn($q)=>$q->whereNull('effective_until')->orWhereDate('effective_until','>=',today()))->orderByDesc('effective_from')->first();
            if(!$rate)throw \Illuminate\Validation\ValidationException::withMessages(['console_unit_id'=>'Tarif unit belum tersedia.']);
            $start=\Illuminate\Support\Carbon::parse($data['started_at']);$due=$start->copy()->addSeconds($data['quantity']*($data['billing_unit']==='day'?86400:3600));
            $price=(float)($data['billing_unit']==='day'?$rate->daily_rate:$rate->hourly_rate);$subtotal=$price*(int)$data['quantity'];$code='RC-'.$start->format('Ymd').'-'.strtoupper(\Illuminate\Support\Str::random(6));
            $id=DB::table('rentals')->insertGetId(['rental_code'=>$code,'customer_id'=>$data['customer_id'],'created_by'=>auth()->id(),'started_at'=>$start,'due_at'=>$due,'rental_status'=>'active','subtotal'=>$subtotal,'discount_amount'=>0,'deposit_amount'=>$rate->deposit_amount,'late_fee'=>0,'grand_total'=>$subtotal,'amount_paid'=>0,'created_at'=>now(),'updated_at'=>now()]);
            DB::table('rental_items')->insert(['rental_id'=>$id,'console_unit_id'=>$unit->id,'rate_card_id'=>$rate->id,'billing_unit'=>$data['billing_unit'],'quantity'=>$data['quantity'],'unit_rate'=>$price,'line_total'=>$subtotal]);
            DB::table('console_units')->where('id',$unit->id)->update(['availability_status'=>'rented','updated_at'=>now()]);
            return $id;
        });
        return redirect()->route('rentals.show',$id)->with('success','Rental berhasil dibuat.');
    }
    public function show(int $id){
        $rental=DB::table('rentals as r')->join('customers as c','c.id','=','r.customer_id')->join('users as u','u.id','=','r.created_by')->where('r.id',$id)->first(['r.*','c.full_name','c.phone','c.address','u.full_name as staff_name']);
        abort_unless($rental,404);
        $items=DB::table('rental_items as i')->join('console_units as u','u.id','=','i.console_unit_id')->join('console_types as t','t.id','=','u.console_type_id')->where('i.rental_id',$id)->get(['i.*','u.asset_code','t.type_name']);
        $payments=DB::table('payments')->where('rental_id',$id)->orderBy('id')->get();
        return view('rentals.show',compact('rental','items','payments'));
    }
    public function payment(Request $request,int $id){
        $data=$request->validate(['amount'=>'required|numeric|min:1','payment_method'=>'required|in:cash,transfer,qris,debit,other']);
        DB::transaction(function()use($data,$id){$r=DB::table('rentals')->where('id',$id)->lockForUpdate()->first();abort_unless($r,404);abort_unless(in_array($r->rental_status,['active','overdue'],true),422);if((float)$data['amount']>(float)$r->grand_total-(float)$r->amount_paid)throw \Illuminate\Validation\ValidationException::withMessages(['amount'=>'Pembayaran melebihi sisa tagihan.']);DB::table('payments')->insert(['rental_id'=>$id,'received_by'=>auth()->id(),'payment_method'=>$data['payment_method'],'amount'=>$data['amount'],'paid_at'=>now()]);DB::table('rentals')->where('id',$id)->increment('amount_paid',(float)$data['amount']);});
        return back()->with('success','Pembayaran dicatat.');
    }
    public function returnUnit(int $id){
        DB::transaction(function()use($id){$r=DB::table('rentals')->where('id',$id)->lockForUpdate()->first();abort_unless($r,404);abort_unless(in_array($r->rental_status,['active','overdue'],true),422);$items=DB::table('rental_items')->where('rental_id',$id)->get();$actual=0.0;$seconds=max(1,now()->diffInSeconds(\Illuminate\Support\Carbon::parse($r->started_at)));foreach($items as $item){$period=$item->billing_unit==='day'?86400:3600;$qty=(int)ceil($seconds/$period);$actual+=max((float)$item->line_total,$qty*(float)$item->unit_rate);}$extra=max(0,$actual-(float)$r->subtotal);DB::table('rentals')->where('id',$id)->update(['returned_at'=>now(),'rental_status'=>'returned','late_fee'=>$extra,'grand_total'=>(float)$r->subtotal+$extra,'updated_at'=>now()]);$unitIds=$items->pluck('console_unit_id');DB::table('console_units')->whereIn('id',$unitIds)->update(['availability_status'=>'available','updated_at'=>now()]);});
        return back()->with('success','Pengembalian dicatat dan status unit diperbarui.');
    }
}
<?php
// Customer uploads are placed on Laravel's private local disk, never in public/.
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class CustomerController extends Controller
{
    public function index(){return view('customers.index',['customers'=>DB::table('customers')->orderByDesc('id')->paginate(20)]);}
    public function identityPhoto(int $id){
        abort_unless(auth()->user()->role()->value('role_key')==='admin',403);
        $customer=DB::table('customers')->where('id',$id)->first();
        abort_unless($customer,404);
        $file='identity/'.basename($customer->identity_photo_path);
        abort_unless(Storage::disk('local')->exists($file),404);
        return response()->file(Storage::disk('local')->path($file),['Content-Type'=>$customer->identity_photo_mime,'X-Content-Type-Options'=>'nosniff']);
    }
    public function store(Request $request){
        $data=$request->validate(['full_name'=>'required|string|max:120','phone'=>'required|string|max:30','email'=>'nullable|email|max:150|unique:customers,email','address'=>'nullable|string','identity_type'=>'required|in:KTP,SIM,PASSPORT','identity_photo'=>'required|image|mimes:jpg,jpeg,png|max:2048']);
        $file=$request->file('identity_photo');$path=Storage::disk('local')->putFileAs('identity', $file,Str::random(48).'.'.$file->extension());
        DB::table('customers')->insert([
            'customer_code'=>'CUS-'.now()->format('ymd').'-'.strtoupper(Str::random(6)),
            'full_name'=>$data['full_name'],'phone'=>$data['phone'],'email'=>$data['email']??null,'address'=>$data['address']??null,
            'identity_type'=>$data['identity_type'],'identity_number_encrypted'=>null,'identity_photo_path'=>$path,
            'identity_photo_mime'=>$file->getMimeType(),'identity_photo_size'=>$file->getSize(),'created_at'=>now(),'updated_at'=>now(),
        ]);
        return redirect()->route('customers.index')->with('success','Penyewa berhasil disimpan.');
    }
}
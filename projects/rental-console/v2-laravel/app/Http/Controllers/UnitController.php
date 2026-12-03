<?php
// Inventory listing and admin-only console unit creation.
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class UnitController extends Controller
{
    public function index(){ $units=DB::table('console_units as u')->join('console_types as t','t.id','=','u.console_type_id')->orderByDesc('u.id')->paginate(25,['u.*','t.type_name']);$types=DB::table('console_types')->where('is_active',1)->orderBy('type_name')->get();return view('units.index',compact('units','types')); }
    public function store(Request $request){
        abort_unless(auth()->user()->role()->value('role_key')==='admin',403);
        $data=$request->validate(['console_type_id'=>'required|exists:console_types,id','asset_code'=>'required|string|max:40|unique:console_units,asset_code','serial_number'=>'nullable|string|max:120|unique:console_units,serial_number','condition_status'=>'required|in:excellent,good,fair,maintenance,damaged','availability_status'=>'required|in:available,maintenance,inactive','notes'=>'nullable|string']);
        DB::table('console_units')->insert($data+['created_at'=>now(),'updated_at'=>now()]);
        return redirect()->route('units.index')->with('success','Unit berhasil ditambahkan.');
    }
}
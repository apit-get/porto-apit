<?php
// Manage application accounts; passwords are hashed by Laravel before storage.
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class StaffController extends Controller
{
    private function admin(){abort_unless(auth()->user()->role()->value('role_key')==='admin',403);}
    public function index(){ $this->admin();$users=DB::table('users as u')->join('roles as r','r.id','=','u.role_id')->orderByDesc('u.id')->paginate(20,['u.*','r.role_name']);$roles=DB::table('roles')->get();return view('staff.index',compact('users','roles')); }
    public function store(Request $request){
        $this->admin();$data=$request->validate(['full_name'=>'required|string|max:120','username'=>'required|string|max:60|unique:users,username','email'=>'nullable|email|max:150|unique:users,email','role_id'=>'required|exists:roles,id','password'=>'required|string|min:12']);
        User::create(['full_name'=>$data['full_name'],'username'=>$data['username'],'email'=>$data['email']??null,'role_id'=>$data['role_id'],'password_hash'=>Hash::make($data['password']),'is_active'=>1]);
        return redirect()->route('staff.index')->with('success','Akun berhasil dibuat.');
    }
}
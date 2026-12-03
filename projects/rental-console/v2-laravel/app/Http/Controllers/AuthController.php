<?php
// Login uses the current users table and its password_hash column.
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller
{
    public function form(){ return view('auth.login'); }
    public function login(Request $request){
        $data=$request->validate(['username'=>'required|string','password'=>'required|string']);
        $user=User::where('username',$data['username'])->where('is_active',1)->first();
        if(!$user || !Hash::check($data['password'],$user->password_hash))return back()->withErrors(['username'=>'Username atau password salah.'])->onlyInput('username');
        Auth::login($user);$request->session()->regenerate();$user->last_login_at=now();$user->save();
        return redirect()->intended(route('dashboard'));
    }
    public function logout(Request $request){Auth::logout();$request->session()->invalidate();$request->session()->regenerateToken();return redirect()->route('login');}
}
<?php
// Development-friendly password recovery: requires a private reset key from .env.
namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordResetController extends Controller
{
    public function form()
    {
        return view('auth.password-reset');
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string|max:60',
            'reset_key' => 'required|string|max:255',
            'password' => 'required|string|min:12|confirmed',
        ]);

        $configuredKey = (string) config('rental.password_reset_key', '');
        $validKey = $configuredKey !== '' && hash_equals($configuredKey, $data['reset_key']);
        $user = User::where('username', $data['username'])->where('is_active', 1)->first();

        if (!$validKey || !$user) {
            return back()->withErrors(['reset_key' => 'Data reset tidak cocok atau fitur reset belum dikonfigurasi.'])->withInput($request->only('username'));
        }

        $user->password_hash = Hash::make($data['password']);
        $user->save();
        Audit::record('user.password_reset', 'user', (int) $user->id);

        return redirect()->route('login')->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }
}

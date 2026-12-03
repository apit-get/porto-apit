<?php
// Login checks the existing password_hash column and handles legacy plaintext safely.
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AuthController extends Controller
{
    public function form()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $data['username'])->where('is_active', 1)->first();
        try {
            $valid = $user && Hash::check($data['password'], $user->password_hash);
        } catch (RuntimeException $exception) {
            $valid = false;
        }

        if (!$valid) {
            return back()->withErrors([
                'username' => 'Username/password salah. Jika password lama belum di-hash, minta admin reset lewat Laravel.',
            ])->onlyInput('username');
        }

        Auth::login($user);
        $request->session()->regenerate();
        $user->last_login_at = now();
        $user->save();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}

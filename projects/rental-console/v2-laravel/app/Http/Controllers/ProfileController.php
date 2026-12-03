<?php
// Lets every signed-in user change their own password after confirming the current one.
namespace App\Http\Controllers;

use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class ProfileController extends Controller
{
    public function passwordForm()
    {
        return view('profile.password');
    }

    public function changePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:12|confirmed',
        ]);

        $user = $request->user();
        try {
            $valid = Hash::check($data['current_password'], $user->password_hash);
        } catch (RuntimeException $exception) {
            $valid = false;
        }

        if (!$valid) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak cocok.']);
        }

        $user->password_hash = Hash::make($data['password']);
        $user->save();
        Audit::record('password.changed', 'user', (int) $user->id);

        return back()->with('success', 'Password berhasil diganti.');
    }
}

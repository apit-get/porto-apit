<?php
// Admin account CRUD; disabling accounts preserves rentals and audit references.
namespace App\Http\Controllers;

use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StaffController extends Controller
{
    private function admin(): void
    {
        abort_unless(auth()->user()->role()->value('role_key') === 'admin', 403);
    }

    public function index(Request $request)
    {
        $this->admin();
        $listing = \App\Support\TableListing::resolve($request, [
            'full_name' => 'u.full_name', 'username' => 'u.username', 'email' => 'u.email',
            'role_name' => 'r.role_name', 'is_active' => 'u.is_active', 'last_login_at' => 'u.last_login_at',
        ], 'full_name');
        $users = DB::table('users as u')->join('roles as r', 'r.id', '=', 'u.role_id')
            ->orderBy($listing['column'], $listing['direction'])
            ->paginate($listing['perPage'], ['u.*', 'r.role_name'])->withQueryString();
        $roles = DB::table('roles')->get();

        return view('staff.index', compact('users', 'roles', 'listing'));
    }

    public function store(Request $request)
    {
        $this->admin();
        $data = $request->validate([
            'full_name' => 'required|string|max:120',
            'username' => 'required|string|max:60|unique:users,username',
            'email' => 'nullable|email|max:150|unique:users,email',
            'role_id' => 'required|exists:roles,id',
            'password' => 'required|string|min:12',
        ]);
        $id = User::create([
            'full_name' => $data['full_name'], 'username' => $data['username'],
            'email' => $data['email'] ?? null, 'role_id' => $data['role_id'],
            'password_hash' => Hash::make($data['password']), 'is_active' => 1,
        ])->id;
        Audit::record('user.created', 'user', (int) $id);

        return redirect()->route('staff.index')->with('success', 'Akun berhasil dibuat.');
    }

    public function update(Request $request, int $id)
    {
        $this->admin();
        $user = User::findOrFail($id);
        $data = $request->validate([
            'full_name' => 'required|string|max:120',
            'username' => ['required', 'string', 'max:60', Rule::unique('users', 'username')->ignore($id)],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('users', 'email')->ignore($id)],
            'role_id' => 'required|exists:roles,id',
            'is_active' => 'required|in:0,1',
            'new_password' => 'nullable|string|min:12',
        ]);

        if ((int) $id === (int) auth()->id() && ((int) $data['is_active'] !== 1 || (int) $data['role_id'] !== (int) $user->role_id)) {
            throw ValidationException::withMessages(['account' => 'Akun sendiri tidak bisa dinonaktifkan atau diturunkan rolenya di sini.']);
        }
        $targetIsAdmin = DB::table('roles')->where('id', $data['role_id'])->value('role_key') === 'admin';
        if (!$targetIsAdmin || (int) $data['is_active'] === 0) {
            $activeAdmins = DB::table('users as u')->join('roles as r', 'r.id', '=', 'u.role_id')
                ->where('r.role_key', 'admin')->where('u.is_active', 1)->count();
            $wasActiveAdmin = $user->is_active && $user->role()->value('role_key') === 'admin';
            if ($wasActiveAdmin && $activeAdmins <= 1) {
                throw ValidationException::withMessages(['account' => 'Harus ada minimal satu admin aktif.']);
            }
        }

        $user->full_name = $data['full_name'];
        $user->username = $data['username'];
        $user->email = $data['email'] ?? null;
        $user->role_id = $data['role_id'];
        $user->is_active = (int) $data['is_active'];
        if (!empty($data['new_password'])) $user->password_hash = Hash::make($data['new_password']);
        $user->save();
        Audit::record('user.updated', 'user', $id, ['password_reset' => !empty($data['new_password'])]);

        return redirect()->route('staff.index')->with('success', 'Perubahan akun tersimpan.');
    }

    public function destroy(int $id)
    {
        $this->admin();
        $user = User::findOrFail($id);
        if ((int) $id === (int) auth()->id()) {
            throw ValidationException::withMessages(['account' => 'Akun yang sedang dipakai tidak bisa dinonaktifkan.']);
        }
        if ($user->is_active && $user->role()->value('role_key') === 'admin') {
            $activeAdmins = DB::table('users as u')->join('roles as r', 'r.id', '=', 'u.role_id')
                ->where('r.role_key', 'admin')->where('u.is_active', 1)->count();
            if ($activeAdmins <= 1) {
                throw ValidationException::withMessages(['account' => 'Harus ada minimal satu admin aktif.']);
            }
        }

        $user->is_active = 0;
        $user->save();
        Audit::record('user.deactivated', 'user', $id);

        return redirect()->route('staff.index')->with('success', 'Akun dinonaktifkan; riwayat tetap tersimpan.');
    }
}

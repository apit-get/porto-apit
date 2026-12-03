<?php
// Customer CRUD keeps identity photos private and preserves customers referenced by rentals.
namespace App\Http\Controllers;

use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $listing = \App\Support\TableListing::resolve($request, [
            'customer_code' => 'customer_code', 'full_name' => 'full_name',
            'phone' => 'phone', 'email' => 'email', 'created_at' => 'created_at',
        ], 'full_name');
        $customers = DB::table('customers')->orderBy($listing['column'], $listing['direction'])
            ->paginate($listing['perPage'])->withQueryString();
        return view('customers.index', compact('customers', 'listing'));
    }

    public function identityPhoto(int $id)
    {
        abort_unless(auth()->user()->role()->value('role_key') === 'admin', 403);
        $customer = DB::table('customers')->where('id', $id)->first();
        abort_unless($customer, 404);
        abort_if(str_starts_with($customer->identity_photo_path, 'demo/'), 404);
        $file = 'identity/'.basename($customer->identity_photo_path);
        abort_unless(Storage::disk('local')->exists($file), 404);

        return response()->file(Storage::disk('local')->path($file), [
            'Content-Type' => $customer->identity_photo_mime,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:150|unique:customers,email',
            'address' => 'nullable|string|max:3000',
            'identity_type' => 'required|in:KTP,SIM,PASSPORT',
            'identity_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'notes' => 'nullable|string|max:3000',
        ]);
        $file = $request->file('identity_photo');
        $path = $file
            ? Storage::disk('local')->putFileAs('identity', $file, Str::random(48).'.'.$file->extension())
            : 'demo/no-photo-provided.jpg';
        $id = DB::table('customers')->insertGetId([
            'customer_code' => 'CUS-'.now()->format('ymd').'-'.strtoupper(Str::random(6)),
            'full_name' => $data['full_name'], 'phone' => $data['phone'],
            'email' => $data['email'] ?? null, 'address' => $data['address'] ?? null,
            'identity_type' => $data['identity_type'], 'identity_number_encrypted' => null,
            'identity_photo_path' => $path, 'identity_photo_mime' => $file?->getMimeType() ?? 'image/jpeg',
            'identity_photo_size' => $file?->getSize() ?? 0, 'identity_verified_by' => null,
            'identity_verified_at' => null, 'notes' => $data['notes'] ?? null,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        Audit::record('customer.created', 'customer', $id);

        return redirect()->route('customers.index')->with('success', 'Penyewa berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $customer = DB::table('customers')->where('id', $id)->first();
        abort_unless($customer, 404);
        $data = $request->validate([
            'full_name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'email' => ['nullable', 'email', 'max:150', Rule::unique('customers', 'email')->ignore($id)],
            'address' => 'nullable|string|max:3000',
            'identity_type' => 'required|in:KTP,SIM,PASSPORT',
            'identity_photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'notes' => 'nullable|string|max:3000',
        ]);
        $changes = [
            'full_name' => $data['full_name'], 'phone' => $data['phone'],
            'email' => $data['email'] ?? null, 'address' => $data['address'] ?? null,
            'identity_type' => $data['identity_type'], 'notes' => $data['notes'] ?? null,
            'updated_at' => now(),
        ];
        $newPath = null;
        if ($request->hasFile('identity_photo')) {
            $file = $request->file('identity_photo');
            $newPath = Storage::disk('local')->putFileAs('identity', $file, Str::random(48).'.'.$file->extension());
            $changes += [
                'identity_photo_path' => $newPath, 'identity_photo_mime' => $file->getMimeType(),
                'identity_photo_size' => $file->getSize(),
                'identity_verified_by' => null, 'identity_verified_at' => null,
            ];
        }

        try {
            DB::table('customers')->where('id', $id)->update($changes);
        } catch (\Throwable $exception) {
            if ($newPath) Storage::disk('local')->delete($newPath);
            throw $exception;
        }
        if ($newPath && !str_starts_with($customer->identity_photo_path, 'demo/')) {
            Storage::disk('local')->delete('identity/'.basename($customer->identity_photo_path));
        }
        Audit::record('customer.updated', 'customer', $id);

        return redirect()->route('customers.index')->with('success', 'Perubahan penyewa tersimpan.');
    }

    public function destroy(int $id)
    {
        $customer = DB::table('customers')->where('id', $id)->first();
        abort_unless($customer, 404);
        if (DB::table('rentals')->where('customer_id', $id)->exists()) {
            return back()->withErrors(['customer' => 'Penyewa memiliki riwayat transaksi; data tidak dihapus agar invoice tetap utuh.']);
        }

        DB::transaction(function () use ($id) {
            DB::table('customers')->where('id', $id)->delete();
            Audit::record('customer.deleted', 'customer', $id);
        });
        if (!str_starts_with($customer->identity_photo_path, 'demo/')) {
            Storage::disk('local')->delete('identity/'.basename($customer->identity_photo_path));
        }

        return redirect()->route('customers.index')->with('success', 'Penyewa dihapus.');
    }
}

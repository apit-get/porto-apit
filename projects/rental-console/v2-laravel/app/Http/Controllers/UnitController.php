<?php
// Inventory CRUD for admins; units with rental history are disabled, never hard-deleted.
namespace App\Http\Controllers;

use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class UnitController extends Controller
{
    private function admin(): void
    {
        abort_unless(auth()->user()->role()->value('role_key') === 'admin', 403);
    }

    public function index(Request $request)
    {
        $listing = \App\Support\TableListing::resolve($request, [
            'asset_code' => 'u.asset_code', 'type_name' => 't.type_name',
            'condition_status' => 'u.condition_status', 'availability_status' => 'u.availability_status',
            'serial_number' => 'u.serial_number', 'purchase_date' => 'u.purchase_date',
        ], 'asset_code');
        $units = DB::table('console_units as u')
            ->join('console_types as t', 't.id', '=', 'u.console_type_id')
            ->orderBy($listing['column'], $listing['direction'])
            ->paginate($listing['perPage'], ['u.*', 't.type_name'])->withQueryString();
        $types = DB::table('console_types')->where('is_active', 1)->orderBy('type_name')->get();

        return view('units.index', compact('units', 'types', 'listing'));
    }

    public function store(Request $request)
    {
        $this->admin();
        $data = $request->validate([
            'console_type_id' => 'required|exists:console_types,id',
            'asset_code' => 'required|string|max:40|unique:console_units,asset_code',
            'serial_number' => 'nullable|string|max:120|unique:console_units,serial_number',
            'condition_status' => 'required|in:excellent,good,fair,maintenance,damaged',
            'availability_status' => 'required|in:available,maintenance,inactive',
            'purchase_date' => 'nullable|date',
            'notes' => 'nullable|string|max:2000',
        ]);
        if (in_array($data['condition_status'], ['maintenance', 'damaged'], true) && $data['availability_status'] === 'available') {
            throw ValidationException::withMessages(['availability_status' => 'Unit maintenance/rusak tidak bisa ditandai tersedia.']);
        }

        $id = DB::table('console_units')->insertGetId($data + ['created_at' => now(), 'updated_at' => now()]);
        Audit::record('unit.created', 'console_unit', $id);

        return redirect()->route('units.index')->with('success', 'Unit berhasil ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $this->admin();
        $unit = DB::table('console_units')->where('id', $id)->first();
        abort_unless($unit, 404);
        if ($unit->availability_status === 'rented') {
            return back()->withErrors(['unit' => 'Unit yang sedang disewa baru bisa diedit setelah dikembalikan.']);
        }

        $data = $request->validate([
            'console_type_id' => 'required|exists:console_types,id',
            'asset_code' => 'required|string|max:40|unique:console_units,asset_code,'.$id,
            'serial_number' => 'nullable|string|max:120|unique:console_units,serial_number,'.$id,
            'condition_status' => 'required|in:excellent,good,fair,maintenance,damaged',
            'availability_status' => 'required|in:available,maintenance,inactive',
            'purchase_date' => 'nullable|date',
            'notes' => 'nullable|string|max:2000',
        ]);
        if (in_array($data['condition_status'], ['maintenance', 'damaged'], true) && $data['availability_status'] === 'available') {
            throw ValidationException::withMessages(['availability_status' => 'Unit maintenance/rusak tidak bisa ditandai tersedia.']);
        }

        DB::table('console_units')->where('id', $id)->update($data + ['updated_at' => now()]);
        Audit::record('unit.updated', 'console_unit', $id);

        return redirect()->route('units.index')->with('success', 'Perubahan unit tersimpan.');
    }

    public function destroy(int $id)
    {
        $this->admin();
        $unit = DB::table('console_units')->where('id', $id)->first();
        abort_unless($unit, 404);
        $activeRental = DB::table('rental_items as i')->join('rentals as r', 'r.id', '=', 'i.rental_id')
            ->where('i.console_unit_id', $id)->whereIn('r.rental_status', ['active', 'overdue'])->exists();
        if ($activeRental) {
            return back()->withErrors(['unit' => 'Unit masih dipakai transaksi aktif; kembalikan rental dulu.']);
        }

        DB::table('console_units')->where('id', $id)->update(['availability_status' => 'inactive', 'updated_at' => now()]);
        Audit::record('unit.deactivated', 'console_unit', $id);

        return redirect()->route('units.index')->with('success', 'Unit dinonaktifkan; riwayat sewanya tetap tersimpan.');
    }
}

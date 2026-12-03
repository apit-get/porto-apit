<?php
// Rate card CRUD retains rental line-item price snapshots for old invoices.
namespace App\Http\Controllers;

use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RateController extends Controller
{
    private function admin(): void
    {
        abort_unless(auth()->user()->role()->value('role_key') === 'admin', 403);
    }

    public function index(Request $request)
    {
        $this->admin();
        $listing = \App\Support\TableListing::resolve($request, [
            'type_name' => 't.type_name', 'hourly_rate' => 'rc.hourly_rate',
            'daily_rate' => 'rc.daily_rate', 'late_hourly_rate' => 'rc.late_hourly_rate',
            'deposit_amount' => 'rc.deposit_amount', 'effective_from' => 'rc.effective_from',
            'effective_until' => 'rc.effective_until', 'is_active' => 'rc.is_active',
        ], 'effective_from', 25);
        $types = DB::table('console_types')->where('is_active', 1)->orderBy('type_name')->get();
        $rates = DB::table('rate_cards as rc')->join('console_types as t', 't.id', '=', 'rc.console_type_id')
            ->orderBy($listing['column'], $listing['direction'])
            ->paginate($listing['perPage'], ['rc.*', 't.type_name'])->withQueryString();

        return view('rates.index', compact('types', 'rates', 'listing'));
    }

    private function validatedRates(Request $request): array
    {
        return $request->validate([
            'console_type_id' => 'required|exists:console_types,id',
            'hourly_rate' => 'required|numeric|min:0|max:999999999',
            'daily_rate' => 'required|numeric|min:0|max:999999999',
            'late_hourly_rate' => 'required|numeric|min:0|max:999999999',
            'deposit_amount' => 'required|numeric|min:0|max:999999999',
        ]);
    }

    public function store(Request $request)
    {
        $this->admin();
        $data = $this->validatedRates($request);
        $id = DB::transaction(function () use ($data) {
            $today = today()->toDateString();
            $active = DB::table('rate_cards')->where('console_type_id', $data['console_type_id'])
                ->where('is_active', 1)->lockForUpdate()->orderByDesc('effective_from')->first();

            if ($active && $active->effective_from >= $today) {
                DB::table('rate_cards')->where('id', $active->id)->update($data + [
                    'effective_from' => $today, 'effective_until' => null, 'is_active' => 1,
                ]);
                return (int) $active->id;
            }

            if ($active) {
                DB::table('rate_cards')->where('id', $active->id)->update([
                    'is_active' => 0, 'effective_until' => now()->subDay()->toDateString(),
                ]);
            }
            return (int) DB::table('rate_cards')->insertGetId($data + [
                'effective_from' => $today, 'effective_until' => null, 'is_active' => 1,
            ]);
        });
        Audit::record('rate.created_or_revised', 'rate_card', $id);

        return redirect()->route('rates.index')->with('success', 'Tarif aktif diperbarui; harga di item rental lama tetap tersimpan.');
    }

    public function update(Request $request, int $id)
    {
        $this->admin();
        $rate = DB::table('rate_cards')->where('id', $id)->first();
        abort_unless($rate, 404);
        if (!$rate->is_active && DB::table('rental_items')->where('rate_card_id', $id)->exists()) {
            throw ValidationException::withMessages(['rate' => 'Tarif lama sudah dipakai transaksi dan tidak dapat diedit.']);
        }
        $data = $this->validatedRates($request);
        $data['console_type_id'] = $rate->console_type_id;
        DB::table('rate_cards')->where('id', $id)->update($data);
        Audit::record('rate.updated', 'rate_card', $id);

        return redirect()->route('rates.index')->with('success', 'Tarif tersimpan.');
    }

    public function destroy(int $id)
    {
        $this->admin();
        $rate = DB::table('rate_cards')->where('id', $id)->first();
        abort_unless($rate, 404);
        if ($rate->is_active) {
            throw ValidationException::withMessages(['rate' => 'Tarif yang sedang aktif tidak bisa dihapus. Tambahkan tarif pengganti terlebih dahulu.']);
        }
        if (DB::table('rental_items')->where('rate_card_id', $id)->exists()) {
            throw ValidationException::withMessages(['rate' => 'Tarif sudah dipakai transaksi; riwayatnya harus tetap tersimpan.']);
        }

        DB::table('rate_cards')->where('id', $id)->delete();
        Audit::record('rate.deleted', 'rate_card', $id);

        return redirect()->route('rates.index')->with('success', 'Tarif yang belum dipakai dihapus.');
    }
}

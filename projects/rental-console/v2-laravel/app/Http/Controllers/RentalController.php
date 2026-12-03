<?php
// Rental lifecycle keeps payments append-only and prevents edits after a payment is recorded.
namespace App\Http\Controllers;

use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class RentalController extends Controller
{
    public function index(Request $request)
    {
        $listing = \App\Support\TableListing::resolve($request, [
            'rental_code' => 'r.rental_code', 'full_name' => 'c.full_name',
            'started_at' => 'r.started_at', 'due_at' => 'r.due_at',
            'rental_status' => 'r.rental_status', 'grand_total' => 'r.grand_total',
        ], 'started_at');
        $rentals = DB::table('rentals as r')->join('customers as c', 'c.id', '=', 'r.customer_id')
            ->orderBy($listing['column'], $listing['direction'])
            ->paginate($listing['perPage'], ['r.*', 'c.full_name'])->withQueryString();
        return view('rentals.index', compact('rentals', 'listing'));
    }

    public function create()
    {
        $customers = DB::table('customers')->orderBy('full_name')->get();
        $units = DB::table('console_units as u')->join('console_types as t', 't.id', '=', 'u.console_type_id')
            ->where('u.availability_status', 'available')->orderBy('t.type_name')
            ->get(['u.id', 'u.asset_code', 't.type_name']);
        return view('rentals.create', compact('customers', 'units'));
    }

    private function rentalRules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'console_unit_id' => 'required|exists:console_units,id',
            'started_at' => 'required|date|before_or_equal:now',
            'billing_unit' => 'required|in:hour,day',
            'quantity' => 'required|integer|min:1|max:720',
            'notes' => 'nullable|string|max:2000',
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rentalRules());
        $id = DB::transaction(function () use ($data) {
            $unit = DB::table('console_units')->where('id', $data['console_unit_id'])->lockForUpdate()->first();
            if (!$unit || $unit->availability_status !== 'available') {
                throw ValidationException::withMessages(['console_unit_id' => 'Unit sedang tidak tersedia.']);
            }
            $start = Carbon::parse($data['started_at']);
            $rate = $this->findRate($unit->console_type_id, $start);
            $billing = $data['billing_unit'];
            $quantity = (int) $data['quantity'];
            $period = $billing === 'day' ? 86400 : 3600;
            $price = (float) ($billing === 'day' ? $rate->daily_rate : $rate->hourly_rate);
            $subtotal = $price * $quantity;
            $due = $start->copy()->addSeconds($quantity * $period);
            $status = $due->isPast() ? 'overdue' : 'active';
            $code = 'RC-'.$start->format('Ymd').'-'.strtoupper(Str::random(6));

            $id = (int) DB::table('rentals')->insertGetId([
                'rental_code' => $code, 'customer_id' => $data['customer_id'], 'created_by' => auth()->id(),
                'started_at' => $start, 'due_at' => $due, 'rental_status' => $status,
                'subtotal' => $subtotal, 'discount_amount' => 0, 'deposit_amount' => $rate->deposit_amount,
                'late_fee' => 0, 'grand_total' => $subtotal, 'amount_paid' => 0,
                'notes' => $data['notes'] ?? null, 'created_at' => now(), 'updated_at' => now(),
            ]);
            DB::table('rental_items')->insert([
                'rental_id' => $id, 'console_unit_id' => $unit->id, 'rate_card_id' => $rate->id,
                'billing_unit' => $billing, 'quantity' => $quantity,
                'unit_rate' => $price, 'line_total' => $subtotal,
            ]);
            DB::table('console_units')->where('id', $unit->id)->update([
                'availability_status' => 'rented', 'updated_at' => now(),
            ]);
            Audit::record('rental.created', 'rental', $id, ['status' => $status]);

            return $id;
        });

        return redirect()->route('rentals.show', $id)->with('success', 'Rental berhasil dibuat.');
    }

    private function findRate(int $consoleTypeId, Carbon $start): object
    {
        $rate = DB::table('rate_cards')->where('console_type_id', $consoleTypeId)->where('is_active', 1)
            ->whereDate('effective_from', '<=', $start->toDateString())
            ->where(fn ($query) => $query->whereNull('effective_until')->orWhereDate('effective_until', '>=', $start->toDateString()))
            ->orderByDesc('effective_from')->first();
        if (!$rate) {
            throw ValidationException::withMessages(['console_unit_id' => 'Tarif unit belum tersedia pada tanggal mulai.']);
        }

        return $rate;
    }

    public function show(int $id)
    {
        $rental = DB::table('rentals as r')->join('customers as c', 'c.id', '=', 'r.customer_id')
            ->join('users as u', 'u.id', '=', 'r.created_by')->where('r.id', $id)
            ->first(['r.*', 'c.full_name', 'c.phone', 'c.address', 'u.full_name as staff_name']);
        abort_unless($rental, 404);
        $items = DB::table('rental_items as i')->join('console_units as u', 'u.id', '=', 'i.console_unit_id')
            ->join('console_types as t', 't.id', '=', 'u.console_type_id')->where('i.rental_id', $id)
            ->get(['i.*', 'u.asset_code', 't.type_name']);
        $payments = DB::table('payments')->where('rental_id', $id)->orderBy('id')->get();

        return view('rentals.show', compact('rental', 'items', 'payments'));
    }

    public function edit(int $id)
    {
        $rental = DB::table('rentals')->where('id', $id)->first();
        abort_unless($rental, 404);
        abort_unless(in_array($rental->rental_status, ['active', 'overdue'], true), 422);
        abort_if((float) $rental->amount_paid > 0 || DB::table('payments')->where('rental_id', $id)->exists(), 422, 'Transaksi yang sudah dibayar tidak dapat diedit.');
        $item = DB::table('rental_items')->where('rental_id', $id)->first();
        abort_unless($item, 422);
        $customers = DB::table('customers')->orderBy('full_name')->get();
        $units = DB::table('console_units as u')->join('console_types as t', 't.id', '=', 'u.console_type_id')
            ->where(function ($query) use ($item) {
                $query->where('u.availability_status', 'available')->orWhere('u.id', $item->console_unit_id);
            })->orderBy('t.type_name')->get(['u.id', 'u.asset_code', 't.type_name']);
        return view('rentals.edit', compact('rental', 'item', 'customers', 'units'));
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate($this->rentalRules());
        DB::transaction(function () use ($data, $id) {
            $rental = DB::table('rentals')->where('id', $id)->lockForUpdate()->first();
            abort_unless($rental, 404);
            if (!in_array($rental->rental_status, ['active', 'overdue'], true)
                || (float) $rental->amount_paid > 0
                || DB::table('payments')->where('rental_id', $id)->exists()) {
                throw ValidationException::withMessages(['rental' => 'Transaksi selesai atau sudah dibayar tidak dapat diedit.']);
            }
            $item = DB::table('rental_items')->where('rental_id', $id)->first();
            abort_unless($item, 422);
            $oldUnit = DB::table('console_units')->where('id', $item->console_unit_id)->lockForUpdate()->first();
            $newUnit = DB::table('console_units')->where('id', $data['console_unit_id'])->lockForUpdate()->first();
            if (!$newUnit || ((int) $newUnit->id !== (int) $item->console_unit_id && $newUnit->availability_status !== 'available')) {
                throw ValidationException::withMessages(['console_unit_id' => 'Pilih unit yang tersedia.']);
            }
            $start = Carbon::parse($data['started_at']);
            $rate = $this->findRate($newUnit->console_type_id, $start);
            $period = $data['billing_unit'] === 'day' ? 86400 : 3600;
            $quantity = (int) $data['quantity'];
            $price = (float) ($data['billing_unit'] === 'day' ? $rate->daily_rate : $rate->hourly_rate);
            $subtotal = $price * $quantity;
            $due = $start->copy()->addSeconds($period * $quantity);
            $status = $due->isPast() ? 'overdue' : 'active';

            DB::table('rentals')->where('id', $id)->update([
                'customer_id' => $data['customer_id'], 'started_at' => $start, 'due_at' => $due,
                'rental_status' => $status, 'subtotal' => $subtotal, 'grand_total' => $subtotal,
                'deposit_amount' => $rate->deposit_amount, 'notes' => $data['notes'] ?? null,
                'updated_at' => now(),
            ]);
            DB::table('rental_items')->where('id', $item->id)->update([
                'console_unit_id' => $newUnit->id, 'rate_card_id' => $rate->id,
                'billing_unit' => $data['billing_unit'], 'quantity' => $quantity,
                'unit_rate' => $price, 'line_total' => $subtotal,
            ]);
            if ((int) $oldUnit->id !== (int) $newUnit->id) {
                DB::table('console_units')->where('id', $oldUnit->id)->update(['availability_status' => 'available', 'updated_at' => now()]);
                DB::table('console_units')->where('id', $newUnit->id)->update(['availability_status' => 'rented', 'updated_at' => now()]);
            }
            Audit::record('rental.updated', 'rental', $id, ['status' => $status]);
        });

        return redirect()->route('rentals.show', $id)->with('success', 'Transaksi diperbarui.');
    }

    public function cancel(int $id)
    {
        DB::transaction(function () use ($id) {
            $rental = DB::table('rentals')->where('id', $id)->lockForUpdate()->first();
            abort_unless($rental, 404);
            if (!in_array($rental->rental_status, ['active', 'overdue'], true)
                || (float) $rental->amount_paid > 0
                || DB::table('payments')->where('rental_id', $id)->exists()) {
                throw ValidationException::withMessages(['rental' => 'Transaksi yang sudah dibayar atau selesai tidak bisa dibatalkan.']);
            }
            $unitIds = DB::table('rental_items')->where('rental_id', $id)->pluck('console_unit_id');
            DB::table('rentals')->where('id', $id)->update(['rental_status' => 'cancelled', 'updated_at' => now()]);
            DB::table('console_units')->whereIn('id', $unitIds)->where('availability_status', 'rented')
                ->update(['availability_status' => 'available', 'updated_at' => now()]);
            Audit::record('rental.cancelled', 'rental', $id);
        });

        return redirect()->route('rentals.show', $id)->with('success', 'Transaksi dibatalkan dan unit dilepas; catatan tetap tersimpan.');
    }

    public function payment(Request $request, int $id)
    {
        $data = $request->validate([
            'amount' => 'required|numeric|min:1|max:999999999',
            'payment_method' => 'required|in:cash,transfer,qris,debit,other',
            'reference_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:255',
        ]);
        DB::transaction(function () use ($data, $id) {
            $rental = DB::table('rentals')->where('id', $id)->lockForUpdate()->first();
            abort_unless($rental, 404);
            abort_unless(in_array($rental->rental_status, ['active', 'overdue'], true), 422);
            $balance = (float) $rental->grand_total - (float) $rental->amount_paid;
            if ((float) $data['amount'] > $balance) {
                throw ValidationException::withMessages(['amount' => 'Pembayaran melebihi sisa tagihan.']);
            }
            DB::table('payments')->insert([
                'rental_id' => $id, 'received_by' => auth()->id(),
                'payment_method' => $data['payment_method'], 'amount' => $data['amount'],
                'reference_number' => $data['reference_number'] ?? null,
                'paid_at' => now(), 'notes' => $data['notes'] ?? null,
            ]);
            DB::table('rentals')->where('id', $id)->increment('amount_paid', (float) $data['amount']);
            Audit::record('payment.recorded', 'rental', $id, ['amount' => (float) $data['amount']]);
        });

        return back()->with('success', 'Pembayaran dicatat.');
    }

    public function returnUnit(int $id)
    {
        DB::transaction(function () use ($id) {
            $rental = DB::table('rentals')->where('id', $id)->lockForUpdate()->first();
            abort_unless($rental, 404);
            abort_unless(in_array($rental->rental_status, ['active', 'overdue'], true), 422);
            $items = DB::table('rental_items')->where('rental_id', $id)->get();
            $seconds = max(1, now()->diffInSeconds(Carbon::parse($rental->started_at)));
            $actual = 0.0;
            foreach ($items as $item) {
                $period = $item->billing_unit === 'day' ? 86400 : 3600;
                $billed = (int) ceil($seconds / $period);
                $actual += max((float) $item->line_total, $billed * (float) $item->unit_rate);
            }
            $lateFee = max(0, $actual - (float) $rental->subtotal);
            DB::table('rentals')->where('id', $id)->update([
                'returned_at' => now(), 'rental_status' => 'returned', 'late_fee' => $lateFee,
                'grand_total' => (float) $rental->subtotal + $lateFee, 'updated_at' => now(),
            ]);
            $unitIds = $items->pluck('console_unit_id');
            DB::table('console_units')->whereIn('id', $unitIds)->update(['availability_status' => 'available', 'updated_at' => now()]);
            Audit::record('rental.returned', 'rental', $id, ['late_fee' => $lateFee]);
        });

        return back()->with('success', 'Pengembalian dicatat dan status unit diperbarui.');
    }
}

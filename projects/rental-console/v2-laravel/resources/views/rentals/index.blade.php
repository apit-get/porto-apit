{{-- Paginated transaction history with sortable table fields. --}}
@extends('layouts.app')
@section('title','Transaksi')
@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h2">Transaksi rental</h1>
    <a class="btn btn-success" href="{{ route('rentals.create') }}">+ Rental baru</a>
</div>
<div class="card p-4">
    @include('components.table-controls', ['listing' => $listing, 'sortOptions' => ['rental_code'=>'Kode rental','full_name'=>'Nama penyewa','started_at'=>'Mulai','due_at'=>'Jatuh tempo','rental_status'=>'Status','grand_total'=>'Total']])
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Kode</th><th>Penyewa</th><th>Mulai</th><th>Jatuh tempo</th><th>Status</th><th>Total</th></tr></thead>
            <tbody>
            @forelse($rentals as $r)
                <tr>
                    <td><a href="{{ route('rentals.show',$r->id) }}">{{ $r->rental_code }}</a></td>
                    <td>{{ $r->full_name }}</td><td>{{ $r->started_at }}</td><td>{{ $r->due_at }}</td>
                    <td>{{ ucfirst($r->rental_status) }}</td><td>Rp {{ number_format($r->grand_total,0,',','.') }}</td>
                </tr>
            @empty
                <tr><td colspan="6">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $rentals->links() }}
</div>
@endsection

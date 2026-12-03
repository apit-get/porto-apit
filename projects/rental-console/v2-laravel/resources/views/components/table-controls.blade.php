{{-- Shared sorting and page-size controls for data tables. --}}
<form method="get" action="{{ request()->url() }}" class="row g-2 align-items-end mb-3">
    @foreach(request()->except(['sort','direction','per_page','page']) as $name => $value)
        @if(is_scalar($value))<input type="hidden" name="{{ $name }}" value="{{ $value }}">@endif
    @endforeach
    <div class="col-12 col-sm-auto">
        <label class="form-label mb-1" for="table-sort">Urutkan berdasarkan</label>
        <select class="form-select form-select-sm" id="table-sort" name="sort">
            @foreach($sortOptions as $key => $label)
                <option value="{{ $key }}" @selected($listing['sort'] === $key)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-sm-auto">
        <label class="form-label mb-1" for="table-direction">Arah</label>
        <select class="form-select form-select-sm" id="table-direction" name="direction">
            <option value="asc" @selected($listing['direction'] === 'asc')>A-Z / terkecil</option>
            <option value="desc" @selected($listing['direction'] === 'desc')>Z-A / terbesar</option>
        </select>
    </div>
    <div class="col-6 col-sm-auto">
        <label class="form-label mb-1" for="table-page-size">Baris per halaman</label>
        <select class="form-select form-select-sm" id="table-page-size" name="per_page">
            @foreach([25, 50, 100, 200] as $size)
                <option value="{{ $size }}" @selected($listing['perPage'] === $size)>{{ $size }} baris</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-sm btn-primary">Terapkan</button></div>
</form>

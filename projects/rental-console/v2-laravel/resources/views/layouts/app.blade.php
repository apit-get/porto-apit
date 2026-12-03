{{-- Shared Bootstrap layout and navigation. Add menu links here. --}}
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rental Console') · Rental Console</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6fa; }
        .navbar { background: #111a2d; }
        .brand-accent { color: #72d5bf; }
        .card { border: 1px solid #e5eaf1; box-shadow: 0 8px 28px #17203308; }
        .bar-wrap { height: 150px; background: #eef3f5; border-radius: .5rem; display: flex; align-items: end; overflow: hidden; }
        .bar-fill { width: 100%; min-height: 4px; background: #087f6b; border-radius: .5rem .5rem 0 0; }
        .print-paper { max-width: 780px; margin: 1.5rem auto; padding: 2rem; background: #fff; }
        .table td, .table th { vertical-align: middle; }
        @media print {
            .navbar, .no-print, footer { display: none !important; }
            .print-paper { max-width: none; margin: 0; padding: 0; }
        }
    </style>
    @stack('head')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark mb-4">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                RENTAL<span class="brand-accent">CONSOLE</span>
            </a>
            <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav me-auto">
                    @auth
                        <li class="nav-item"><a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('units.index') }}">Inventaris</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('unit-status') }}">Status Sewa</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('customers.index') }}">Penyewa</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('rentals.index') }}">Transaksi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.password') }}">Ganti password</a></li>

                        @if(auth()->user()->role()->value('role_key') === 'admin')
                            <li class="nav-item"><a class="nav-link" href="{{ route('rates.index') }}">Tarif</a></li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('staff.index') }}">Pengguna</a></li>
                        @endif
                    @endauth
                </ul>

                @auth
                    <div class="text-light me-3">{{ auth()->user()->full_name }}</div>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">Keluar</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container-fluid px-lg-5 pb-5">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-secondary small py-4">
        Rental Console · Bootstrap & Laravel Demo · SQL CRUD by Ceng Afit Afrizal™️
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

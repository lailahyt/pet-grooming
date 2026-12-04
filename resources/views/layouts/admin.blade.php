<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('judul', 'Admin') · {{ config('grooming.nama_usaha') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>

<body>
    @php
        $menu = [
            ['admin.booking.*', 'admin.booking.index', 'bi-calendar-check', 'Booking'],
            ['admin.layanan.*', 'admin.layanan.index', 'bi-scissors', 'Layanan'],
            ['admin.slot.*', 'admin.slot.index', 'bi-calendar-x', 'Tutup Slot'],
            ['admin.pengaturan.*', 'admin.pengaturan.edit', 'bi-gear', 'Pengaturan'],
        ];
    @endphp

    <div class="d-md-flex">
        {{-- Menu samping (komputer) --}}
        <aside class="admin-side d-none d-md-flex flex-column p-3">
            <a class="brand mb-4 px-2" href="{{ route('admin.booking.index') }}">{{ config('grooming.nama_usaha') }}</a>
            <nav class="d-grid gap-1">
                @foreach ($menu as [$pola, $rute, $ikon, $teks])
                    <a class="nav-item-a {{ request()->routeIs($pola) ? 'active' : '' }}" href="{{ route($rute) }}">
                        <i class="bi {{ $ikon }}"></i> {{ $teks }}
                    </a>
                @endforeach
            </nav>
            <div class="mt-auto">
                <div class="small px-2 mb-2">{{ auth()->user()->email }}</div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-primary w-100" type="submit">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="grow min-w-0">
            {{-- Bar atas (HP) --}}
            <header class="d-md-none d-flex align-items-center justify-content-between px-3 py-2">
                <a class="brand" href="{{ route('admin.booking.index') }}">{{ config('grooming.nama_usaha') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-primary btn-sm px-3" style="min-height:40px"
                        type="submit">Keluar</button>
                </form>
            </header>

            <main class="admin-main container-fluid px-3 px-md-4 py-3">
                @if (session('sukses'))
                    <div class="alert alert-ok">{{ session('sukses') }}</div>
                @endif
                @if (session('galat'))
                    <div class="alert alert-error">{{ session('galat') }}</div>
                @endif

                @yield('isi')
            </main>
        </div>
    </div>

    {{-- Navigasi bawah layar (HP) --}}
    <nav class="bottom-nav d-md-none" aria-label="Menu admin">
        @foreach ($menu as [$pola, $rute, $ikon, $teks])
            <a class="{{ request()->routeIs($pola) ? 'active' : '' }}" href="{{ route($rute) }}">
                <i class="bi {{ $ikon }}"></i>{{ $teks }}
            </a>
        @endforeach
    </nav>

    <script src="{{ asset('js/tanggal.js') }}"></script>
    @stack('scripts')
</body>

</html>

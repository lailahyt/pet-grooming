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
    @include('partials.flash')
    @include('partials.modal-konfirmasi')

    @php
        $menu = [
            ['admin.booking.*', 'admin.booking.index', 'bi-calendar-check', 'Booking'],
            ['admin.layanan.*', 'admin.layanan.index', 'bi-scissors', 'Layanan'],
            ['admin.slot.*', 'admin.slot.index', 'bi-calendar-x', 'Tutup Slot'],
            ['admin.pengaturan.*', 'admin.pengaturan.edit', 'bi-gear', 'Pengaturan'],
        ];
        $user = auth()->user();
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
        </aside>

        <div class="admin-body">
            {{-- Bar atas: nama usaha (HP) dan akun admin (semua ukuran) --}}
            <header class="admin-topbar d-flex align-items-center px-3 px-md-4 py-2">
                <a class="brand d-md-none"
                    href="{{ route('admin.booking.index') }}">{{ config('grooming.nama_usaha') }}</a>

                <div class="dropdown ms-auto">
                    <button class="user-chip" type="button" data-bs-toggle="dropdown" aria-expanded="false"
                        aria-label="Menu akun">
                        <span class="avatar">{{ strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                        <span class="d-none d-md-block text-start lh-sm">
                            <span class="d-block fw-semibold">{{ $user->name }}</span>
                            <span class="d-block small">{{ $user->email }}</span>
                        </span>
                        <i class="bi bi-chevron-down small d-none d-md-inline"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end menu-user">
                        <li class="px-3 py-2 d-md-none">
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="small">{{ $user->email }}</div>
                        </li>
                        <li class="d-md-none">
                            <hr class="dropdown-divider">
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item">
                                    <i class="bi bi-box-arrow-right me-2"></i>Keluar
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            <main class="admin-main container-fluid px-3 px-md-4 pt-3">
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/tanggal.js') }}"></script>
    <script src="{{ asset('js/toast.js') }}"></script>
    <script src="{{ asset('js/konfirmasi.js') }}"></script>
    @stack('scripts')
</body>

</html>

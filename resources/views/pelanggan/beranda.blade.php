@extends('layouts.pelanggan')

@section('isi')
    <section class="py-4">
        <div class="container">
            <h1>Grooming kucing, booking tanpa chat.</h1>
            <p class="fs-5 mb-4" style="max-width:520px">
                Lihat jam yang masih kosong, pilih, dan langsung terkonfirmasi. Tidak perlu menunggu balasan admin.
            </p>
            <div class="d-grid gap-2 d-md-flex">
                <a class="btn btn-primary px-4" href="{{ route('booking.form') }}">Booking Sekarang</a>
                <a class="btn btn-outline-primary px-4" href="{{ url('/cek-booking') }}">Cek Booking</a>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <h2 class="mb-3">Layanan</h2>
            @if ($layanan->isEmpty())
                <div class="card">
                    <div class="card-body">Belum ada layanan yang tersedia saat ini.</div>
                </div>
            @else
                <div class="row g-3">
                    @foreach ($layanan as $l)
                        <div class="col-12 col-md-4">
                            <div class="card h-100">
                                <div class="card-body">
                                    <h3 class="h5 mb-1">{{ $l->nama }}</h3>
                                    <div class="d-flex justify-content-between align-items-baseline">
                                        <span class="text-muted-c small">{{ $l->durasi_menit }} menit</span>
                                        <span class="harga">Rp{{ number_format($l->harga, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <section class="py-4 bg-surface">
        <div class="container">
            <h2 class="mb-3">Cara kerjanya</h2>
            <ol class="langkah list-unstyled m-0 d-grid gap-3">
                <li class="d-flex align-items-center gap-3"><span class="no">1</span> Pilih layanan</li>
                <li class="d-flex align-items-center gap-3"><span class="no">2</span> Pilih tanggal dan jam yang kosong
                </li>
                <li class="d-flex align-items-center gap-3"><span class="no">3</span> Selesai, kode booking langsung
                    muncul</li>
            </ol>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <h2>Jam operasional</h2>
            <p>Setiap hari, {{ substr($pengaturan->jam_buka, 0, 5) }} sampai {{ substr($pengaturan->jam_tutup, 0, 5) }}.</p>
            <div class="d-grid gap-2 d-md-flex">
                <a class="btn btn-primary px-4" href="{{ route('booking.form') }}">Booking Sekarang</a>
                <a class="btn btn-outline-primary px-4" href="{{ url('/cek-booking') }}">Cek Booking</a>
                <a class="btn btn-outline-primary px-4" target="_blank" rel="noopener"
                    href="https://wa.me/{{ config('grooming.admin_wa') }}">Chat WA Admin</a>
            </div>
        </div>
    </section>
@endsection

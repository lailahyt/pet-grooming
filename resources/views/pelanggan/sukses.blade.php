@extends('layouts.pelanggan')

@section('judul', 'Booking Berhasil · ' . config('grooming.nama_usaha'))

@section('isi')
    <div class="container form-wrap py-4 text-center">
        <div class="mx-auto mb-3 d-grid rounded-circle text-white"
            style="width:72px;height:72px;background:var(--ok);place-items:center;font-size:36px" aria-hidden="true">✓</div>

        <h1 class="mb-2">Booking berhasil</h1>
        <p class="text-muted-c mb-4">Jadwalmu sudah terkonfirmasi. Simpan kode booking di bawah ini.</p>

        <div class="card text-start mb-4">
            <div class="card-body">
                <div class="text-center mb-3">
                    <div class="text-muted-c small">Kode booking</div>
                    <div class="fw-bold" style="font-family:var(--font-judul);font-size:2rem;letter-spacing:.05em">
                        {{ $booking->kode }}
                    </div>
                </div>

                <dl class="row mb-0">
                    <dt class="col-5 fw-semibold">Nama kucing</dt>
                    <dd class="col-7">{{ $booking->nama_kucing }}</dd>

                    <dt class="col-5 fw-semibold">Layanan</dt>
                    <dd class="col-7">{{ $booking->layanan->nama }}</dd>

                    <dt class="col-5 fw-semibold">Tanggal</dt>
                    <dd class="col-7">{{ $booking->tanggal->translatedFormat('l, d F Y') }}</dd>

                    <dt class="col-5 fw-semibold">Jam</dt>
                    <dd class="col-7 mb-0">{{ substr($booking->jam_mulai, 0, 5) }} –
                        {{ substr($booking->jam_selesai, 0, 5) }}</dd>
                </dl>
            </div>
        </div>

        <div class="d-grid gap-2">
            <a class="btn btn-primary" target="_blank" rel="noopener" href="{{ $linkWa }}">Kirim ke WA Admin</a>
            <a class="btn btn-outline-danger" href="{{ url('/cek-booking?kode=' . $booking->kode) }}">Batalkan Booking</a>
            <a class="btn btn-outline-primary" href="{{ route('beranda') }}">Kembali ke Beranda</a>
        </div>
    </div>
@endsection

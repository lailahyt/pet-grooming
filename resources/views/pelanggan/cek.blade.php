@extends('layouts.pelanggan')

@section('judul', 'Cek Booking · ' . config('grooming.nama_usaha'))

@section('isi')
    <div class="container form-wrap py-3">
        <h1 class="mb-3">Cek Booking</h1>
        <p class="text-muted-c">Masukkan kode booking dan nomor WA yang kamu pakai saat memesan.</p>

        @if ($errors->has('umum'))
            <div class="alert alert-error">{{ $errors->first('umum') }}</div>
        @endif
        @if (!empty($sukses))
            <div class="alert alert-ok">{{ $sukses }}</div>
        @endif
        @if (!empty($galat))
            <div class="alert alert-error">{{ $galat }}</div>
        @endif

        <form method="POST" action="{{ route('cek.proses') }}" class="mb-4" novalidate>
            @csrf
            <div class="mb-3">
                <label class="form-label" for="kode">Kode booking</label>
                <input class="form-control @error('kode') is-invalid @enderror" type="text" id="kode" name="kode"
                    value="{{ old('kode', $kode) }}" placeholder="GRM-XXXX" autocapitalize="characters" required>
                @error('kode')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label" for="no_wa">No HP/WA</label>
                <input class="form-control @error('no_wa') is-invalid @enderror" type="tel" inputmode="numeric"
                    id="no_wa" name="no_wa" value="{{ old('no_wa', $noWa) }}" placeholder="08123456789" required>
                @error('no_wa')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary w-100">Cek Booking</button>
        </form>

        @if ($booking)
            <div class="card mb-3">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <div class="text-muted-c small">Kode booking</div>
                            <div class="fw-bold fs-4" style="font-family:var(--font-judul)">{{ $booking->kode }}</div>
                        </div>
                        @include('partials.badge-status', ['status' => $booking->status])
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

            @if ($bisaBatal)
                <form method="POST" action="{{ route('booking.batal', $booking->kode) }}"
                    data-konfirmasi="Booking {{ $booking->kode }} akan dibatalkan dan jamnya bisa dipesan orang lain."
                    data-judul="Batalkan booking?" data-tombol="Ya, batalkan" data-gaya="danger">
                    @csrf
                    <input type="hidden" name="no_wa" value="{{ $noWa }}">
                    <button type="submit" class="btn btn-outline-danger w-100">Batalkan Booking</button>
                </form>
                <p class="text-muted-c small mt-2">Pembatalan bisa dilakukan sampai {{ $batas }} jam sebelum jadwal.
                </p>
            @elseif ($booking->status === 'terkonfirmasi')
                <div class="bg-surface rounded-3 p-3 mb-3 small">
                    Batas pembatalan ({{ $batas }} jam sebelum jadwal) sudah lewat.
                    Silakan hubungi admin lewat WA.
                </div>
                <a class="btn btn-primary w-100" target="_blank" rel="noopener" href="{{ $linkWa }}">Hubungi Admin
                    lewat WA</a>
            @endif
        @endif
    </div>
@endsection

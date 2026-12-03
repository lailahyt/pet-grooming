@extends('layouts.pelanggan')

@section('judul', 'Booking · ' . config('grooming.nama_usaha'))
@section('body-class', 'has-sticky')

@php
    $oldRas = old('ras');
    $rasLainnya = $oldRas === 'Lainnya';
@endphp

@section('isi')
    <div class="container form-wrap py-3">
        <h1 class="mb-3">Booking</h1>

        <div class="bg-surface rounded-3 p-3 small mb-4">
            Harap datang tepat waktu. Jika telat atau tidak jadi datang, mohon batalkan lewat sistem
            atau hubungi admin agar jam bisa dipakai pelanggan lain.
        </div>

        @if ($errors->has('jam_mulai_penuh'))
            <div class="alert alert-error">{{ $errors->first('jam_mulai_penuh') }}</div>
        @endif

        <form id="form-booking" method="POST" action="{{ url('/booking') }}" data-slot-url="{{ url('/slot') }}"
            data-old-jam="{{ old('jam_mulai') }}" novalidate>
            @csrf

            {{-- 1. Data kucing dan owner --}}
            <section class="mb-4">
                <h2 class="mb-3">1. Data kucing dan owner</h2>

                <div class="mb-3">
                    <label class="form-label" for="nama_kucing">Nama kucing</label>
                    <input class="form-control @error('nama_kucing') is-invalid @enderror" type="text" id="nama_kucing"
                        name="nama_kucing" value="{{ old('nama_kucing') }}" required>
                    @error('nama_kucing')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="owner">Owner</label>
                    <input class="form-control @error('owner') is-invalid @enderror" type="text" id="owner"
                        name="owner" value="{{ old('owner') }}" required>
                    @error('owner')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="ras">Jenis ras</label>
                    <select class="form-select @error('ras') is-invalid @enderror" id="ras" name="ras" required>
                        <option value="">Pilih ras</option>
                        @foreach ($daftarRas as $r)
                            <option value="{{ $r }}" @selected($oldRas === $r)>{{ $r }}</option>
                        @endforeach
                        <option value="Lainnya" @selected($rasLainnya)>Lainnya</option>
                    </select>
                    @error('ras')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3" id="ras-lainnya-wrap" @if (!$rasLainnya) hidden @endif>
                    <label class="form-label" for="ras_lainnya">Tulis jenis rasnya</label>
                    <input class="form-control @error('ras_lainnya') is-invalid @enderror" type="text" id="ras_lainnya"
                        name="ras_lainnya" value="{{ old('ras_lainnya') }}">
                    @error('ras_lainnya')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="no_wa">No HP/WA</label>
                    <input class="form-control @error('no_wa') is-invalid @enderror" type="tel" inputmode="numeric"
                        id="no_wa" name="no_wa" value="{{ old('no_wa') }}" placeholder="08123456789" required>
                    @error('no_wa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="instagram">Instagram <span
                            class="text-muted-c fw-normal">(opsional)</span></label>
                    <input class="form-control @error('instagram') is-invalid @enderror" type="text" id="instagram"
                        name="instagram" value="{{ old('instagram') }}" placeholder="@namaakun">
                    @error('instagram')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label" for="catatan">Catatan <span
                            class="text-muted-c fw-normal">(opsional)</span></label>
                    <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan"
                        placeholder="Contoh: kucing agresif atau punya kutu">{{ old('catatan') }}</textarea>
                    @error('catatan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </section>

            {{-- 2. Layanan --}}
            <section class="mb-4">
                <h2 class="mb-3">2. Layanan</h2>

                @if ($layanan->isEmpty())
                    <div class="bg-surface rounded-3 p-3">Belum ada layanan yang tersedia saat ini.</div>
                @else
                    <div class="d-grid gap-2">
                        @foreach ($layanan as $l)
                            <div>
                                <input type="radio" class="btn-check" name="layanan_id" id="layanan-{{ $l->id }}"
                                    value="{{ $l->id }}" autocomplete="off" @checked((string) old('layanan_id') === (string) $l->id) required>
                                <label class="layanan-kartu" for="layanan-{{ $l->id }}">
                                    <span>
                                        <span class="fw-semibold d-block">{{ $l->nama }}</span>
                                        <span class="text-muted-c small">{{ $l->durasi_menit }} menit ·
                                            Rp{{ number_format($l->harga, 0, ',', '.') }}</span>
                                    </span>
                                    <span class="centang" aria-hidden="true">✓</span>
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif
                @error('layanan_id')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </section>

            {{-- 3. Jadwal --}}
            <section class="mb-4">
                <h2 class="mb-3">3. Jadwal</h2>

                <div class="mb-2">
                    <label class="form-label" for="tanggal">Tanggal</label>
                    <input class="form-control @error('tanggal') is-invalid @enderror" type="date" id="tanggal"
                        name="tanggal" value="{{ old('tanggal') }}" min="{{ now()->toDateString() }}" required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="fw-semibold mb-3" id="hari-teks" style="min-height:24px" aria-live="polite"></div>

                <div class="form-label">Jam</div>
                <div class="legenda d-flex flex-wrap gap-3 mb-2">
                    <span><i></i>Tersedia</span>
                    <span><i class="l-pilih"></i>Dipilih</span>
                    <span><i class="l-penuh"></i>Penuh</span>
                </div>

                <div class="row row-cols-4 row-cols-md-6 g-2" id="jam-grid" aria-live="polite">
                    <div class="col-12 jam-pesan">Pilih layanan dan tanggal dulu.</div>
                </div>

                <input type="hidden" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai') }}">
                @error('jam_mulai')
                    <div class="text-danger small mt-2">{{ $message }}</div>
                @enderror
            </section>

            <div class="sticky-bar">
                <button type="submit" class="btn btn-primary" id="btn-kirim" disabled>Kirim Booking</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/booking.js') }}"></script>
@endpush

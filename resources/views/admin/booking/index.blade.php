@extends('layouts.admin')

@section('judul', 'Booking')

@section('isi')
    <h1 class="mb-3">Booking</h1>

    {{-- Filter --}}
    <form method="GET" action="{{ route('admin.booking.index') }}" class="row g-2 mb-3">
        <div class="col-12 col-md-3">
            <label class="form-label" for="tanggal">Tanggal</label>
            <input class="form-control" type="date" id="tanggal" name="tanggal" value="{{ $tanggal->toDateString() }}">
        </div>
        <div class="col-12 col-md-5">
            <label class="form-label" for="q">Cari nama kucing atau owner</label>
            <input class="form-control" type="search" id="q" name="q" value="{{ $q }}"
                placeholder="Contoh: nama kucing">
        </div> 
        <div class="col-12 col-md-4 d-flex align-items-end gap-2">
            <button class="btn btn-primary grow" type="submit">Terapkan</button>
            <a class="btn btn-outline-primary" href="{{ route('admin.booking.index') }}">Hari ini</a>
        </div>
    </form>

    <div class="fw-semibold mb-3">{{ $tanggal->translatedFormat('l, d F Y') }}</div>

    {{-- Ringkasan --}}
    <div class="row g-2 mb-4">
        <div class="col-4">
            <div class="ringkas">
                <div class="angka">{{ $ringkasan['aktif'] }}</div>
                <div class="label">{{ $hariIni ? 'Booking Hari Ini' : 'Booking' }}</div>
            </div>
        </div>
        <div class="col-4">
            <div class="ringkas">
                <div class="angka">{{ $ringkasan['selesai'] }}</div>
                <div class="label">Selesai</div>
            </div>
        </div>
        <div class="col-4">
            <div class="ringkas">
                <div class="angka">{{ $ringkasan['batal'] }}</div>
                <div class="label">Dibatalkan</div>
            </div>
        </div>
    </div>

    @if ($daftar->isEmpty())
        <div class="bg-surface rounded-3 p-4 text-center">
            @if ($q !== '')
                Tidak ada booking yang cocok dengan "{{ $q }}" pada tanggal ini.
            @else
                Belum ada booking pada tanggal ini.
            @endif
        </div>
    @else
        {{-- Komputer: tabel --}}
        <div class="d-none d-md-block table-responsive">
            <table class="table tabel-booking">
                <thead>
                    <tr>
                        <th>Jam</th>
                        <th>Kucing</th>
                        <th>Owner</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftar as $b)
                        <tr>
                            <td class="fw-bold">{{ substr($b->jam_mulai, 0, 5) }}</td>
                            <td>{{ $b->nama_kucing }}</td>
                            <td>{{ $b->owner }}</td>
                            <td>{{ $b->layanan->nama }}</td>
                            <td>@include('partials.badge-status', ['status' => $b->status])</td>
                            <td class="text-end">
                                <a class="btn btn-outline-primary btn-sm px-3" style="min-height:40px"
                                    href="{{ route('admin.booking.show', $b) }}">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- HP: kartu --}}
        <div class="d-md-none d-grid gap-2">
            @foreach ($daftar as $b)
                <a class="b-card" href="{{ route('admin.booking.show', $b) }}">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div class="b-jam">{{ substr($b->jam_mulai, 0, 5) }}</div>
                        @include('partials.badge-status', ['status' => $b->status])
                    </div>
                    <div class="fw-semibold">{{ $b->nama_kucing }} <span class="fw-normal">· {{ $b->owner }}</span>
                    </div>
                    <div class="small">{{ $b->layanan->nama }}</div>
                </a>
            @endforeach
        </div>
    @endif
@endsection

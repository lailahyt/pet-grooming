@php
    $peta = [
        'terkonfirmasi' => ['badge-ok', 'Terkonfirmasi'],
        'selesai' => ['badge-selesai', 'Selesai'],
        'dibatalkan' => ['badge-batal', 'Dibatalkan'],
    ];
    [$kelas, $teks] = $peta[$status] ?? ['badge-selesai', ucfirst($status)];
@endphp
<span class="badge-status {{ $kelas }}">{{ $teks }}</span>

<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Layanan;
use App\Models\Pengaturan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin demo
        User::create([
            'name' => 'Admin Grooming',
            'email' => 'admin@grooming.test',
            'password' => Hash::make('password'),
        ]);

        // Pengaturan (satu baris)
        Pengaturan::create([
            'jam_buka' => '09:00',
            'jam_tutup' => '17:00',
            'jumlah_groomer' => 2,
            'batas_batal_jam' => 3,
        ]);

        // Layanan
        $layanan = [
            'Mandi Biasa'      => Layanan::create(['nama' => 'Mandi Biasa', 'harga' => 50000, 'durasi_menit' => 60]),
            'Mandi Anti Jamur' => Layanan::create(['nama' => 'Mandi Anti Jamur', 'harga' => 75000, 'durasi_menit' => 90]),
            'Grooming Lengkap' => Layanan::create(['nama' => 'Grooming Lengkap', 'harga' => 120000, 'durasi_menit' => 120]),
        ];

        // Booking contoh. 'hari' = berapa hari dari hari ini.
        // Maksimal 2 booking yang tumpang tindih (sesuai 2 groomer).
        $contoh = [
            // Hari +1: 10.00 dan 10.30 penuh
            ['hari' => 1, 'jam' => '10:00', 'layanan' => 'Mandi Biasa',      'kucing' => 'Mochi',  'owner' => 'Rina',   'ras' => 'Persia',     'wa' => '6281200000001'],
            ['hari' => 1, 'jam' => '10:00', 'layanan' => 'Mandi Biasa',      'kucing' => 'Luna',   'owner' => 'Bayu',   'ras' => 'Anggora',    'wa' => '6281200000002'],
            ['hari' => 1, 'jam' => '13:00', 'layanan' => 'Grooming Lengkap', 'kucing' => 'Oreo',   'owner' => 'Sinta',  'ras' => 'Domestik',   'wa' => '6281200000003'],
            // Hari +2: 09.30 sampai 10.30 penuh
            ['hari' => 2, 'jam' => '09:00', 'layanan' => 'Mandi Anti Jamur', 'kucing' => 'Simba',  'owner' => 'Dewi',   'ras' => 'Maine Coon', 'wa' => '6281200000004'],
            ['hari' => 2, 'jam' => '09:30', 'layanan' => 'Mandi Biasa',      'kucing' => 'Nala',   'owner' => 'Fajar',  'ras' => 'British Shorthair', 'wa' => '6281200000005'],
            // Hari +3: 11.30 sampai 13.00 penuh
            ['hari' => 3, 'jam' => '11:00', 'layanan' => 'Grooming Lengkap', 'kucing' => 'Milo',   'owner' => 'Andi',   'ras' => 'Persia',     'wa' => '6281200000006'],
            ['hari' => 3, 'jam' => '11:30', 'layanan' => 'Mandi Anti Jamur', 'kucing' => 'Cleo',   'owner' => 'Putri',  'ras' => 'Domestik',   'wa' => '6281200000007'],
            ['hari' => 3, 'jam' => '15:00', 'layanan' => 'Mandi Biasa',      'kucing' => 'Garfield', 'owner' => 'Hendra', 'ras' => 'Domestik',   'wa' => '6281200000008'],
        ];

        foreach ($contoh as $i => $b) {
            $tanggal = now()->addDays($b['hari'])->toDateString();
            $svc = $layanan[$b['layanan']];
            $mulai = Carbon::parse("$tanggal {$b['jam']}");

            Booking::create([
                'kode' => 'GRM-A10' . ($i + 1),
                'nama_kucing' => $b['kucing'],
                'owner' => $b['owner'],
                'ras' => $b['ras'],
                'layanan_id' => $svc->id,
                'tanggal' => $tanggal,
                'jam_mulai' => $mulai->format('H:i:s'),
                'jam_selesai' => $mulai->copy()->addMinutes($svc->durasi_menit)->format('H:i:s'),
                'no_wa' => $b['wa'],
                'instagram' => null,
                'catatan' => null,
                'status' => 'terkonfirmasi',
            ]);
        }
    }
}

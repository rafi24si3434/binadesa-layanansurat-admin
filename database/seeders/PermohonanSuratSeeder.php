<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

use App\Models\PermohonanSurat;
use App\Models\Warga;
use App\Models\JenisSurat;
use App\Models\Media;
use App\Models\RiwayatStatusSurat;

class PermohonanSuratSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $wargaList = Warga::all();
        $jenisList = JenisSurat::all();

        if ($wargaList->isEmpty() || $jenisList->isEmpty()) {
            $this->command->warn('Seeder dibatalkan: Warga atau JenisSurat kosong.');
            return;
        }

        for ($i = 1; $i <= 30; $i++) {

            $statusList = ['diajukan', 'diproses', 'ditolak', 'selesai'];
            $status = $faker->randomElement($statusList);

            // ===============================
            // CREATE PERMOHONAN
            // ===============================
            $permohonan = PermohonanSurat::create([
                'nomor_permohonan'  => 'PS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
                'pemohon_warga_id'  => $wargaList->random()->warga_id,
                'jenis_id'          => $jenisList->random()->jenis_id,
                'tanggal_pengajuan' => $faker->dateTimeBetween('-2 months', 'now'),
                'status'            => $status,
                'catatan'           => $faker->optional()->sentence(8),
            ]);

            // ===============================
            // LAMPIRAN (MEDIA)
            // ===============================
            if ($faker->boolean(70)) {
                $jumlahFile = rand(1, 3);

                for ($f = 1; $f <= $jumlahFile; $f++) {
                    Media::create([
                        'ref_table'  => 'permohonan_surat',
                        'ref_id'     => $permohonan->permohonan_id,
                        'file_url'   => 'dummy/lampiran.pdf', // buat 1 file dummy
                        'mime_type'  => 'application/pdf',
                        'caption'    => 'Lampiran Permohonan',
                        'sort_order' => $f,
                    ]);
                }
            }

            // ===============================
            // RIWAYAT STATUS
            // ===============================
            $statusFlow = ['diajukan', 'diproses', 'selesai'];

            $waktu = now()->subDays(rand(5, 30));

            foreach ($statusFlow as $s) {

                RiwayatStatusSurat::create([
                    'permohonan_id'    => $permohonan->permohonan_id,
                    'petugas_warga_id' => $wargaList->random()->warga_id,
                    'status'           => $s,
                    'keterangan'       => 'Status diubah menjadi ' . $s,
                    'waktu'            => $waktu,
                ]);

                $waktu = $waktu->addDays(rand(1, 3));

                if ($s === $status) break;
            }
        }
    }
}

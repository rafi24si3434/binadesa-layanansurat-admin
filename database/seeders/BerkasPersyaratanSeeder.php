<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

use App\Models\BerkasPersyaratan;
use App\Models\PermohonanSurat;
use App\Models\Media;

class BerkasPersyaratanSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $permohonanList = PermohonanSurat::all();

        if ($permohonanList->isEmpty()) {
            $this->command->warn('Seeder BerkasPersyaratan dibatalkan: permohonan_surat kosong.');
            return;
        }

        $namaBerkas = [
            'Fotokopi KTP',
            'Fotokopi KK',
            'Surat Pengantar RT/RW',
            'Akta Kelahiran',
            'Surat Pernyataan',
            'Ijazah Terakhir',
        ];

        foreach ($permohonanList as $permohonan) {

            $jumlahBerkas = rand(1, 4);

            for ($i = 1; $i <= $jumlahBerkas; $i++) {

                // =============================
                // CREATE BERKAS
                // =============================
                $berkas = BerkasPersyaratan::create([
                    'permohonan_id' => $permohonan->permohonan_id,
                    'nama_berkas'   => $faker->randomElement($namaBerkas),
                    'valid'         => $faker->boolean(65),
                ]);

                // =============================
                // CREATE MEDIA (FILE)
                // =============================
                $fileType = $faker->randomElement(['pdf', 'jpg', 'png']);

                Media::create([
                    'ref_table'  => 'berkas_persyaratan',
                    'ref_id'     => $berkas->berkas_id,
                    'file_url'   => $fileType === 'pdf'
                        ? 'dummy/berkas.pdf'
                        : 'dummy/berkas.jpg',
                    'mime_type'  => $fileType === 'pdf'
                        ? 'application/pdf'
                        : 'image/jpeg',
                    'caption'    => $berkas->nama_berkas,
                    'sort_order' => 1,
                ]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class JenisSuratSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $data = [
            [
                'kode' => 'SKTM',
                'nama' => 'Surat Keterangan Tidak Mampu',
                'syarat' => [
                    'Fotokopi KTP',
                    'Fotokopi KK',
                    'Surat Pengantar RT/RW',
                ],
            ],
            [
                'kode' => 'SKU',
                'nama' => 'Surat Keterangan Usaha',
                'syarat' => [
                    'Fotokopi KTP',
                    'Surat Pengantar RT/RW',
                    'Foto tempat usaha',
                ],
            ],
            [
                'kode' => 'SKD',
                'nama' => 'Surat Keterangan Domisili',
                'syarat' => [
                    'Fotokopi KTP',
                    'Fotokopi KK',
                ],
            ],
            [
                'kode' => 'SKCK',
                'nama' => 'Surat Pengantar SKCK',
                'syarat' => [
                    'Fotokopi KTP',
                    'Fotokopi KK',
                    'Pas Foto 4x6',
                ],
            ],
            [
                'kode' => 'SKL',
                'nama' => 'Surat Keterangan Lahir',
                'syarat' => [
                    'Surat Keterangan Kelahiran',
                    'Fotokopi KK',
                    'Fotokopi KTP Orang Tua',
                ],
            ],
        ];

        foreach ($data as $item) {
            JenisSurat::create([
                'kode'        => $item['kode'],
                'nama_jenis'  => $item['nama'],
                'syarat_json' => $item['syarat'],
            ]);
        }

        // Tambahan data random (biar banyak)
        for ($i = 1; $i <= 5; $i++) {
            JenisSurat::create([
                'kode' => strtoupper($faker->bothify('SK-###')),
                'nama_jenis' => 'Surat Keterangan ' . $faker->words(3, true),
                'syarat_json' => [
                    'Fotokopi KTP',
                    'Fotokopi KK',
                    'Surat Pengantar RT/RW',
                ],
            ]);
        }
    }
}

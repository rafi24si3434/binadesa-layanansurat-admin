<?php

namespace Database\Seeders;

use App\Models\Warga;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class WargaSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        $agama = [
            'Islam',
            'Kristen',
            'Katolik',
            'Hindu',
            'Buddha',
            'Konghucu'
        ];

        $pekerjaan = [
            'Petani',
            'Nelayan',
            'Pedagang',
            'PNS',
            'Wiraswasta',
            'Buruh',
            'Guru',
            'Karyawan Swasta',
            'Ibu Rumah Tangga',
            'Mahasiswa'
        ];

        for ($i = 1; $i <= 50; $i++) {

            $jk = $faker->randomElement(['L', 'P']);

            Warga::create([
                'no_ktp' => $this->generateNik(),
                'nama'   => $faker->name($jk === 'L' ? 'male' : 'female'),

                'jenis_kelamin' => $jk,
                'agama'         => $faker->randomElement($agama),
                'pekerjaan'     => $faker->randomElement($pekerjaan),

                'telp'  => $faker->boolean(85)
                    ? '08' . $faker->numberBetween(111111111, 999999999)
                    : null,

                'email' => $faker->boolean(70)
                    ? $faker->unique()->safeEmail
                    : null,
            ]);
        }
    }

    /**
     * Generate NIK 16 digit (AMAN & UNIK)
     */
    private function generateNik(): string
    {
        return
            rand(11, 99) .           // kode provinsi
            rand(11, 99) .           // kab/kota
            rand(11, 99) .           // kecamatan
            rand(10, 99) .           // tanggal lahir dummy
            rand(1000, 9999);        // nomor unik
    }
}

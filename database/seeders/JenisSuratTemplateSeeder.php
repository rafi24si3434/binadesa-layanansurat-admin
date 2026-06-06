<?php

namespace Database\Seeders;

use App\Models\JenisSurat;
use App\Models\Media;
use Illuminate\Database\Seeder;

class JenisSuratTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $jenisSurat = JenisSurat::all();

        foreach ($jenisSurat as $js) {
            Media::create([
                'ref_table'  => 'jenis_surat',
                'ref_id'     => $js->jenis_id,
                'file_url'   => 'template_dummy/template.pdf',
                'mime_type'  => 'application/pdf',
                'caption'    => 'Template ' . $js->nama_jenis,
                'sort_order' => 1,
            ]);
        }
    }
}

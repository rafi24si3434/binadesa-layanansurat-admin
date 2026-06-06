<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class JenisSurat extends Model
{
    use HasFactory;

    protected $table = 'jenis_surat';
    protected $primaryKey = 'jenis_id';

    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = [
        'kode',
        'nama_jenis',
        'syarat_json',
    ];

    protected $casts = [
        'syarat_json' => 'array',
    ];

    /* =====================================================
     | RELASI MEDIA (SEMUA FILE TERKAIT JENIS SURAT)
     | ref_table = 'jenis_surat'
     | ref_id    = jenis_id
     ===================================================== */
    public function media()
    {
        return $this->hasMany(Media::class, 'ref_id', 'jenis_id')
            ->where('ref_table', 'jenis_surat')
            ->orderBy('sort_order', 'asc');
    }

    /* =====================================================
     | TEMPLATE UTAMA (SATU FILE SAJA)
     ===================================================== */
    public function template()
    {
        return $this->hasOne(Media::class, 'ref_id', 'jenis_id')
            ->where('ref_table', 'jenis_surat')
            ->orderBy('sort_order', 'asc');
    }

    /* =====================================================
     | ACCESSOR: JUMLAH SYARAT
     | Biar view rapi & aman
     ===================================================== */
    public function getJumlahSyaratAttribute(): int
    {
        return is_array($this->syarat_json)
            ? count($this->syarat_json)
            : 0;
    }

    /* =====================================================
     | ACCESSOR: ADA TEMPLATE ATAU TIDAK
     ===================================================== */
    public function getHasTemplateAttribute(): bool
    {
        return $this->template !== null;
    }
}

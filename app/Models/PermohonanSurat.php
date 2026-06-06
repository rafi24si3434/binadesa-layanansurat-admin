<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermohonanSurat extends Model
{
    use HasFactory;

    protected $table      = 'permohonan_surat';
    protected $primaryKey = 'permohonan_id';

    protected $fillable = [
        'nomor_permohonan',
        'pemohon_warga_id',
        'jenis_id',
        'tanggal_pengajuan',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pengajuan' => 'date',
    ];

    /**
     * Pemohon (Warga)
     */
    public function pemohon()
    {
        return $this->belongsTo(Warga::class, 'pemohon_warga_id', 'warga_id');
    }

    /**
     * Jenis Surat
     */
    public function jenisSurat()
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_id', 'jenis_id');
    }

    /**
     * Lampiran permohonan (media)
     */
    public function media()
    {
        return $this->hasMany(Media::class, 'ref_id', 'permohonan_id')
            ->where('ref_table', 'permohonan_surat');
    }

    public function riwayatStatus()
    {
        return $this->hasMany(
            RiwayatStatusSurat::class,
            'permohonan_id',
            'permohonan_id'
        )->orderBy('waktu', 'desc');
    }

}

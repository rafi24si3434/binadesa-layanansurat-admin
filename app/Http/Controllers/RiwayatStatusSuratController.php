<?php

namespace App\Http\Controllers;

use App\Models\PermohonanSurat;
use App\Models\RiwayatStatusSurat;
use Illuminate\Http\Request;

class RiwayatStatusSuratController extends Controller
{
    /**
     * INDEX
     * Menampilkan seluruh riwayat status surat
     */
    public function index()
    {
        $riwayat = RiwayatStatusSurat::with([
                'permohonanSurat.jenisSurat',
                'petugas'
            ])
            ->orderBy('waktu', 'desc')
            ->paginate(4); // WAJIB paginate (biar links() aman)

        return view('riwayat_status.index', compact('riwayat'));
    }

    /**
     * STORE
     * Simpan riwayat status (dipanggil saat status permohonan berubah)
     */
    public function store(Request $request, PermohonanSurat $permohonanSurat)
    {
        $request->validate([
            'status'     => 'required|in:diajukan,diproses,ditolak,selesai',
            'keterangan' => 'nullable|string|max:500',
        ]);

        /**
         * VALIDASI PETUGAS LOGIN
         * (petugas pakai warga_id)
         */
        $petugasId = session('warga_id');

        if (!$petugasId) {
            return back()->withErrors([
                'petugas' => 'Petugas tidak terdeteksi. Silakan login ulang.'
            ]);
        }

        /**
         * CEGAH DUPLIKASI STATUS
         * (kalau status sama, tidak simpan riwayat)
         */
        if ($permohonanSurat->status === $request->status) {
            return back()->with('info', 'Status tidak berubah, riwayat tidak ditambahkan.');
        }

        /**
         * SIMPAN RIWAYAT STATUS
         */
        RiwayatStatusSurat::create([
            'permohonan_id'    => $permohonanSurat->permohonan_id,
            'petugas_warga_id' => $petugasId,
            'status'           => $request->status,
            'keterangan'       => $request->keterangan,
            'waktu'            => now(),
        ]);

        /**
         * UPDATE STATUS DI TABEL PERMOHONAN
         */
        $permohonanSurat->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status permohonan dan riwayat berhasil diperbarui.');
    }
}

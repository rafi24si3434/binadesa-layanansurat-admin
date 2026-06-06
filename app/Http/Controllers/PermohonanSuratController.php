<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\Media;
use App\Models\PermohonanSurat;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PermohonanSuratController extends Controller
{
    /**
     * INDEX
     */
    public function index()
    {
        $permohonan = PermohonanSurat::with([
            'pemohon',
            'jenisSurat',
            'media',
        ])
            ->latest('permohonan_id')
            ->paginate(8);

        return view('permohonan_surat.index', compact('permohonan'));
    }

    /**
     * CREATE
     */
    public function create()
    {
        return view('permohonan_surat.create', [
            'warga'      => Warga::orderBy('nama')->get(),
            'jenisSurat' => JenisSurat::orderBy('nama_jenis')->get(),
        ]);
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $request->validate([
            'pemohon_warga_id' => 'required|exists:warga,warga_id',
            'jenis_id'         => 'required|exists:jenis_surat,jenis_id',
            'catatan'          => 'nullable|string',
            'lampiran.*'       => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        ]);

        $nomor = 'PS-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5));

        $permohonan = PermohonanSurat::create([
            'nomor_permohonan'  => $nomor,
            'pemohon_warga_id'  => $request->pemohon_warga_id,
            'jenis_id'          => $request->jenis_id,
            'tanggal_pengajuan' => now(),
            'status'            => 'diajukan',
            'catatan'           => $request->catatan,
        ]);

        // Upload lampiran
        if ($request->hasFile('lampiran')) {
            foreach ($request->file('lampiran') as $i => $file) {

                $path = $file->store('lampiran_permohonan', 'public');

                Media::create([
                    'ref_table'  => 'permohonan_surat',
                    'ref_id'     => $permohonan->permohonan_id,
                    'file_url'   => $path,
                    'mime_type'  => $file->getClientMimeType(),
                    'caption'    => 'Lampiran Permohonan',
                    'sort_order' => $i + 1,
                ]);
            }
        }

        return redirect()
            ->route('permohonan-surat.index')
            ->with('success', 'Permohonan surat berhasil diajukan');
    }

    /**
     * SHOW
     */
    public function show(PermohonanSurat $permohonanSurat)
    {
        $permohonanSurat->load([
            'pemohon',
            'jenisSurat',
            'media',
        ]);

        return view('permohonan_surat.show', compact('permohonanSurat'));
    }

    /**
     * EDIT (WAJIB ADA UNTUK RESOURCE)
     */
    public function edit(PermohonanSurat $permohonanSurat)
    {
        return view('permohonan_surat.edit', [
            'permohonanSurat' => $permohonanSurat,
            'warga'           => Warga::orderBy('nama')->get(),
            'jenisSurat'      => JenisSurat::orderBy('nama_jenis')->get(),
        ]);
    }

    /**
     * UPDATE
     */
    public function update(Request $request, PermohonanSurat $permohonanSurat)
    {
        $request->validate([
            'pemohon_warga_id' => 'required|exists:warga,warga_id',
            'jenis_id'         => 'required|exists:jenis_surat,jenis_id',
            'status'           => 'required|in:diajukan,diproses,ditolak,selesai',
            'catatan'          => 'nullable|string',
            'lampiran.*'       => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        ]);

        $permohonanSurat->update([
            'pemohon_warga_id' => $request->pemohon_warga_id,
            'jenis_id'         => $request->jenis_id,
            'status'           => $request->status,
            'catatan'          => $request->catatan,
        ]);

        // Tambah lampiran baru (tanpa hapus lama)
        if ($request->hasFile('lampiran')) {
            $lastOrder = $permohonanSurat->media()->max('sort_order') ?? 0;

            foreach ($request->file('lampiran') as $i => $file) {

                $path = $file->store('lampiran_permohonan', 'public');

                Media::create([
                    'ref_table'  => 'permohonan_surat',
                    'ref_id'     => $permohonanSurat->permohonan_id,
                    'file_url'   => $path,
                    'mime_type'  => $file->getClientMimeType(),
                    'caption'    => 'Lampiran Permohonan',
                    'sort_order' => $lastOrder + $i + 1,
                ]);
            }
        }

        return redirect()
            ->route('permohonan-surat.show', $permohonanSurat->permohonan_id)
            ->with('success', 'Permohonan surat berhasil diperbarui');
    }

    /**
     * UPDATE STATUS (OPSIONAL)
     */
    public function updateStatus(Request $request, PermohonanSurat $permohonanSurat)
    {
        $request->validate([
            'status'  => 'required|in:diajukan,diproses,ditolak,selesai',
            'catatan' => 'nullable|string',
        ]);

        $permohonanSurat->update([
            'status'  => $request->status,
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Status permohonan diperbarui');
    }

    /**
     * DELETE
     */
    public function destroy(PermohonanSurat $permohonanSurat)
    {
        foreach ($permohonanSurat->media as $media) {
            Storage::disk('public')->delete($media->file_url);
            $media->delete();
        }

        $permohonanSurat->delete();

        return redirect()
            ->route('permohonan-surat.index')
            ->with('success', 'Permohonan surat berhasil dihapus');
    }
}

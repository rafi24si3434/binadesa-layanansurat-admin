<?php

namespace App\Http\Controllers;

use App\Models\BerkasPersyaratan;
use App\Models\PermohonanSurat;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BerkasPersyaratanController extends Controller
{
    /**
     * INDEX
     */
    public function index()
    {
        $berkas = BerkasPersyaratan::with([
            'permohonan.jenisSurat',
            'media'
        ])->latest()->paginate(8);

        return view('berkas.index', compact('berkas'));
    }

    /**
     * CREATE
     */
    public function create()
    {
        $permohonan = PermohonanSurat::latest()->get();

        return view('berkas.create', compact('permohonan'));
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $request->validate([
            'permohonan_id' => 'required|exists:permohonan_surat,permohonan_id',
            'nama_berkas'   => 'required|string',
            'file'          => 'required|file|mimes:pdf,jpg,jpeg,png',
        ]);

        $berkas = BerkasPersyaratan::create([
            'permohonan_id' => $request->permohonan_id,
            'nama_berkas'   => $request->nama_berkas,
            'valid'         => false,
        ]);

        $path = $request->file('file')->store('berkas_persyaratan', 'public');

        Media::create([
            'ref_table' => 'berkas_persyaratan',
            'ref_id'    => $berkas->berkas_id,
            'file_url'  => $path,
            'mime_type' => $request->file('file')->getClientMimeType(),
            'caption'   => $request->nama_berkas,
            'sort_order'=> 1,
        ]);

        return redirect()
            ->route('berkas.index')
            ->with('success', 'Berkas persyaratan berhasil ditambahkan');
    }

    /**
     * EDIT
     */
    public function edit(BerkasPersyaratan $berka)
    {
        return view('berkas.edit', [
            'berkas'     => $berka,
            'permohonan' => PermohonanSurat::latest()->get(),
        ]);
    }

    /**
     * UPDATE
     */
    public function update(Request $request, BerkasPersyaratan $berka)
    {
        $request->validate([
            'nama_berkas' => 'required|string',
            'valid'       => 'required|boolean',
            'file'        => 'nullable|file|mimes:pdf,jpg,jpeg,png',
        ]);

        $berka->update([
            'nama_berkas' => $request->nama_berkas,
            'valid'       => $request->valid,
        ]);

        if ($request->hasFile('file')) {
            $old = $berka->media()->first();
            if ($old) {
                Storage::disk('public')->delete($old->file_url);
                $old->delete();
            }

            $path = $request->file('file')->store('berkas_persyaratan', 'public');

            Media::create([
                'ref_table' => 'berkas_persyaratan',
                'ref_id'    => $berka->berkas_id,
                'file_url'  => $path,
                'mime_type' => $request->file('file')->getClientMimeType(),
                'caption'   => $request->nama_berkas,
                'sort_order'=> 1,
            ]);
        }

        return redirect()
            ->route('berkas.index')
            ->with('success', 'Berkas berhasil diperbarui');
    }

    /**
     * DELETE
     */
    public function destroy(BerkasPersyaratan $berka)
    {
        foreach ($berka->media as $media) {
            Storage::disk('public')->delete($media->file_url);
            $media->delete();
        }

        $berka->delete();

        return back()->with('success', 'Berkas berhasil dihapus');
    }
}

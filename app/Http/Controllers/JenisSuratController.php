<?php

namespace App\Http\Controllers;

use App\Models\JenisSurat;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JenisSuratController extends Controller
{
    /**
     * INDEX
     */
    public function index()
    {
        // eager load media agar tidak N+1
        $jenisSurat = JenisSurat::with('media')
            ->latest()
            ->paginate(8);

        return view('jenis_surat.index', compact('jenisSurat'));
    }

    /**
     * CREATE
     */
    public function create()
    {
        return view('jenis_surat.create');
    }

    /**
     * STORE
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode'       => 'required|unique:jenis_surat,kode',
            'nama_jenis' => 'required',
            'syarat'     => 'nullable|array',
            'template'   => 'nullable|file|mimes:pdf,doc,docx',
        ]);

        $jenis = JenisSurat::create([
            'kode'        => strtoupper($request->kode),
            'nama_jenis'  => $request->nama_jenis,
            'syarat_json' => $request->syarat,
        ]);

        // upload template (jika ada)
        if ($request->hasFile('template')) {
            $path = $request->file('template')
                ->store('template_surat', 'public');

            Media::create([
                'ref_table' => 'jenis_surat',
                'ref_id'    => $jenis->jenis_id,
                'file_url'  => $path,
                'mime_type' => $request->file('template')->getClientMimeType(),
                'caption'   => 'Template Surat ' . $jenis->nama_jenis,
                'sort_order'=> 1,
            ]);
        }

        return redirect()
            ->route('jenis-surat.index')
            ->with('success', 'Jenis surat berhasil ditambahkan');
    }

    /**
     * EDIT
     */
    public function edit(JenisSurat $jenisSurat)
    {
        // media otomatis kebaca lewat relasi
        return view('jenis_surat.edit', compact('jenisSurat'));
    }

    /**
     * UPDATE
     */
    public function update(Request $request, JenisSurat $jenisSurat)
    {
        $request->validate([
            'kode'       => 'required|unique:jenis_surat,kode,' . $jenisSurat->jenis_id . ',jenis_id',
            'nama_jenis' => 'required',
            'syarat'     => 'nullable|array',
            'template'   => 'nullable|file|mimes:pdf,doc,docx',
        ]);

        $jenisSurat->update([
            'kode'        => strtoupper($request->kode),
            'nama_jenis'  => $request->nama_jenis,
            'syarat_json' => $request->syarat,
        ]);

        // replace template jika upload baru
        if ($request->hasFile('template')) {

            // hapus template lama (jika ada)
            if ($jenisSurat->template) {
                Storage::disk('public')
                    ->delete($jenisSurat->template->file_url);

                $jenisSurat->template->delete();
            }

            $path = $request->file('template')
                ->store('template_surat', 'public');

            Media::create([
                'ref_table' => 'jenis_surat',
                'ref_id'    => $jenisSurat->jenis_id,
                'file_url'  => $path,
                'mime_type' => $request->file('template')->getClientMimeType(),
                'caption'   => 'Template Surat ' . $jenisSurat->nama_jenis,
                'sort_order'=> 1,
            ]);
        }

        return redirect()
            ->route('jenis-surat.index')
            ->with('success', 'Jenis surat berhasil diperbarui');
    }

    /**
     * DELETE
     */
    public function destroy(JenisSurat $jenisSurat)
    {
        // hapus semua media terkait
        foreach ($jenisSurat->media as $media) {
            Storage::disk('public')->delete($media->file_url);
            $media->delete();
        }

        $jenisSurat->delete();

        return back()->with('success', 'Jenis surat berhasil dihapus');
    }
}

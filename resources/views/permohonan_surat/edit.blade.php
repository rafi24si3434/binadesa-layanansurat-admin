@extends('layouts.admin.app')
@section('title', 'Edit Permohonan Surat')

@push('styles')
<style>
    .fade-in { animation: fadeIn .5s ease-in-out; }
    @keyframes fadeIn {
        from { opacity:0; transform: translateY(12px); }
        to   { opacity:1; transform: translateY(0); }
    }

    .page-container { padding-top:32px; }

    .card-soft {
        border-radius:18px;
        border:1px solid #e5e7eb;
        background:#fff;
        box-shadow:0 10px 26px rgba(0,0,0,.08);
    }

    .syarat-box {
        background:#EFF6FF;
        border:1px dashed #93C5FD;
        border-radius:14px;
        padding:14px;
        font-size:14px;
    }

    .lampiran-item {
        background:#F8FAFC;
        border:1px solid #E5E7EB;
        border-radius:12px;
        padding:8px 12px;
        font-size:13px;
        display:flex;
        align-items:center;
        justify-content:space-between;
    }
</style>
@endpush

@section('content')

{{-- ✅ FIX: JARAK AMAN DARI HEADER --}}
<div class="container-fluid fade-in page-container mt-5 pt-3">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold text-primary mb-1">
            <i class="ti ti-edit"></i> Edit Permohonan Surat
        </h3>
        <small class="text-muted">
            Perbarui data permohonan surat warga
        </small>
    </div>

    <div class="card card-soft p-4">

        <form action="{{ route('permohonan-surat.update', $permohonanSurat->permohonan_id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <div class="row g-4">

                {{-- PEMOHON --}}
                <div class="col-md-6">
                    <label class="fw-semibold mb-1">
                        <i class="ti ti-user"></i> Pemohon (Warga)
                    </label>
                    <select name="pemohon_warga_id" class="form-select" required>
                        @foreach ($warga as $w)
                            <option value="{{ $w->warga_id }}"
                                {{ $permohonanSurat->pemohon_warga_id == $w->warga_id ? 'selected' : '' }}>
                                {{ $w->nama }} — {{ $w->no_ktp }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- JENIS SURAT --}}
                <div class="col-md-6">
                    <label class="fw-semibold mb-1">
                        <i class="ti ti-file-description"></i> Jenis Surat
                    </label>
                    <select name="jenis_id" class="form-select" id="jenisSurat" required>
                        @foreach ($jenisSurat as $js)
                            <option value="{{ $js->jenis_id }}"
                                data-syarat='@json($js->syarat_json)'
                                {{ $permohonanSurat->jenis_id == $js->jenis_id ? 'selected' : '' }}>
                                {{ $js->nama_jenis }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- SYARAT --}}
                <div class="col-12">
                    <label class="fw-semibold mb-1">
                        <i class="ti ti-list-check"></i> Persyaratan
                    </label>
                    <div id="syaratBox" class="syarat-box"></div>
                </div>

                {{-- STATUS --}}
                <div class="col-md-6">
                    <label class="fw-semibold mb-1">
                        <i class="ti ti-progress"></i> Status
                    </label>
                    <select name="status" class="form-select">
                        @foreach (['diajukan','diproses','ditolak','selesai'] as $st)
                            <option value="{{ $st }}"
                                {{ $permohonanSurat->status == $st ? 'selected' : '' }}>
                                {{ ucfirst($st) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- CATATAN --}}
                <div class="col-md-6">
                    <label class="fw-semibold mb-1">
                        <i class="ti ti-note"></i> Catatan
                    </label>
                    <textarea name="catatan" rows="3" class="form-control">{{ $permohonanSurat->catatan }}</textarea>
                </div>

                {{-- LAMPIRAN --}}
                <div class="col-12">
                    <label class="fw-semibold mb-2">
                        <i class="ti ti-paperclip"></i> Lampiran
                    </label>

                    @foreach ($permohonanSurat->media as $m)
                        <div class="lampiran-item mb-2">
                            <a href="{{ asset('storage/'.$m->file_url) }}" target="_blank">
                                <i class="ti ti-file"></i> {{ basename($m->file_url) }}
                            </a>

                            <form action="{{ route('media.destroy', $m->media_id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="ti ti-trash"></i>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                {{-- TAMBAH LAMPIRAN --}}
                <div class="col-12">
                    <label class="fw-semibold mb-1">
                        <i class="ti ti-upload"></i> Tambah Lampiran
                    </label>
                    <input type="file" name="lampiran[]" class="form-control" multiple>
                </div>

            </div>

            {{-- BUTTON --}}
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('permohonan-surat.index') }}"
                   class="btn btn-secondary rounded-pill px-4">
                    Kembali
                </a>

                {{-- ✅ SEKARANG BISA DIKLIK --}}
                <button type="submit" class="btn btn-primary rounded-pill px-4">
                    <i class="ti ti-save"></i> Simpan Perubahan
                </button>
            </div>

        </form>

    </div>

</div>

{{-- JS SYARAT --}}
<script>
    const jenisSurat = document.getElementById('jenisSurat');
    const syaratBox  = document.getElementById('syaratBox');

    function renderSyarat() {
        const opt = jenisSurat.options[jenisSurat.selectedIndex];
        const syarat = opt.dataset.syarat ? JSON.parse(opt.dataset.syarat) : [];

        if (!syarat.length) {
            syaratBox.innerHTML = 'Tidak ada persyaratan khusus';
            return;
        }

        syaratBox.innerHTML = '<ul>' + syarat.map(s => `<li>${s}</li>`).join('') + '</ul>';
    }

    renderSyarat();
    jenisSurat.addEventListener('change', renderSyarat);
</script>
@endsection

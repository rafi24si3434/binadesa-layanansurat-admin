@extends('layouts.admin.app')
@section('title', 'Tambah Berkas Persyaratan')

@push('styles')
<style>
    .fade-in {
        animation: fadeIn .5s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity:0; transform: translateY(12px); }
        to   { opacity:1; transform: translateY(0); }
    }

    .page-container { padding-top:32px; }

    .card-soft {
        border-radius: 18px;
        border: 1px solid #e5e7eb;
        background: #ffffff;
        box-shadow: 0 10px 26px rgba(0,0,0,.08);
    }

    .thumb {
        width: 100%;
        height: 200px;
        border-radius: 16px;
        background: #F1F5F9;
        display:flex;
        align-items:center;
        justify-content:center;
        color:#94A3B8;
        font-size:52px;
        margin-bottom:14px;
    }

    .status-valid {
        background:#DCFCE7;
        color:#166534;
        padding:6px 14px;
        border-radius:999px;
        font-size:13px;
        font-weight:600;
    }

    .status-invalid {
        background:#FEE2E2;
        color:#991B1B;
        padding:6px 14px;
        border-radius:999px;
        font-size:13px;
        font-weight:600;
    }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in page-container">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold text-primary mb-1">
            <i class="ti ti-plus"></i> Tambah Berkas Persyaratan
        </h3>
        <small class="text-muted">
            Upload dan kelola berkas persyaratan permohonan surat
        </small>
    </div>

    <div class="card card-soft p-4">

        <form action="{{ route('berkas.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row g-4">

                {{-- PREVIEW --}}
                <div class="col-md-5">
                    <div class="thumb" id="previewBox">
                        <i class="ti ti-photo-off"></i>
                    </div>
                    <small class="text-muted">
                        Preview file akan muncul di sini
                    </small>
                </div>

                {{-- FORM --}}
                <div class="col-md-7">

                    {{-- PERMOHONAN --}}
                    <div class="mb-3">
                        <label class="fw-semibold mb-1">
                            <i class="ti ti-mail"></i> Permohonan Surat
                        </label>
                        <select name="permohonan_id"
                                class="form-select"
                                required>
                            <option value="">-- Pilih Permohonan --</option>
                            @foreach ($permohonan as $p)
                                <option value="{{ $p->permohonan_id }}">
                                    {{ $p->nomor_permohonan }} —
                                    {{ $p->pemohon->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- NAMA BERKAS --}}
                    <div class="mb-3">
                        <label class="fw-semibold mb-1">
                            <i class="ti ti-file"></i> Nama Berkas
                        </label>
                        <input type="text"
                               name="nama_berkas"
                               class="form-control"
                               placeholder="Contoh: KTP, KK, Surat Pengantar"
                               required>
                    </div>

                    {{-- STATUS --}}
                    <div class="mb-3">
                        <label class="fw-semibold mb-2">
                            <i class="ti ti-checklist"></i> Status Validasi
                        </label><br>

                        <label class="me-3">
                            <input type="radio" name="valid" value="1">
                            <span class="status-valid">Valid</span>
                        </label>

                        <label>
                            <input type="radio" name="valid" value="0" checked>
                            <span class="status-invalid">Belum Valid</span>
                        </label>
                    </div>

                    {{-- FILE --}}
                    <div class="mb-3">
                        <label class="fw-semibold mb-1">
                            <i class="ti ti-upload"></i> Upload File
                        </label>
                        <input type="file"
                               name="file"
                               class="form-control"
                               accept=".pdf,.jpg,.jpeg,.png"
                               onchange="previewFile(this)"
                               required>
                        <small class="text-muted">
                            Format: PDF, JPG, PNG
                        </small>
                    </div>

                </div>

            </div>

            {{-- BUTTON --}}
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('berkas.index') }}"
                   class="btn btn-secondary rounded-pill px-4">
                    Kembali
                </a>

                <button class="btn btn-primary rounded-pill px-4">
                    <i class="ti ti-save"></i> Simpan Berkas
                </button>
            </div>

        </form>

    </div>

</div>

{{-- PREVIEW JS --}}
<script>
function previewFile(input) {
    const box = document.getElementById('previewBox');
    const file = input.files[0];

    if (!file) return;

    if (file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = e => {
            box.innerHTML = `<img src="${e.target.result}"
                               style="width:100%;height:100%;object-fit:cover;border-radius:16px;">`;
        };
        reader.readAsDataURL(file);
    } else {
        box.innerHTML = `<i class="ti ti-file-text"></i>`;
    }
}
</script>
@endsection

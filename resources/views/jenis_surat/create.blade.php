@extends('layouts.admin.app')
@section('title', 'Tambah Jenis Surat')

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
        border-radius: 16px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 8px 24px rgba(0,0,0,.08);
        background: #fff;
    }

    .syarat-item {
        background:#F8FAFC;
        border:1px solid #E5E7EB;
        border-radius:10px;
        padding:8px 12px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in page-container">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold text-primary mb-0">
            <i class="ti ti-file-plus"></i> Tambah Jenis Surat
        </h3>
        <small class="text-muted">
            Tambahkan jenis surat baru beserta persyaratan dan template
        </small>
    </div>

    <div class="card card-soft p-4">

        <form action="{{ route('jenis-surat.store') }}"
              method="POST"
              enctype="multipart/form-data">
            @csrf

            {{-- KODE --}}
            <div class="mb-3">
                <label class="fw-semibold">Kode Surat</label>
                <input type="text"
                       name="kode"
                       class="form-control"
                       placeholder="Contoh: SKTM, SKU"
                       required>
            </div>

            {{-- NAMA --}}
            <div class="mb-3">
                <label class="fw-semibold">Nama Jenis Surat</label>
                <input type="text"
                       name="nama_jenis"
                       class="form-control"
                       placeholder="Contoh: Surat Keterangan Tidak Mampu"
                       required>
            </div>

            {{-- SYARAT --}}
            <div class="mb-3">
                <label class="fw-semibold mb-2">
                    <i class="ti ti-list-check"></i> Persyaratan
                </label>

                <div id="syarat-wrapper">
                    <div class="syarat-item d-flex gap-2 mb-2">
                        <input type="text"
                               name="syarat[]"
                               class="form-control"
                               placeholder="Contoh: Fotokopi KTP"
                               required>
                        <button type="button"
                                class="btn btn-outline-danger"
                                onclick="this.parentElement.remove()">
                            <i class="ti ti-x"></i>
                        </button>
                    </div>
                </div>

                <button type="button"
                        class="btn btn-sm btn-outline-primary mt-2"
                        onclick="addSyarat()">
                    <i class="ti ti-plus"></i> Tambah Syarat
                </button>
            </div>

            {{-- TEMPLATE --}}
            <div class="mb-4">
                <label class="fw-semibold">Template Surat (PDF / DOCX)</label>
                <input type="file"
                       name="template"
                       class="form-control">
                <small class="text-muted">
                    Opsional. Digunakan untuk generate surat otomatis
                </small>
            </div>

            {{-- ACTION --}}
            <div class="d-flex gap-2">
                <button class="btn btn-primary px-4 rounded-pill">
                    <i class="ti ti-device-floppy"></i> Simpan
                </button>

                <a href="{{ route('jenis-surat.index') }}"
                   class="btn btn-secondary px-4 rounded-pill">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</div>

{{-- JS SYARAT --}}
<script>
    function addSyarat() {
        const wrap = document.getElementById('syarat-wrapper');

        const div = document.createElement('div');
        div.className = 'syarat-item d-flex gap-2 mb-2';
        div.innerHTML = `
            <input type="text"
                   name="syarat[]"
                   class="form-control"
                   placeholder="Nama persyaratan"
                   required>
            <button type="button"
                    class="btn btn-outline-danger"
                    onclick="this.parentElement.remove()">
                <i class="ti ti-x"></i>
            </button>
        `;

        wrap.appendChild(div);
    }
</script>
@endsection

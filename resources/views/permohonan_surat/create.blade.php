@extends('layouts.admin.app')
@section('title', 'Ajukan Permohonan Surat')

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

    .syarat-box {
        background:#EFF6FF;
        border:1px dashed #93C5FD;
        border-radius:14px;
        padding:14px;
        font-size:14px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in page-container">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold text-primary mb-1">
            <i class="ti ti-mail-plus"></i> Ajukan Permohonan Surat
        </h3>
        <small class="text-muted">
            Lengkapi data permohonan surat sesuai kebutuhan warga
        </small>
    </div>

    <div class="card card-soft p-4">

        <form action="{{ route('permohonan-surat.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row g-4">

                {{-- PEMOHON --}}
                <div class="col-md-6">
                    <label class="fw-semibold mb-1">
                        <i class="ti ti-user"></i> Pemohon (Warga)
                    </label>
                    <select name="pemohon_warga_id"
                            class="form-select"
                            required>
                        <option value="">-- Pilih Warga --</option>
                        @foreach ($warga as $w)
                            <option value="{{ $w->warga_id }}">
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
                    <select name="jenis_id"
                            class="form-select"
                            id="jenisSurat"
                            required>
                        <option value="">-- Pilih Jenis Surat --</option>
                        @foreach ($jenisSurat as $js)
                            <option value="{{ $js->jenis_id }}"
                                data-syarat='@json($js->syarat_json)'>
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

                    <div id="syaratBox" class="syarat-box text-muted">
                        Pilih jenis surat untuk melihat persyaratan
                    </div>
                </div>

                {{-- CATATAN --}}
                <div class="col-12">
                    <label class="fw-semibold mb-1">
                        <i class="ti ti-note"></i> Catatan (opsional)
                    </label>
                    <textarea name="catatan"
                              rows="3"
                              class="form-control"
                              placeholder="Catatan tambahan dari pemohon..."></textarea>
                </div>

                {{-- LAMPIRAN --}}
                <div class="col-12">
                    <label class="fw-semibold mb-1">
                        <i class="ti ti-paperclip"></i> Lampiran Persyaratan
                    </label>
                    <input type="file"
                           name="lampiran[]"
                           class="form-control"
                           multiple
                           accept=".pdf,.jpg,.jpeg,.png">
                    <small class="text-muted">
                        Bisa upload lebih dari satu file (PDF / JPG / PNG)
                    </small>
                </div>

            </div>

            {{-- BUTTON --}}
            <div class="d-flex justify-content-end gap-2 mt-4">
                <a href="{{ route('permohonan-surat.index') }}"
                   class="btn btn-secondary rounded-pill px-4">
                    Kembali
                </a>

                <button class="btn btn-primary rounded-pill px-4">
                    <i class="ti ti-send"></i> Ajukan Permohonan
                </button>
            </div>

        </form>

    </div>

</div>

{{-- JS SYARAT --}}
<script>
    const jenisSurat = document.getElementById('jenisSurat');
    const syaratBox  = document.getElementById('syaratBox');

    jenisSurat.addEventListener('change', function () {
        const selected = this.options[this.selectedIndex];
        const syarat   = selected.dataset.syarat
            ? JSON.parse(selected.dataset.syarat)
            : [];

        if (!syarat || syarat.length === 0) {
            syaratBox.innerHTML = 'Tidak ada persyaratan khusus';
            return;
        }

        let html = '<ul class="mb-0">';
        syarat.forEach(s => {
            html += `<li>${s}</li>`;
        });
        html += '</ul>';

        syaratBox.innerHTML = html;
    });
</script>
@endsection

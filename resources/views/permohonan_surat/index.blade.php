@extends('layouts.admin.app')
@section('title', 'Permohonan Surat')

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
        transition:.25s ease;
    }
    .card-soft:hover {
        transform: translateY(-4px);
        box-shadow:0 16px 36px rgba(0,0,0,.14);
    }

    .status {
        padding:6px 14px;
        border-radius:999px;
        font-size:12px;
        font-weight:600;
        text-transform:capitalize;
    }
    .status-diajukan { background:#FEF3C7; color:#92400E; }
    .status-diproses { background:#DBEAFE; color:#1E40AF; }
    .status-ditolak  { background:#FEE2E2; color:#991B1B; }
    .status-selesai  { background:#DCFCE7; color:#166534; }

    .lampiran {
        font-size:13px;
        color:#0369A1;
        background:#ECFEFF;
        padding:5px 12px;
        border-radius:10px;
        display:inline-flex;
        align-items:center;
        gap:6px;
    }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in page-container">

    {{-- HEADER --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-0">
                <i class="ti ti-mail"></i> Permohonan Surat
            </h3>
            <small class="text-muted">Daftar permohonan surat dari warga</small>
        </div>

        <a href="{{ route('permohonan-surat.create') }}"
           class="btn btn-primary px-4 rounded-pill">
            <i class="ti ti-plus"></i> Ajukan Permohonan
        </a>
    </div>

    {{-- GRID --}}
    <div class="row g-4">

        @forelse ($permohonan as $p)
        <div class="col-md-6 col-lg-4 col-xl-3">

            <div class="card card-soft h-100 p-3 d-flex flex-column">

                {{-- HEADER CARD --}}
                <div class="d-flex justify-content-between align-items-start mb-3">

                    <div class="d-flex align-items-center gap-3">

                        {{-- FOTO PEMOHON + PLACEHOLDER --}}
                        @php
                            $fotoPemohon = $p->pemohon?->fotoProfil?->file_url
                                ? asset('storage/'.$p->pemohon->fotoProfil->file_url)
                                : 'https://ui-avatars.com/api/?name='
                                    .urlencode($p->pemohon->nama ?? 'Warga')
                                    .'&background=2563EB&color=fff&size=80&rounded=true';
                        @endphp

                        <img src="{{ $fotoPemohon }}"
                             class="rounded-circle shadow"
                             width="42"
                             height="42"
                             style="object-fit:cover;">

                        <div>
                            <div class="fw-semibold">
                                {{ $p->jenisSurat->nama_jenis ?? '-' }}
                            </div>
                            <small class="text-muted">
                                {{ $p->nomor_permohonan }}
                            </small>
                        </div>
                    </div>

                    <span class="status status-{{ $p->status }}">
                        {{ ucfirst($p->status) }}
                    </span>

                </div>

                {{-- BODY --}}
                <div class="flex-grow-1">

                    <div class="mb-2">
                        <strong>👤 Pemohon</strong><br>
                        {{ $p->pemohon->nama ?? '-' }}
                        <br>
                        <small class="text-muted">
                            NIK: {{ $p->pemohon->no_ktp ?? '-' }}
                        </small>
                    </div>

                    <div class="mb-2">
                        <strong>📅 Tanggal</strong><br>
                        {{ $p->tanggal_pengajuan->format('d M Y') }}
                    </div>

                    @if ($p->catatan)
                        <div class="mb-2">
                            <strong>📝 Catatan</strong>
                            <div class="small text-muted">
                                {{ \Illuminate\Support\Str::limit($p->catatan, 120) }}
                            </div>
                        </div>
                    @endif

                    <div class="mt-3">
                        @if ($p->media->count())
                            <span class="lampiran">
                                <i class="ti ti-paperclip"></i>
                                {{ $p->media->count() }} Lampiran
                            </span>
                        @else
                            <small class="text-muted">
                                <i class="ti ti-paperclip-off"></i>
                                Tidak ada lampiran
                            </small>
                        @endif
                    </div>

                </div>

                {{-- FOOTER BUTTON --}}
                <div class="d-flex justify-content-between align-items-center pt-3 mt-3 border-top">

                    <div class="d-flex gap-2">
                        {{-- DETAIL --}}
                        <a href="{{ route('permohonan-surat.show', $p->permohonan_id) }}"
                           class="btn btn-outline-primary btn-sm rounded-pill px-3">
                            <i class="ti ti-eye"></i>
                        </a>

                        {{-- EDIT --}}
                        <a href="{{ route('permohonan-surat.edit', $p->permohonan_id) }}"
                           class="btn btn-warning btn-sm rounded-pill px-3">
                            <i class="ti ti-edit"></i>
                        </a>
                    </div>

                    {{-- DELETE --}}
                    <form action="{{ route('permohonan-surat.destroy', $p->permohonan_id) }}"
                          method="POST"
                          onsubmit="return confirm('Hapus permohonan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm rounded-pill px-3">
                            <i class="ti ti-trash"></i>
                        </button>
                    </form>

                </div>

            </div>
        </div>

        @empty
        <div class="col-12 text-center py-5">
            <i class="ti ti-mail-off fs-1 text-muted mb-3 d-block"></i>
            <h5 class="text-muted">Belum ada permohonan surat</h5>
        </div>
        @endforelse

    </div>

    {{-- PAGINATION --}}
    <div class="d-flex justify-content-center mt-5">
        {{ $permohonan->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection

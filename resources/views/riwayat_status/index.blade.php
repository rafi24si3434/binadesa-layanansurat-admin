@extends('layouts.admin.app')
@section('title', 'Riwayat Status Surat')

@push('styles')
<style>
    .fade-in {
        animation: fadeIn .4s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity:0; transform: translateY(10px); }
        to   { opacity:1; transform: translateY(0); }
    }

    .page-container { padding-top:32px; }

    .card-soft {
        border-radius: 16px;
        border: 1px solid #E5E7EB;
        background: #ffffff;
        box-shadow: 0 6px 18px rgba(0,0,0,.08);
    }

    .timeline {
        position: relative;
        padding-left: 30px;
        border-left: 3px solid #E5E7EB;
    }

    .timeline-item {
        position: relative;
        margin-bottom: 26px;
    }

    .timeline-dot {
        position: absolute;
        left: -12px;
        top: 6px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background: #2563EB;
        box-shadow: 0 0 0 4px #DBEAFE;
    }

    .status {
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        text-transform: capitalize;
    }

    .status-diajukan { background:#FEF3C7; color:#92400E; }
    .status-diproses { background:#DBEAFE; color:#1E40AF; }
    .status-ditolak  { background:#FEE2E2; color:#991B1B; }
    .status-selesai  { background:#DCFCE7; color:#166534; }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in page-container">

    {{-- HEADER --}}
    <div class="mb-4">
        <h3 class="fw-bold text-primary mb-1">
            <i class="ti ti-history"></i> Riwayat Status Surat
        </h3>
        <small class="text-muted">
            Daftar seluruh perubahan status permohonan surat
        </small>
    </div>

    {{-- TIMELINE --}}
    <div class="timeline">

        @forelse ($riwayat as $r)
            <div class="timeline-item">

                <div class="timeline-dot"></div>

                <div class="card card-soft p-3">

                    {{-- HEADER --}}
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <span class="status status-{{ $r->status }}">
                            {{ ucfirst($r->status) }}
                        </span>

                        <small class="text-muted">
                            {{ optional($r->waktu)->format('d M Y H:i') }}
                        </small>
                    </div>

                    {{-- INFO --}}
                    <div class="mb-1">
                        <strong>📄 Jenis Surat:</strong>
                        {{ optional($r->permohonanSurat->jenisSurat)->nama_jenis ?? '-' }}
                    </div>

                    <div class="mb-1">
                        <strong>🔢 Nomor:</strong>
                        {{ $r->permohonanSurat->nomor_permohonan ?? '-' }}
                    </div>

                    <div class="mb-1">
                        <strong>👤 Petugas:</strong>
                        {{ optional($r->petugas)->nama ?? '-' }}
                    </div>

                    @if ($r->keterangan)
                        <div class="small text-muted mt-2">
                            <strong>📝 Keterangan:</strong><br>
                            {{ $r->keterangan }}
                        </div>
                    @endif

                </div>

            </div>
        @empty
            <div class="text-center text-muted py-5">
                <i class="ti ti-history-off fs-1 mb-2 d-block"></i>
                Belum ada riwayat status
            </div>
        @endforelse

    </div>

    {{-- PAGINATION (AMAN) --}}
    @if(method_exists($riwayat, 'links'))
        <div class="d-flex justify-content-center mt-4">
            {{ $riwayat->links('pagination::bootstrap-5') }}
        </div>
    @endif

</div>
@endsection

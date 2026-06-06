@extends('layouts.admin.app')
@section('title', 'Jenis Surat')

@push('styles')
    <style>
        .fade-in {
            animation: fadeIn .5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .page-container {
            padding-top: 32px;
        }

        .card-soft {
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .08);
            background: #fff;
        }

        .table thead th {
            background: #1E40AF;
            color: #fff;
            border: none;
            font-size: 14px;
        }

        .icon-badge {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            background: linear-gradient(135deg, #2563EB, #0EA5E9);
            box-shadow: 0 4px 10px rgba(37, 99, 235, .35);
        }

        .template-badge {
            background: #ECFEFF;
            color: #0369A1;
            padding: 6px 12px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .template-badge:hover {
            background: #CFFAFE;
            color: #075985;
        }

        .no-template {
            color: #9CA3AF;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid fade-in page-container">

        {{-- HEADER --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-0">
                    <i class="ti ti-file-description"></i> Jenis Surat
                </h3>
                <small class="text-muted">
                    Kelola jenis surat dan template administrasi desa
                </small>
            </div>

            <a href="{{ route('jenis-surat.create') }}" class="btn btn-primary px-4 rounded-pill">
                <i class="ti ti-plus"></i> Tambah Jenis Surat
            </a>
        </div>

        {{-- GRID CARD --}}
        <div class="row g-4">

            @forelse ($jenisSurat as $js)
                <div class="col-md-6 col-lg-4 col-xl-3">

                    <div class="card card-soft h-100 p-3 d-flex flex-column">

                        {{-- HEADER --}}
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <div class="icon-badge">
                                <i class="ti ti-file-text"></i>
                            </div>

                            <div>
                                <div class="fw-semibold fs-6">
                                    {{ $js->nama_jenis }}
                                </div>
                                <small class="text-muted">
                                    Kode Surat: <strong>{{ $js->kode }}</strong>
                                </small>
                            </div>
                        </div>

                        {{-- BODY --}}
                        <div class="flex-grow-1">

                            {{-- JUMLAH SYARAT --}}
                            <div class="mb-3">
                                <span class="badge bg-info">
                                    {{ is_array($js->syarat_json) ? count($js->syarat_json) : 0 }}
                                    Persyaratan
                                </span>
                            </div>

                            {{-- LIST SYARAT --}}
                            <div class="mb-3">
                                <strong class="d-block mb-1 text-muted">📌 Persyaratan:</strong>

                                @if (!empty($js->syarat_json))
                                    <ul class="ps-3 mb-0 small">
                                        @foreach ($js->syarat_json as $syarat)
                                            <li>{{ $syarat }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <small class="text-muted fst-italic">
                                        Tidak ada persyaratan
                                    </small>
                                @endif
                            </div>

                            {{-- TEMPLATE --}}
                            <div class="mb-3">
                                <strong class="d-block mb-1 text-muted">📄 Template Surat:</strong>

                                @if ($js->template)
                                    @php
                                        $ext = pathinfo($js->template->file_url, PATHINFO_EXTENSION);
                                        $icon = in_array($ext, ['doc', 'docx'])
                                            ? 'ti ti-file-type-docx'
                                            : 'ti ti-file-type-pdf';
                                    @endphp

                                    <a href="{{ asset('storage/' . $js->template->file_url) }}" target="_blank"
                                        class="template-badge">
                                        <i class="{{ $icon }}"></i>
                                        {{ strtoupper($ext) }} Template
                                    </a>
                                @else
                                    <div class="no-template">
                                        <i class="ti ti-file-off"></i>
                                        Tidak ada template
                                    </div>
                                @endif
                            </div>

                            {{-- META INFO --}}
                            <div class="small text-muted mt-3">
                                <div>
                                    <i class="ti ti-calendar"></i>
                                    Dibuat: {{ $js->created_at->format('d M Y') }}
                                </div>
                                <div>
                                    <i class="ti ti-refresh"></i>
                                    Update: {{ $js->updated_at->format('d M Y') }}
                                </div>
                            </div>

                        </div>

                        {{-- FOOTER --}}
                        <div class="d-flex justify-content-between pt-3 mt-3 border-top">

                            <a href="{{ route('jenis-surat.edit', $js->jenis_id) }}"
                                class="btn btn-warning btn-sm rounded-pill px-3">
                                <i class="ti ti-edit"></i> Edit
                            </a>

                            <form action="{{ route('jenis-surat.destroy', $js->jenis_id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus jenis surat ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger btn-sm rounded-pill px-3">
                                    <i class="ti ti-trash"></i> Hapus
                                </button>
                            </form>

                        </div>

                    </div>


                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <i class="ti ti-folder-off fs-1 text-muted mb-3 d-block"></i>
                    <h5 class="text-muted">Belum ada jenis surat</h5>
                </div>
            @endforelse

        </div>

        {{-- PAGINATION --}}
        <div class="d-flex justify-content-center mt-5">
            {{ $jenisSurat->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endsection

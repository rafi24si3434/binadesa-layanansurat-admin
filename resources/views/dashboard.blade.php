@extends('layouts.admin.app')
@section('title', 'Dashboard')

@push('styles')
    <style>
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

        .fade-in {
            animation: fadeIn .6s ease-out;
        }

        /* Tema Biru */
        .brand-blue {
            color: #1E40AF !important;
        }

        .brand-blue-bg {
            background: #1E40AF !important;
        }

        .brand-blue-soft {
            background: #EFF6FF !important;
        }

        /* Card Style */
        .card-soft {
            border-radius: 18px;
            background: #ffffff;
            border: 1px solid #e5e7eb;
            box-shadow: 0 6px 22px rgba(0, 0, 0, 0.08);
            transition: .25s ease-in-out;
        }

        .card-soft:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.14);
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid py-4 fade-in">

        {{-- HEADER --}}
        <div class="d-flex align-items-center mb-4">
            <img src="{{ asset('assets/images/logo.jpeg') }}" style="width:180px; margin-right:20px;" />

            <div>
                <h3 class="fw-bold brand-blue mb-0">Dashboard Layanan Mandiri Desa</h3>
                <p class="text-muted mb-0">Sistem Informasi Pelayanan Surat & Administrasi</p>
            </div>

            {{-- JAM --}}
            <div class="ms-auto text-end">
                <h4 class="fw-bold brand-blue mb-0" id="clock" style="font-size:28px;"></h4>
                <span class="text-muted" id="date-today"></span>
            </div>
        </div>

        {{-- STATISTIK RINGKAS --}}
        <div class="row g-4 mt-2">

            <div class="col-md-3">
                <div class="card card-soft p-3 brand-blue-soft">
                    <div class="d-flex align-items-center">
                        <i class="ti ti-users fs-1 brand-blue"></i>
                        <div class="ms-3">
                            <small class="text-muted">Total Warga</small>
                            <h4 class="fw-bold brand-blue mb-0">
                                {{ \App\Models\Warga::count() }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-soft p-3">
                    <div class="d-flex align-items-center">
                        <i class="ti ti-mail fs-1 text-primary"></i>
                        <div class="ms-3">
                            <small class="text-muted">Total Permohonan</small>
                            <h4 class="fw-bold mb-0">
                                {{ \App\Models\PermohonanSurat::count() }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-soft p-3">
                    <div class="d-flex align-items-center">
                        <i class="ti ti-loader fs-1 text-warning"></i>
                        <div class="ms-3">
                            <small class="text-muted">Sedang Diproses</small>
                            <h4 class="fw-bold mb-0">
                                {{ \App\Models\PermohonanSurat::where('status', 'diproses')->count() }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-soft p-3">
                    <div class="d-flex align-items-center">
                        <i class="ti ti-circle-check fs-1 text-success"></i>
                        <div class="ms-3">
                            <small class="text-muted">Selesai</small>
                            <h4 class="fw-bold mb-0">
                                {{ \App\Models\PermohonanSurat::where('status', 'selesai')->count() }}
                            </h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- REKAP STATUS --}}
        <div class="row g-4 mt-4">

            <div class="col-md-3">
                <div class="card card-soft p-3">
                    <small class="text-muted">Diajukan</small>
                    <h4 class="fw-bold text-warning mb-0">
                        {{ \App\Models\PermohonanSurat::where('status', 'diajukan')->count() }}
                    </h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-soft p-3">
                    <small class="text-muted">Diproses</small>
                    <h4 class="fw-bold text-primary mb-0">
                        {{ \App\Models\PermohonanSurat::where('status', 'diproses')->count() }}
                    </h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-soft p-3">
                    <small class="text-muted">Ditolak</small>
                    <h4 class="fw-bold text-danger mb-0">
                        {{ \App\Models\PermohonanSurat::where('status', 'ditolak')->count() }}
                    </h4>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-soft p-3">
                    <small class="text-muted">Selesai</small>
                    <h4 class="fw-bold text-success mb-0">
                        {{ \App\Models\PermohonanSurat::where('status', 'selesai')->count() }}
                    </h4>
                </div>
            </div>

        </div>

        {{-- CHART STATUS --}}
        <div class="row g-4 mt-4">

            {{-- CHART STATUS --}}
            <div class="col-lg-4 col-md-6">
                <div class="card card-soft p-3 h-100">
                    <h6 class="fw-bold brand-blue mb-2">
                        <i class="ti ti-chart-donut"></i> Status Permohonan
                    </h6>
                    <div style="height:220px;">
                        <canvas id="chartStatus"></canvas>
                    </div>
                </div>
            </div>

            {{-- AKTIVITAS TERAKHIR --}}
            <div class="col-lg-4 col-md-6">
                <div class="card card-soft p-3 h-100">
                    <h6 class="fw-bold brand-blue mb-3">
                        <i class="ti ti-activity"></i> Aktivitas Terakhir
                    </h6>

                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-start mb-3">
                            <span class="badge bg-warning me-3">⏳</span>
                            <div>
                                <div class="fw-semibold small">Permohonan Baru</div>
                                <small class="text-muted">Surat Keterangan Domisili</small>
                            </div>
                        </li>

                        <li class="d-flex align-items-start mb-3">
                            <span class="badge bg-primary me-3">🔄</span>
                            <div>
                                <div class="fw-semibold small">Diproses Petugas</div>
                                <small class="text-muted">Surat Pengantar</small>
                            </div>
                        </li>

                        <li class="d-flex align-items-start">
                            <span class="badge bg-success me-3">✅</span>
                            <div>
                                <div class="fw-semibold small">Surat Selesai</div>
                                <small class="text-muted">SK Tidak Mampu</small>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>

            {{-- 🔥 RINGKASAN HARI INI (CARD BARU) --}}
            <div class="col-lg-4 col-md-12">
                <div class="card card-soft p-3 h-100">

                    <h6 class="fw-bold brand-blue mb-3">
                        <i class="ti ti-calendar-stats"></i> Ringkasan Hari Ini
                    </h6>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Permohonan Masuk</span>
                        <span class="fw-bold text-primary">12</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Dalam Proses</span>
                        <span class="fw-bold text-warning">5</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Selesai</span>
                        <span class="fw-bold text-success">6</span>
                    </div>

                    <hr>

                    <div class="text-center">
                        <div class="fw-bold brand-blue" style="font-size:22px;">
                            50%
                        </div>
                        <small class="text-muted">
                            Penyelesaian Hari Ini
                        </small>
                    </div>

                </div>
            </div>

        </div>

        {{-- IDENTITAS PENGEMBANG --}}
        <div class="row g-4 mt-4">

            {{-- DEVELOPER 1 --}}
            <div class="col-lg-12">
                <div class="card card-soft overflow-hidden">

                    <div class="row g-0 align-items-center">

                        {{-- FOTO + BACKGROUND --}}
                        <div class="col-md-4 text-center p-4" style="background:linear-gradient(135deg,#1E40AF,#3B82F6);">

                            <img src="{{ asset('assets/images/Muhammad_Rafi.jpeg') }}" class="rounded-circle shadow mb-3"
                                style="width:130px;height:130px;object-fit:cover;border:5px solid #fff;">

                            <h5 class="fw-bold text-white mb-0">
                                Muhammad Rafi
                            </h5>
                            <small class="text-white-50">
                                Developer Sistem
                            </small>
                        </div>

                        {{-- INFO --}}
                        <div class="col-md-8 p-4">

                            <h4 class="fw-bold brand-blue mb-3">
                                Profil Pengembang
                            </h4>

                            <div class="row mb-3">
                                <div class="col-md-6 mb-2">
                                    <strong>NIM</strong><br>
                                    <span class="text-muted">2457301096</span>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Program Studi</strong><br>
                                    <span class="text-muted">Sistem Informasi</span>
                                </div>
                            </div>

                            {{-- SOSIAL --}}
                            <div class="d-flex align-items-center gap-3 fs-4">
                                <a href="#" class="text-primary"><i class="fa-brands fa-linkedin"></i></a>
                                <a href="#" class="text-dark"><i class="fa-brands fa-github"></i></a>
                                <a href="#" class="text-info"><i class="fa-brands fa-instagram"></i></a>
                            </div>

                        </div>

                    </div>

                </div>
            </div>

            {{-- DEVELOPER 2 --}}
            <div class="col-lg-12">
                <div class="card card-soft overflow-hidden">

                    <div class="row g-0 align-items-center">

                        {{-- FOTO + BACKGROUND --}}
                        <div class="col-md-4 text-center p-4" style="background:linear-gradient(135deg,#0EA5E9,#38BDF8);">

                            <img src="{{ asset('assets/images/Ricardo_Zulkifli.jpeg') }}"
                                class="rounded-circle shadow mb-3"
                                style="width:130px;height:130px;object-fit:cover;border:5px solid #fff;">

                            <h5 class="fw-bold text-white mb-0">
                                Muhammad Hirzi Kurniawan
                            </h5>
                            <small class="text-white-50">
                                Developer Pemula
                            </small>
                        </div>

                        {{-- INFO --}}
                        <div class="col-md-8 p-4">

                            <h4 class="fw-bold brand-blue mb-3">
                                Profil Pengembang
                            </h4>

                            <div class="row mb-3">
                                <div class="col-md-6 mb-2">
                                    <strong>NIM</strong><br>
                                    <span class="text-muted">2457301091</span>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <strong>Program Studi</strong><br>
                                    <span class="text-muted">Sistem Informasi</span>
                                </div>
                            </div>

                            {{-- SOSIAL --}}
                            <div class="d-flex align-items-center gap-3 fs-4">
                                <a href="#" class="text-primary"><i class="fa-brands fa-linkedin"></i></a>
                                <a href="#" class="text-dark"><i class="fa-brands fa-github"></i></a>
                                <a href="#" class="text-info"><i class="fa-brands fa-instagram"></i></a>
                            </div>

                        </div>

                    </div>

                </div>
            </div>

        </div>


    </div>
@endsection

@push('scripts')
    <script>
        function updateClock() {
            const now = new Date();
            document.getElementById("clock").innerHTML =
                now.toLocaleTimeString('id-ID', {
                    hour12: false
                });

            document.getElementById("date-today").innerHTML =
                now.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
        }

        updateClock();
        setInterval(updateClock, 1000);
    </script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const chartStatus = new Chart(
            document.getElementById('chartStatus'), {
                type: 'doughnut',
                data: {
                    labels: ['Diajukan', 'Diproses', 'Ditolak', 'Selesai'],
                    datasets: [{
                        data: [
                            {{ \App\Models\PermohonanSurat::where('status', 'diajukan')->count() }},
                            {{ \App\Models\PermohonanSurat::where('status', 'diproses')->count() }},
                            {{ \App\Models\PermohonanSurat::where('status', 'ditolak')->count() }},
                            {{ \App\Models\PermohonanSurat::where('status', 'selesai')->count() }}
                        ],
                        backgroundColor: [
                            '#FBBF24', // kuning
                            '#3B82F6', // biru
                            '#EF4444', // merah
                            '#22C55E' // hijau
                        ],
                        borderWidth: 0
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    cutout: '70%'
                }
            }
        );
    </script>
@endpush

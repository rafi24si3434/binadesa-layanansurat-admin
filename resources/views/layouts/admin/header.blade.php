<div class="app-topstrip py-3 px-4 w-100 d-lg-flex align-items-center justify-content-between"
    style="
        background:linear-gradient(135deg,#1E40AF,#2563EB,#0EA5E9);
        backdrop-filter:blur(6px);
        box-shadow:0 4px 14px rgba(0,0,0,0.25);
    ">

    {{-- BAGIAN KIRI --}}
    <div class="d-flex align-items-center gap-4">

        {{-- LOGO --}}
        <a href="{{ route('dashboard') }}"
           class="d-flex align-items-center gap-3 text-white text-decoration-none">
            <img src="{{ asset('assets/images/logo.jpeg') }}"
                 style="width:52px;"
                 class="drop-shadow-lg">

            <span class="fw-bold fs-5" style="letter-spacing:.6px;">
                ADMIN LAYANAN MANDIRI
            </span>
        </a>

        {{-- QUICK ACTION --}}
        <div class="d-none d-xl-flex align-items-center gap-2">
            <a href="#"
               class="btn btn-sm px-3 py-1 text-white"
               style="background:rgba(255,255,255,0.2); border-radius:999px;">
                <i class="ti ti-lifebuoy fs-5"></i> Bantuan
            </a>
            <a href="#"
               class="btn btn-sm px-3 py-1 text-white"
               style="background:rgba(255,255,255,0.2); border-radius:999px;">
                <i class="ti ti-file-text fs-5"></i> Template Surat
            </a>
            <a href="#"
               class="btn btn-sm px-3 py-1 text-white"
               style="background:rgba(255,255,255,0.2); border-radius:999px;">
                <i class="ti ti-briefcase fs-5"></i> Layanan
            </a>
        </div>

    </div>

    {{-- BAGIAN KANAN --}}
    <div class="d-flex align-items-center gap-3">

        @if (session()->has('user_id'))

            <div class="dropdown">

                <button class="btn d-flex align-items-center gap-2 px-2 py-1 text-white"
                    style="
                        background:rgba(255,255,255,0.15);
                        border:1px solid rgba(255,255,255,0.35);
                        border-radius:999px;
                    "
                    data-bs-toggle="dropdown">

                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:38px; height:38px; background:rgba(255,255,255,0.25);">
                        <i class="ti ti-user fs-5"></i>
                    </div>

                    <div class="text-start d-none d-lg-block" style="line-height:1;">
                        <div class="fw-bold" style="font-size:14px;">
                            {{ session('user_name') }}
                        </div>
                        <small class="opacity-75" style="font-size:11px;">
                            {{ ucfirst(session('role')) }}
                        </small>
                    </div>

                    <i class="ti ti-chevron-down ms-1"></i>
                </button>

                <ul class="dropdown-menu dropdown-menu-end shadow-lg"
                    style="border-radius:16px; min-width:220px;">

                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-bold">{{ session('user_name') }}</div>
                        <small class="text-muted">{{ ucfirst(session('role')) }}</small>
                    </li>

                    <li>
                        <a href="{{ route('user.profil') }}"
                           class="dropdown-item d-flex align-items-center gap-2">
                            <i class="ti ti-user-edit"></i> Profil Saya
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <a href="{{ route('logout') }}"
                           class="dropdown-item text-danger d-flex align-items-center gap-2"
                           onclick="return confirm('Keluar dari aplikasi?')">
                            <i class="ti ti-logout"></i> Keluar
                        </a>
                    </li>
                </ul>

            </div>

        @else
            <a href="{{ route('login.form') }}"
               class="btn btn-light d-flex align-items-center gap-2 px-4"
               style="border-radius:999px;">
                <i class="ti ti-login fs-5"></i> Login
            </a>
        @endif

    </div>

</div>

{{-- NAV BAWAH --}}
<div class="d-flex align-items-center gap-2 px-4 py-2"
     style="background:#EFF6FF; border-bottom:1px solid #DBEAFE;">
    <span class="fw-bold text-primary small">
        Panel Navigasi • Sistem Layanan Mandiri Desa
    </span>
</div>

{{-- 🔽 SPACER (INI KUNCINYA) --}}
<div style="height:16px;"></div>

{{-- BOOTSTRAP JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

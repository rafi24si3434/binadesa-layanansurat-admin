<aside class="left-sidebar" style="background:#ffffff; border-right:1px solid #e5e7eb;">

    <div>

        {{-- LOGO --}}
        <div class="brand-logo text-center border-bottom"
            style="background:#ffffff; padding-top:64px; padding-bottom:20px;">

            <a href="{{ route('dashboard') }}" class="text-nowrap logo-img d-block">

                <img src="{{ asset('assets/images/logo.jpeg') }}" alt="Logo" class="drop-shadow-lg mb-2"
                    style="
                width:120px;
                margin-top:20px;
             ">
            </a>

            <small class="text-muted d-block mt-1">
                Layanan Mandiri Desa
            </small>
        </div>




        {{-- USER PROFILE --}}
        @if (session()->has('user_id'))
            @php
                $user = \App\Models\User::with('fotoProfil')->find(session('user_id'));
                $foto = $user?->fotoProfil?->file_url
                    ? asset('storage/' . $user->fotoProfil->file_url)
                    : 'https://ui-avatars.com/api/?name=' .
                        urlencode($user->name) .
                        '&background=2563EB&color=fff&size=90&rounded=true';
            @endphp

            <div class="sidebar-profile text-center py-4 px-3">

                {{-- Avatar --}}
                <img src="{{ $foto }}" class="rounded-circle shadow mb-2" width="80" height="80"
                    style="object-fit:cover; border:3px solid #2563EB;">

                {{-- Nama --}}
                <h6 class="fw-bold mb-0 text-dark">
                    {{ $user->name }}
                </h6>

                {{-- Role --}}
                <span class="badge mt-1"
                    style="
                        background:#2563EB;
                        color:white;
                        padding:6px 14px;
                        border-radius:10px;
                    ">
                    {{ ucfirst($user->role) }}
                </span>

                <hr class="mt-3">
            </div>
        @endif

        {{-- NAVIGATION --}}
        <nav class="sidebar-nav scroll-sidebar px-2" data-simplebar="">
            <ul id="sidebarnav">

                {{-- TITLE --}}
                <li class="nav-small-cap mt-3 mb-2">
                    <span class="fw-bold text-muted small">
                        MENU UTAMA
                    </span>
                </li>

                {{-- DASHBOARD --}}
                <li class="sidebar-item mb-1">
                    <a class="sidebar-link d-flex align-items-center py-2 px-3 rounded hover-menu"
                        href="{{ route('dashboard') }}">
                        <iconify-icon icon="solar:home-2-line-duotone" class="me-3" width="20"></iconify-icon>
                        <span>Dashboard</span>
                    </a>
                </li>

                {{-- USERS --}}
                <li class="sidebar-item mb-1">
                    <a class="sidebar-link d-flex align-items-center py-2 px-3 rounded hover-menu"
                        href="{{ route('user.index') }}">
                        <iconify-icon icon="solar:users-group-rounded-line-duotone" class="me-3"
                            width="20"></iconify-icon>
                        <span>Users</span>
                    </a>
                </li>

                {{-- WARGA --}}
                <li class="sidebar-item mb-1">
                    <a class="sidebar-link d-flex align-items-center py-2 px-3 rounded hover-menu"
                        href="{{ route('warga.index') }}">
                        <iconify-icon icon="solar:users-group-two-rounded-line-duotone" class="me-3"
                            width="20"></iconify-icon>
                        <span>Warga</span>
                    </a>
                </li>

                <li class="sidebar-item mb-1">
                    <a class="sidebar-link d-flex align-items-center py-2 px-3 rounded hover-menu"
                        href="{{ route('jenis-surat.index') }}">
                        <iconify-icon icon="solar:file-text-line-duotone" class="me-3" width="20"></iconify-icon>
                        <span>Jenis Surat</span>
                    </a>
                </li>

                <li class="sidebar-item mb-1">
                    <a class="sidebar-link d-flex align-items-center py-2 px-3 rounded hover-menu"
                        href="{{ route('permohonan-surat.index') }}">
                        <iconify-icon icon="solar:mailbox-line-duotone" class="me-3" width="20">
                        </iconify-icon>
                        <span>Permohonan Surat</span>
                    </a>
                </li>

                <li class="sidebar-item mb-1">
                    <a class="sidebar-link d-flex align-items-center py-2 px-3 rounded hover-menu"
                        href="{{ route('berkas.index') }}">
                        <iconify-icon icon="solar:folder-with-files-line-duotone" class="me-3" width="20">
                        </iconify-icon>
                        <span>Berkas Persyaratan</span>
                    </a>
                </li>

                <li class="sidebar-item mb-1">
                    <a class="sidebar-link d-flex align-items-center py-2 px-3 rounded hover-menu"
                        href="{{ route('riwayat-status.index') }}">
                        <iconify-icon icon="solar:history-line-duotone" class="me-3" width="20">
                        </iconify-icon>
                        <span>Riwayat Status Surat</span>
                    </a>
                </li>



            </ul>
        </nav>

    </div>

</aside>

{{-- STYLE TAMBAHAN --}}
<style>
    .sidebar-link {
        color: #374151 !important;
        font-weight: 500;
        transition: .2s ease;
    }

    .hover-menu:hover {
        background: linear-gradient(135deg, #2563EB, #0EA5E9) !important;
        color: #ffffff !important;
    }

    .hover-menu:hover iconify-icon {
        color: #ffffff !important;
    }
</style>

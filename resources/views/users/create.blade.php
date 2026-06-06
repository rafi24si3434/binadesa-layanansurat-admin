@extends('layouts.admin.app')
@section('title', 'Tambah Warga')

@push('styles')
<style>
    .fade-in {
        animation: fadeIn .5s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid fade-in">

    {{-- HEADER --}}
    <h3 class="fw-bold text-primary mb-3">➕ Tambah Data Warga</h3>

    {{-- CARD FORM --}}
    <div class="card p-4 shadow-sm" style="border-radius:14px;">
        <form action="{{ route('warga.store') }}" method="POST">
            @csrf

            {{-- NO KTP --}}
            <label class="fw-semibold">No KTP</label>
            <input type="text"
                   name="no_ktp"
                   class="form-control mb-3"
                   placeholder="Nomor Induk Kependudukan"
                   required>

            {{-- NAMA --}}
            <label class="fw-semibold">Nama Lengkap</label>
            <input type="text"
                   name="nama"
                   class="form-control mb-3"
                   placeholder="Nama lengkap warga"
                   required>

            {{-- JENIS KELAMIN --}}
            <label class="fw-semibold">Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control mb-3" required>
                <option value="">-- Pilih --</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
            </select>

            {{-- AGAMA --}}
            <label class="fw-semibold">Agama</label>
            <select name="agama" class="form-control mb-3" required>
                <option value="">-- Pilih Agama --</option>
                <option>Islam</option>
                <option>Kristen</option>
                <option>Katolik</option>
                <option>Hindu</option>
                <option>Buddha</option>
                <option>Konghucu</option>
            </select>

            {{-- PEKERJAAN --}}
            <label class="fw-semibold">Pekerjaan</label>
            <input type="text"
                   name="pekerjaan"
                   class="form-control mb-3"
                   placeholder="Pekerjaan warga">

            {{-- TELEPON --}}
            <label class="fw-semibold">No Telepon</label>
            <input type="text"
                   name="telp"
                   class="form-control mb-3"
                   placeholder="08xxxxxxxxxx">

            {{-- EMAIL --}}
            <label class="fw-semibold">Email</label>
            <input type="email"
                   name="email"
                   class="form-control mb-3"
                   placeholder="email@contoh.com">

            {{-- ACTION --}}
            <div class="mt-3">
                <button class="btn btn-success px-4">
                    <i class="ti ti-device-floppy"></i> Simpan
                </button>
                <a href="{{ route('warga.index') }}" class="btn btn-secondary px-4">
                    Kembali
                </a>
            </div>

        </form>
    </div>

</div>
@endsection

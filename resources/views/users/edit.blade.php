@extends('layouts.admin.app')
@section('title', 'Edit User')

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
<div class="container-fluid fade-in" style="padding-top:32px;">

    {{-- HEADER --}}
    <h3 class="fw-bold text-primary mb-3">✏ Edit User</h3>

    {{-- CARD (FULL WIDTH) --}}
    <div class="card p-4 shadow-sm" style="border-radius:14px;">
        <form action="{{ route('user.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- NAMA --}}
            <label class="fw-semibold">Nama</label>
            <input type="text"
                   name="name"
                   class="form-control mb-3"
                   value="{{ $user->name }}"
                   required>

            {{-- EMAIL --}}
            <label class="fw-semibold">Email</label>
            <input type="email"
                   name="email"
                   class="form-control"
                   value="{{ $user->email }}"
                   required>

            {{-- EMAIL STATUS --}}
            <div id="email-status" class="mb-3 mt-1"></div>

            {{-- PASSWORD --}}
            <label class="fw-semibold">Password (kosongkan jika tidak diganti)</label>
            <input type="password"
                   name="password"
                   class="form-control mb-3"
                   placeholder="Biarkan kosong jika tidak ingin mengubah password">

            {{-- ROLE --}}
            <label class="fw-semibold">Role</label>
            <select name="role" class="form-select mb-4">
                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>
                <option value="petugas" {{ $user->role == 'petugas' ? 'selected' : '' }}>
                    Petugas
                </option>
            </select>

            {{-- ACTION --}}
            <div class="d-flex gap-2">
                <button class="btn btn-primary px-4 rounded-pill">
                    <i class="ti ti-device-floppy"></i> Update
                </button>

                <a href="{{ route('user.index') }}"
                   class="btn btn-secondary px-4 rounded-pill">
                    Kembali
                </a>
            </div>

        </form>
    </div>

    {{-- EMAIL CHECK SCRIPT --}}
    <script>
        document.querySelector('input[name="email"]').addEventListener('input', function () {
            let email = this.value;

            fetch("{{ route('user.checkEmail') }}?email=" + email)
                .then(res => res.json())
                .then(data => {
                    let msg = document.getElementById("email-status");

                    if (data.exists) {
                        msg.innerHTML = "<small class='text-danger'>Email sudah dipakai</small>";
                    } else {
                        msg.innerHTML = "<small class='text-success'>Email tersedia ✓</small>";
                    }
                });
        });
    </script>

</div>
@endsection

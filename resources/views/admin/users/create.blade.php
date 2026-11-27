@extends('layouts.app')

@section('content')
<div class="container-fluid px-3 py-2 d-flex justify-content-center">
    <div class="card border shadow-sm rounded-4 p-4" style="width: 100%; max-width: 600px;">
        <h5 class="fw-bold mb-4 text-body"><i class="bi bi-person-plus me-2 text-primary"></i>Tambah Akun Pengguna</h5>

        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold small">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Masukkan nama..." required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="nama@ptipd.com" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">Password <span class="text-danger">*</span></label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 6 karakter" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold small">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx">
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Role / Hak Akses <span class="text-danger">*</span></label>
                <select name="role" class="form-select @error('role') is-invalid @enderror" required>
                    <option value="admin" selected>Admin (Input Peminjaman & Pengembalian)</option>
                    <option value="super_admin">Super Admin (Akses Penuh Seluruh Sistem)</option>
                </select>
                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <button type="submit" class="btn btn-primary px-4 fw-bold">
                    <i class="bi bi-check-lg me-1"></i> Simpan Akun
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary px-4 fw-medium">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
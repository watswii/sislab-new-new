@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Tambah Komponen</h5>
                    <a href="{{ route('komponen.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Kembali</a>
                </div>

                <form action="{{ route('komponen.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Komponen</label>
                        <input type="text" name="nama_komponen" class="form-control rounded-3" placeholder="Contoh: Remote AC" required>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('komponen.index') }}" class="btn btn-light rounded-3">Batal</a>
                        <button type="submit" class="btn btn-primary rounded-3">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
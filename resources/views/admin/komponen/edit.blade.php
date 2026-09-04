@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm rounded-4 p-4 bg-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Edit Komponen</h5>
                    <a href="{{ route('komponen.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">Kembali</a>
                </div>

                <form action="{{ route('komponen.update', $komponen->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Komponen</label>
                        <input type="text" name="nama_komponen" class="form-control rounded-3" value="{{ old('nama_komponen', $komponen->nama_komponen) }}" required>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('komponen.index') }}" class="btn btn-light rounded-3">Batal</a>
                        <button type="submit" class="btn btn-warning rounded-3 text-dark fw-bold">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
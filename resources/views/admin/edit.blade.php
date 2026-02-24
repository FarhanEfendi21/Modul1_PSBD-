@extends('admin.layout')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 mt-4">
        <h4 class="mb-0 fw-bold"><i class="fa-solid fa-user-pen me-2"></i>Ubah Data Admin</h4>
        <a href="{{ route('admin.index') }}" class="btn btn-secondary fw-bold rounded-3 shadow-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 rounded-3 mb-5">
        <div class="card-body p-4">
            <form method="post" action="{{ route('admin.update', $data->id_admin) }}">
                @csrf
                <div class="mb-3">
                    <label for="id_admin" class="form-label fw-bold">ID Admin</label>
                    <input type="text" class="form-control" id="id_admin" name="id_admin" value="{{ $data->id_admin }}">
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label fw-bold">Nama Admin</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="{{ $data->nama }}">
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label fw-bold">Alamat</label>
                    <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $data->alamat }}">
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label fw-bold">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="{{ $data->username }}">
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label fw-bold">Password Baru (Biarkan kosong jika tidak ingin mengubah)</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password Baru">
                </div>
                <div class="text-end mt-4">
                    <button type="submit" class="btn btn-primary px-4 fw-bold">
                        <i class="fa-solid fa-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div> 
@stop

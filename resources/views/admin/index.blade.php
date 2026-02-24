@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="header-title">
        <i class="fa-solid fa-list-ul me-2"></i> Data Admin
    </div>
    <a href="{{ route('admin.create') }}" class="btn action-btn btn-add px-3 py-2">
        <i class="fa-solid fa-plus me-1"></i> Tambah Data
    </a>
</div>

<div class="card-custom">
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th style="width: 15%;">No.</th>
                    <th style="width: 25%;">Nama</th>
                    <th style="width: 25%;">Alamat</th>
                    <th style="width: 20%;">Username</th>
                    <th style="width: 15%;">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($datas as $data)
                <tr>
                    <td>{{ $data->id_admin }}</td>
                    <td>{{ $data->nama }}</td>
                    <td>{{ $data->alamat }}</td>
                    <td>{{ $data->username }}</td>
                    <td>
                        <div class="d-flex">
                            <a href="{{ route('admin.edit', $data->id_admin) }}" class="btn action-btn btn-edit">
                                <i class="fa-solid fa-pen-to-square text-dark"></i>
                            </a>
                            <button type="button" class="btn action-btn btn-delete text-white" data-bs-toggle="modal" data-bs-target="#hapusModal{{ $data->id_admin }}">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>

                        <!-- Delete Admin Modal -->
                        <div class="modal fade" id="hapusModal{{ $data->id_admin }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title fw-bold">Konfirmasi Hapus</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center py-4">
                                        <i class="fa-solid fa-triangle-exclamation text-danger mb-3" style="font-size: 3rem;"></i>
                                        <p class="mb-0">Apakah anda yakin ingin menghapus data admin <strong>{{ $data->nama }}</strong>?</p>
                                    </div>
                                    <div class="modal-footer border-0 justify-content-center pb-4">
                                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="{{ route('admin.delete', $data->id_admin) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger px-4">Ya, Hapus</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                @endforeach
                @if(count($datas) == 0)
                <tr>
                    <td colspan="5" class="text-center py-4 text-muted">Belum ada data admin.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>
@endsection

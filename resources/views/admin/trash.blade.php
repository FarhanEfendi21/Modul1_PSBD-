@extends('admin.layout')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="header-title text-danger">
        <i class="fa-solid fa-trash-can me-2"></i> Trash Data Admin
    </div>
    @if(count($datas) > 0)
    <button type="button" class="btn action-btn btn-undo-all px-3 py-2 text-dark" data-bs-toggle="modal" data-bs-target="#restoreAllModal">
        <i class="fa-solid fa-rotate-left me-1"></i> Undo All Data
    </button>
    @endif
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
                            <button type="button" class="btn action-btn btn-undo text-white me-1" data-bs-toggle="modal" data-bs-target="#undoModal{{ $data->id_admin }}">
                                <i class="fa-solid fa-rotate-left"></i>
                            </button>
                            <button type="button" class="btn action-btn btn-delete text-white" data-bs-toggle="modal" data-bs-target="#hapusPermanenModal{{ $data->id_admin }}">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </div>

                        <!-- Undo Delete Modal -->
                        <div class="modal fade" id="undoModal{{ $data->id_admin }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title fw-bold text-success">Konfirmasi Undo</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center py-4">
                                        <i class="fa-solid fa-rotate-left text-success mb-3" style="font-size: 3rem;"></i>
                                        <p class="mb-0">Apakah anda benar-benar ingin mengembalikan data admin <strong>{{ $data->nama }}</strong>?</p>
                                    </div>
                                    <div class="modal-footer border-0 justify-content-center pb-4">
                                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="{{ route('admin.restore', $data->id_admin) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success px-4">Ya, Kembalikan</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Permanent Delete Modal -->
                        <div class="modal fade" id="hapusPermanenModal{{ $data->id_admin }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow">
                                    <div class="modal-header border-0">
                                        <h5 class="modal-title fw-bold text-danger">Konfirmasi Hapus Permanen</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body text-center py-4">
                                        <i class="fa-solid fa-triangle-exclamation text-danger mb-3" style="font-size: 3rem;"></i>
                                        <p class="mb-0">Apakah anda yakin ingin menghapus <strong>permanen</strong> data admin <strong>{{ $data->nama }}</strong>? Data yang dihapus permanen tidak dapat dikembalikan lagi.</p>
                                    </div>
                                    <div class="modal-footer border-0 justify-content-center pb-4">
                                        <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                                        <form method="POST" action="{{ route('admin.forceDelete', $data->id_admin) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-danger px-4">Ya, Hapus Permanen</button>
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
                    <td colspan="5" class="text-center py-4 text-muted">Tidak ada data di dalam Trash.</td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
</div>

<!-- Restore All Modal -->
@if(count($datas) > 0)
<div class="modal fade" id="restoreAllModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold text-warning">Konfirmasi Restore Semua Data</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center py-4">
                <i class="fa-solid fa-rotate-left text-warning mb-3" style="font-size: 3rem;"></i>
                <p class="mb-0">Apakah anda yakin ingin melakukan <strong>Undo</strong> untuk semua data admin yang ada di Trash?</p>
            </div>
            <div class="modal-footer border-0 justify-content-center pb-4">
                <button type="button" class="btn btn-light px-4" data-bs-dismiss="modal">Batal</button>
                <form method="POST" action="{{ route('admin.restoreAll') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-warning px-4">Ya, Undo Semua</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

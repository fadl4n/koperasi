@extends('admin.layout.app')

@section('title', 'Data Pengawas')

@section('content')
<div class="container">
    <h3 class="mb-4">Data Pengawas</h3>
 {{-- Tombol Tambah + Form Pencarian --}}
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('pengawas.create') }}" class="btn" style="background-color: #28a745; color: white;">+ Tambah Pengawas</a>

        <form action="{{ route('pengawas.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2" placeholder="Cari nama atau alamat...">
            <button type="submit" class="btn btn-success">Cari</button>
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Umur</th>
                    <th>Jenis Kelamin</th>
                    <th>Pekerjaan</th>
                    <th>alamat</th>
                    <th>Jabatan</th>
                    <th>Tanggal Dipilih</th>
                    <th>Status</th>
                        <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pengawas as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->umur }}</td>
                    <td>{{ $item->jenis_kelamin }}</td>
                    <td>{{ $item->pekerjaan }}</td>
                    <td>{{ $item->tempat_tinggal }}</td>
                    <td>{{ $item->jabatan }}</td>
                    <td>{{ $item->tanggal_dipilih }}</td>
                      <td>
                        @if($item->status == 1)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('pengawas.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                         @if($item->status == 0)
                        <a href="{{ route('pengawas.detail', $item->id) }}" class="btn btn-sm btn-info" title="Detail">
                            <i class="bi bi-info-circle"></i>
                        </a>
                        @endif
                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $item->id }}" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                        <form id="delete-form-{{ $item->id }}" action="{{ route('pengawas.destroy', $item->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" class="text-center">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // SweetAlert konfirmasi hapus
        document.body.addEventListener('click', function (e) {
            if (e.target.closest('.btn-delete')) {
                const id = e.target.closest('.btn-delete').dataset.id;

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data tidak dapat dikembalikan setelah dihapus!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('delete-form-' + id).submit();
                    }
                });
            }
        });

        // SweetAlert sukses setelah redirect
        @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session("success") }}',
            showConfirmButton: false,
            timer: 2000
        });
        @endif
    });
</script>
@endsection

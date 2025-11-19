@extends('admin.layout.app')

@section('title', 'Data Anggota')

@section('content')
<div class="container">
    <h3 class="mb-4">Data Anggota</h3>

    {{-- Tombol Tambah + Form Pencarian --}}
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('anggota.create') }}" class="btn" style="background-color: #28a745; color: white;">+ Tambah Anggota</a>

        <form action="{{ route('anggota.index') }}" method="GET" class="d-flex">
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
                    <th>Alamat</th>
                    <th>Umur</th>
                    <th>Jenis Kelamin</th>
                    <th>Tanggal Masuk</th>
                    <th>Pekerjaan</th>
                    <th>Status</th>
                    <th style="width: 120px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggotas as $index => $anggota)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $anggota->nama }}</td>
                    <td>{{ $anggota->alamat }}</td>
                    <td>{{ $anggota->umur }}</td>
                    <td>{{ $anggota->jenis_kelamin }}</td>
                    <td>{{ $anggota->tanggal_masuk }}</td>
                    <td>{{ $anggota->mata_pencaharian }}</td>
                    <td>
                        @if($anggota->status == 0)
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Tidak Aktif</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('anggota.edit', $anggota->id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>

                        @if($anggota->status == 1)
                        <a href="{{ route('anggota.detail', $anggota->id) }}" class="btn btn-sm btn-info" title="Detail">
                            <i class="bi bi-info-circle"></i>
                        </a>
                        @endif

                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $anggota->id }}" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>

                        <form id="delete-form-{{ $anggota->id }}" action="{{ route('anggota.destroy', $anggota->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="12" class="text-center">Belum ada data anggota.</td>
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

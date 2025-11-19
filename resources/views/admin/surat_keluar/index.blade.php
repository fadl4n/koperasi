@extends('admin.layout.app')

@section('title', 'Data Surat Keluar')

@section('content')
<div class="container">
    <h3 class="mb-4">Data Surat Keluar</h3>

    <a href="{{ route('surat_keluar.create') }}" class="btn mb-3" style="background-color: #28a745; color: white;">+ Tambah Surat</a>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th style="width: 150px;">Penerima</th>
                    <th style="width: 150px;">Alamat</th>
                    <th style="width: 120px;">Tanggal</th>
                    <th style="max-width: 300px;">Ringkasan Isi</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($suratKeluars as $index => $surat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                     <td>{{ $surat->penerima }}</td>
                    <td>{{ $surat->alamat }}</td>
                    <td>{{ $surat->tanggal }}</td>
                    <td style="max-width: 300px; word-break: break-word; white-space: pre-wrap;">{{ $surat->ringkasan_isi }}</td>

                    <td>
                        <a href="{{ route('surat_keluar.edit', $surat->id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $surat->id }}" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                        <form id="delete-form-{{ $surat->id }}" action="{{ route('surat_keluar.destroy', $surat->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data surat keluar.</td>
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

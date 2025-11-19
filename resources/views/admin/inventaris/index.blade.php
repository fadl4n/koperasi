@extends('admin.layout.app')

@section('title', 'Data Inventaris')

@section('content')
<div class="container">
    <h3 class="mb-4">Data Inventaris</h3>

    <a href="{{ route('inventaris.create') }}" class="btn mb-3" style="background-color: #28a745; color: white;">+ Tambah Inventaris</a>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Barang</th>
                    <th>Tipe</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Total Harga</th>
                    <th style="width: 100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inventaris as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->tipe }}</td>
                    <td>{{ $item->tanggal }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('inventaris.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $item->id }}" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                        <form id="delete-form-{{ $item->id }}" action="{{ route('inventaris.destroy', $item->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">Belum ada data inventaris.</td>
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
        // Konfirmasi hapus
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

        // Notifikasi sukses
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

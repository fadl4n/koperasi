@extends('user.layouts.app')

@section('title', 'Daftar Saran')

@section('content')
    <div class="container mb-4">
        <h4>Daftar Saran</h4>

        <a href="{{ route('saran.create') }}" class="btn btn-success mb-3">+ Tambah Saran</a>

        <table class="table table-bordered table-hover">
            <thead class="custom-header">
                <tr>
                    <th>Tanggal</th>
                    <th>Saran</th>
                    <th>Tanggapan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sarans as $saran)
                    <tr>
                        <td>{{ $saran->tanggal }}</td>
                        <td>{{ $saran->saran }}</td>
                        <td>{{ $saran->tanggapan ?? '-' }}</td>
                        <td>
                            @if ($saran->status == 0)
                                <span class="badge bg-primary">Diproses</span>
                            @elseif($saran->status == 1)
                                <span class="badge bg-success">Diterima</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                       <td>
    <a href="{{ route('saran.edit', $saran->id) }}" class="btn btn-sm btn-primary" title="Edit">
        <i class="fas fa-edit"></i>
    </a>

    <form id="delete-form-{{ $saran->id }}" action="{{ route('saran.destroy', $saran->id) }}"
        method="POST" class="d-inline">
        @csrf
        @method('DELETE')
        <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $saran->id }}" title="Hapus">
            <i class="fas fa-trash-alt"></i>
        </button>
    </form>
</td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Belum ada saran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@section('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Tombol hapus
            document.querySelectorAll('.btn-delete').forEach(function(btn) {
                btn.addEventListener('click', function() {
                    const id = this.dataset.id;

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
                });
            });

            @if (session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 2000
                });
            @endif

            @if (session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: '{{ session('error') }}',
                    showConfirmButton: false,
                    timer: 2500
                });
            @endif

        });
    </script>
@endsection

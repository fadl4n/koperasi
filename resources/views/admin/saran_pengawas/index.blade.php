@extends('admin.layout.app')

@section('title', 'Data Saran Pengawas')

@section('content')
<div class="container">
    <h3 class="mb-4">Data Saran Pengawas</h3>

    <a href="{{ route('saran_pengawas.create') }}" class="btn mb-3" style="background-color: #28a745; color: white;">+ Tambah Saran</a>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
           <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Saran</th>
                    <th>Tanggapan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
           <tbody>
    @forelse($data as $index => $item)
    <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $item->tanggal }}</td>
        <td>{{ $item->pengawas->nama ?? '-' }}</td>
        <td style="max-width: 300px; white-space: normal; word-wrap: break-word;" title="{{ $item->saran }}">
            {{ $item->saran }}
        </td>
        <td style="max-width: 200px; white-space: normal; word-wrap: break-word;" title="{{ $item->tanggapan }}">
            {{ $item->tanggapan }}
        </td>
        <td>
            <a href="{{ route('saran_pengawas.edit', $item->id) }}" class="btn btn-sm btn-warning" title="Edit">
                <i class="bi bi-pencil-square"></i>
            </a>
            <button type="button" class="btn btn-sm btn-danger btn-delete"
                    data-id="{{ $item->id }}" title="Hapus">
                <i class="bi bi-trash"></i>
            </button>
            <form id="delete-form-{{ $item->id }}"
                  action="{{ route('saran_pengawas.destroy', $item->id) }}"
                  method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="6" class="text-center">Belum ada data saran pengawas.</td>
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
        // SweetAlert hapus data
        document.querySelectorAll('.btn-delete').forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const form = document.getElementById('delete-form-' + id);

                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: "Data akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, hapus!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // SweetAlert sukses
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

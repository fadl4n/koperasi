@extends('admin.layout.app')

@section('title', 'Data Saran Pejabat')

@section('content')
<div class="container">
    <h3 class="mb-4">Data Saran Pejabat</h3>

    <a href="{{ route('saran_pejabat.create') }}" class="btn mb-3" style="background-color: #28a745; color: white;">+ Tambah Saran</a>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama</th>
                    <th>Jabatan</th>
                    <th>Alamat</th>
                    <th>Saran</th>
                    <th>Aksi</th>
                </tr>
            </thead>
           <tbody>
    @forelse($sarans as $index => $saran)
        <tr>
            <td style="width: 5%;">{{ $index + 1 }}</td>
            <td style="width: 15%;">{{ $saran->tanggal }}</td>
            <td style="width: 15%;">{{ $saran->nama }}</td>
            <td style="width: 10%;">{{ $saran->jabatan }}</td>
            <td style="width: 15%;">{{ $saran->alamat }}</td>
            <td style="width: 30%; white-space: normal; word-wrap: break-word;" title="{{ $saran->saran }}">
                {{ $saran->saran }}
            </td>
            <td style="width: 10%;">
                <a href="{{ route('saran_pejabat.edit', $saran->id) }}" class="btn btn-sm btn-warning" title="Edit">
                    <i class="bi bi-pencil-square"></i>
                </a>
                <button type="button" class="btn btn-sm btn-danger btn-delete"
                    data-id="{{ $saran->id }}" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
                <form id="delete-form-{{ $saran->id }}"
                      action="{{ route('saran_pejabat.destroy', $saran->id) }}"
                      method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="7" class="text-center">Belum ada data saran pejabat.</td>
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

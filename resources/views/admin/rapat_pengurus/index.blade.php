@extends('admin.layout.app')

@section('title', 'Data Rapat Pengurus')

@section('content')
<style>
    td, th {
        white-space: normal !important;
        word-wrap: break-word;
        vertical-align: top;
    }

    .text-wrap {
        white-space: normal;
        word-break: break-word;
    }
</style>

<div class="container">
    <h3 class="mb-4">Data Rapat Pengurus</h3>

    <a href="{{ route('rapat_pengurus.create') }}" class="btn mb-3" style="background-color: #28a745; color: white;">+ Tambah Rapat</a>

    <div class="table-responsive">
        <table class="table table-bordered table-hover" style="width: 100%;">
            <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                <tr>
                    <th style="width: 3%;">No</th>
                    <th style="width: 12%;">Tanggal</th>
                    <th style="width: 10%;">Tempat</th>
                    <th style="width: 8%;">Jenis</th>
                    <th style="width: 5%;">Jumlah</th>
                    <th style="width: 5%;">Hadir</th>
                    <th style="width: 10%;">Pimpinan</th>
                    <th style="width: 18%;">Acara</th>
                    <th style="width: 18%;">Keputusan</th>
                    <th style="width: 17%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rapats as $index => $rapat)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $rapat->tanggal }}</td>
                    <td>{{ $rapat->tempat_rapat }}</td>
                    <td>{{ $rapat->jenis_rapat }}</td>
                    <td>{{ $rapat->jumlah }}</td>
                    <td>{{ $rapat->jumlah_pengurus_hadir }}</td>
                    <td>{{ $rapat->pimpinan_rapat }}</td>
                    <td class="text-wrap">{{ $rapat->acara_rapat }}</td>
                    <td class="text-wrap">{{ $rapat->keputusan }}</td>
                    <td>
                        <a href="{{ route('rapat_pengurus.edit', $rapat->id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-danger btn-delete"
                            data-id="{{ $rapat->id }}" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                        <form id="delete-form-{{ $rapat->id }}"
                              action="{{ route('rapat_pengurus.destroy', $rapat->id) }}"
                              method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center">Belum ada data rapat pengurus.</td>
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

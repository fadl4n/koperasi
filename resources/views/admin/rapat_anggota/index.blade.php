@extends('admin.layout.app')

@section('title', 'Data Rapat Anggota')

@section('content')
<div class="container">
    <h3 class="mb-4">Data Rapat Anggota</h3>

    <a href="{{ route('rapat_anggota.create') }}" class="btn mb-3" style="background-color: #28a745; color: white;">
        + Tambah Rapat
    </a>

    <div class="table-responsive">
        <table class="table table-bordered table-hover w-100" style="table-layout: fixed;">
            <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                <tr>
                    <th class="text-start align-top" style="width: 3%;">No</th>
                    <th class="text-start align-top" style="width: 13%;">Tanggal</th>
                    <th class="text-start align-top" style="width: 9%;">Tempat</th>
                    <th class="text-start align-top" style="width: 7%;">Jenis</th>
                    <th class="text-start align-top" style="width: 7%;">Jumlah</th>
                    <th class="text-start align-top" style="width: 7%;">Hadir</th>
                    <th class="text-start align-top" style="width: 10%;">Pimpinan</th>
                    <th class="text-start align-top" style="width: 18%;">Acara</th>
                    <th class="text-start align-top" style="width: 18%;">Keputusan</th>
                    <th class="text-start align-top" style="width: 10%;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rapats as $index => $rapat)
                <tr>
                    <td class="text-start align-top">{{ $index + 1 }}</td>
                    <td class="text-start align-top">{{ $rapat->tanggal }}</td>
                    <td class="text-start align-top">{{ $rapat->tempat_rapat }}</td>
                    <td class="text-start align-top">{{ $rapat->jenis_rapat }}</td>
                    <td class="text-start align-top">{{ $rapat->jumlah_anggota }}</td>
                    <td class="text-start align-top">{{ $rapat->jumlah_anggota_hadir }}</td>
                    <td class="text-start align-top">{{ $rapat->pimpinan_rapat }}</td>
                    <td class="text-start align-top" style="white-space: normal; word-break: break-word;">{{ $rapat->acara_rapat }}</td>
                    <td class="text-start align-top" style="white-space: normal; word-break: break-word;">{{ $rapat->keputusan }}</td>
                    <td class="text-start align-top">
                        <a href="{{ route('rapat_anggota.edit', $rapat->id) }}" class="btn btn-sm btn-warning" title="Edit">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $rapat->id }}" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                        <form id="delete-form-{{ $rapat->id }}" action="{{ route('rapat_anggota.destroy', $rapat->id) }}" method="POST" style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" class="text-center">Belum ada data rapat anggota.</td>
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

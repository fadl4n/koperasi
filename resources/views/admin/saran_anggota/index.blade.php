    @extends('admin.layout.app')

    @section('title', 'Data Saran Anggota')

    @section('content')
        <div class="container">
            <h3 class="mb-4">Data Saran Anggota</h3>

            <a href="{{ route('saran_anggota.create') }}" class="btn mb-3" style="background-color: #28a745; color: white;">+
                Tambah Saran</a>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Pekerjaan</th>
                            <th>Saran</th>
                            <th>Status</th>
                            <th>Tanggapan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
    @forelse($sarans as $index => $saran)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td>{{ $saran->tanggal }}</td>
            <td>{{ $saran->anggota->nama ?? '-' }}</td>
            <td>{{ $saran->anggota->alamat ?? '-' }}</td>
            <td>{{ $saran->anggota->mata_pencaharian ?? '-' }}</td>

            <td style="max-width: 200px; white-space: normal; word-wrap: break-word;" title="{{ $saran->saran }}">
                {{ $saran->saran }}
            </td>

            <td>
                @if ($saran->status == 0)
                    <span class="badge bg-primary">Diproses</span>
                @elseif($saran->status == 1)
                    <span class="badge bg-success">Diterima</span>
                @else
                    <span class="badge bg-danger">Ditolak</span>
                @endif
            </td>

            <td style="max-width: 100px; white-space: normal; word-wrap: break-word;" title="{{ $saran->tanggapan }}">
                {{ $saran->tanggapan ?? '-' }}
            </td>

            <td>
                <a href="{{ route('saran_anggota.edit', $saran->id) }}" class="btn btn-sm btn-warning" title="Edit">
                    <i class="bi bi-pencil-square"></i>
                </a>
                <button type="button" class="btn btn-sm btn-danger btn-delete" data-id="{{ $saran->id }}" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
                <form id="delete-form-{{ $saran->id }}" action="{{ route('saran_anggota.destroy', $saran->id) }}" method="POST" style="display: none;">
                    @csrf
                    @method('DELETE')
                </form>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9" class="text-center">Belum ada data saran anggota.</td>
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
            document.addEventListener('DOMContentLoaded', function() {
                // Konfirmasi hapus
                document.body.addEventListener('click', function(e) {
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

                // Alert sukses
                @if (session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: '{{ session('success') }}',
                        showConfirmButton: false,
                        timer: 2000
                    });
                @endif
            });
        </script>
    @endsection

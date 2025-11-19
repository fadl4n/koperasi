@extends('admin.layout.app')

@section('title', 'Data Pengeluaran Pinjaman')

@section('content')
    <div class="container">
        <h3 class="mb-4">Data Pengeluaran Pinjaman</h3>

        {{-- PESAN ERROR VALIDASI --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

         {{-- Tombol Tambah + Search --}}
    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('pengeluaran_pinjaman.create') }}" class="btn" style="background-color: #28a745; color: white;">
            + Tambah Pengeluaran
        </a>

        <form action="{{ route('pengeluaran_pinjaman.index') }}" method="GET" class="d-flex">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control me-2"
                   placeholder="Cari nama anggota...">
            <button type="submit" class="btn btn-success">Cari</button>
        </form>
    </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Jumlah</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pengeluarans as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $item->tanggal }}</td>
                            <td>{{ $item->anggota->nama ?? '-' }}</td>
                            <td>{{ $item->alamat }}</td>
                            <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('pengeluaran_pinjaman.edit', $item->id) }}"
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                {{-- Tombol hapus dengan class dan data-id yang konsisten --}}
                                <button type="button"
                                        class="btn btn-sm btn-danger btn-delete"
                                        data-id="{{ $item->id }}"
                                        title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>

                                {{-- Form hapus dengan ID yang sesuai --}}
                                <form id="delete-form-{{ $item->id }}"
                                      action="{{ route('pengeluaran_pinjaman.destroy', $item->id) }}"
                                      method="POST"
                                      style="display: none;">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data pengeluaran pinjaman.</td>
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
                const btn = e.target.closest('.btn-delete');
                if (btn) {
                    const id = btn.dataset.id;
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

@extends('admin.layout.app')

@section('title', 'Data Simpanan')

@section('content')
    <div class="container">
        <h3 class="mb-4">Data Simpanan</h3>


        {{-- Tombol Tambah + Search --}}
        <div class="d-flex justify-content-between mb-3">
            <a href="{{ route('simpanan.create') }}" class="btn" style="background-color: #28a745; color: white;">
                + Tambah Simpanan
            </a>

            <form action="{{ route('simpanan.index') }}" method="GET" class="d-flex">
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
                        <th>Nama Anggota</th>
                        <th>Jumlah</th>
                        <th>Jenis</th>
                        <th>Bukti Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($simpanans as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse($data->tanggal)->format('d M Y') }}</td>
                            <td>{{ $data->anggota->nama ?? '-' }}</td>
                            <td>Rp {{ number_format($data->jumlah) }}</td>
                            <td>
                                @if ($data->status == 0)
                                    <span class="badge bg-success">Wajib</span>
                                @elseif($data->status == 1)
                                    <span class="badge bg-danger">Pokok</span>
                                @elseif($data->status == 2)
                                    <span class="badge bg-primary">Sukarela</span>
                                @endif

                            </td>
                             <td>
                                @if ($data->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $data->bukti_pembayaran) }}" target="_blank"
                                        class="btn btn-sm btn-info">
                                        Lihat Bukti
                                    </a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('simpanan.edit', $data->id) }}" class="btn btn-sm btn-warning"><i
                                        class="bi bi-pencil-square"></i></a>
                                <button class="btn btn-sm btn-danger btn-delete" data-id="{{ $data->id }}"><i
                                        class="bi bi-trash"></i></button>
                                <form id="delete-form-{{ $data->id }}"
                                    action="{{ route('simpanan.destroy', $data->id) }}" method="POST"
                                    style="display: none;">
                                    @csrf @method('DELETE')
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">Tidak ada data</td>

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
        document.body.addEventListener('click', function(e) {
            if (e.target.closest('.btn-delete')) {
                const id = e.target.closest('.btn-delete').dataset.id;
                Swal.fire({
                    title: 'Yakin ingin menghapus?',
                    text: 'Data tidak bisa dikembalikan',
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
    </script>
@endsection

@extends('admin.layout.app')

@section('title', 'Data Pemasukan Pinjaman')

@section('content')
    <div class="container">
        <h3 class="mb-4">Data Pemasukan Pinjaman</h3>


        Tambah Pemasukan</a>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Anggota</th>
                        <th>Angsuran Pokok</th>
                        <th>Bunga</th>
                        <th>Jumlah</th>
                        <th>Sisa</th> {{-- Tambah ini --}}
                        <th>Status</th> {{-- Tambah ini --}}
                        <th>Bukti </th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pemasukans as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $data->tanggal }}</td>
                            <td>{{ $data->anggota->nama ?? '-' }}</td>
                            <td>Rp {{ number_format(ceil($data->angsuran_pokok)) }}</td>
                            <td>Rp {{ number_format(ceil($data->bunga)) }}</td>
                            <td>Rp {{ number_format($data->jumlah) }}</td>
                           <td>{{ number_format($data->sisa_pembayaran) }}</td>




                            <td>
                                @if ($data->status == 1)
                                    <span class="badge bg-success">Sudah Bayar</span>
                                @else
                                    <span class="badge bg-secondary">Belum Bayar</span>
                                @endif
                            </td>
                            {{-- Kolom Bukti Pembayaran --}}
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
                                <a href="{{ route('pemasukan_pinjaman.edit', $data->id) }}"
                                    class="btn btn-sm btn-warning"><i class="bi bi-pencil-square"></i></a>
                                <button class="btn btn-sm btn-danger btn-delete" data-id="{{ $data->id }}"><i
                                        class="bi bi-trash"></i></button>
                                <form id="delete-form-{{ $data->id }}"
                                    action="{{ route('pemasukan_pinjaman.destroy', $data->id) }}" method="POST"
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

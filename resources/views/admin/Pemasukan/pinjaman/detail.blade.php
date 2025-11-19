@extends('admin.layout.app')

@section('title', 'Data Pemasukan Pinjaman')

@section('content')
    <div class="container">
        <h3 class="mb-4">Data Pemasukan Pinjaman @if($namaAnggota)
         {{ $namaAnggota }}
    @endif</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Angsuran Pokok</th>
                        <th>Bunga</th>
                        <th>Jumlah</th>
                        <th>Jumlah Dibayar</th>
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
                            <td>Rp {{ number_format(ceil($data->angsuran_awal)) }}</td>
                            <td>Rp {{ number_format(ceil($data->bunga_awal)) }}</td>
                            <td>Rp {{ number_format($data->jumlah) }}</td>
                            <td>
                                @if ($data->status == 1)
                                    Rp {{ number_format(ceil($data->angsuran_pokok) + ceil($data->bunga)) }}
                                @else
                                    Rp 0
                                @endif
                            </td>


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
                                @if ($data->jumlah > 0)
                                    <a href="{{ route('pemasukan_pinjaman.edit', $data->id) }}"
                                        class="btn btn-sm btn-success">
                                        <i class="bi bi-plus-lg"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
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

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Kesalahan!',
                text: '{{ session('error') }}',
                showConfirmButton: true,
            });
        @endif
    </script>
@endsection


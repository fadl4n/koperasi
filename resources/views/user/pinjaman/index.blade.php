@extends('user.layouts.app')

@section('title', 'Daftar Pembayaran Pinjaman')

@section('content')
<div class="container">
    <h3 class="mb-4">Daftar Pembayaran Pinjaman</h3>

 @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <a href="{{ route('pinjaman-user.create') }}" class="btn btn-success mb-3">+ Tambah Pembayaran</a>

    <div class="table-responsive">
        <table class="table table-bordered">
           <thead class="custom-header">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Angsuran Pokok</th>
                    <th>Bunga</th>
                    <th>Jumlah</th>
                    <th>Total Bayar</th>

                    <th>Status</th>
                    <th>Bukti Pembayaran</th>
                                    {{-- <th>Sisa</th> --}}
                </tr>
            </thead>
            <tbody>
                @forelse ($pemasukans as $pemasukan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($pemasukan->tanggal)->format('d-m-Y') }}</td>
                        <td>Rp {{ number_format($pemasukan->angsuran_awal, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($pemasukan->bunga_awal, 0, ',', '.') }}</td>
                        <td>Rp {{ number_format($pemasukan->jumlah) }}</td>
                        <td>
                            @if ($pemasukan->status == 1)
                            Rp {{ number_format($pemasukan->angsuran_pokok + $pemasukan->bunga, 0, ',', '.') }}</td>
                              @else
                                    Rp 0
                                @endif
                        </td>
                        <td>
                            @if ($pemasukan->status == 1)
                                <span class="badge bg-success">Sudah Dibayar</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Dibayar</span>
                            @endif
                        </td>
                        <td>
                                @if ($pemasukan->bukti_pembayaran)
                                    <a href="{{ asset('storage/' . $pemasukan->bukti_pembayaran) }}" target="_blank"
                                        class="btn btn-sm btn-info">
                                        Lihat Bukti
                                    </a>
                                @else
                                    <em>Belum ada</em>
                                @endif
                            </td>
                            {{-- <td>Rp {{ number_format($pemasukan->sisa_pembayaran ) }}</td> --}}
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data pinjaman.</td>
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
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2500
        });
    @endif
</script>
@endsection

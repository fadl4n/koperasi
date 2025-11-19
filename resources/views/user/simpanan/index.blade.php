@extends('user.layouts.app')

@section('title', 'Data Simpanan Saya')

@section('content')
    <div class="container">
        <h3 class="mb-4">Data Simpanan Saya</h3>

        <a href="{{ route('simpanan-user.create') }}" class="btn mb-3" style="background-color: #28a745; color: white;">+
            Tambah Simpanan</a>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
               <thead class="custom-header">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Jumlah</th>
                        <th>Jenis</th>
                        <th>Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($simpanans as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $data->tanggal }}</td>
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
                                    Belum ada
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">Tidak ada data simpanan</td>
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


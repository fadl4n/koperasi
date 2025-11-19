@extends('user.layouts.app')

@section('title', 'Daftar Pengajuan')

@section('content')
<div class="container">
    <h3 class="mb-4">Daftar Pengajuan</h3>


    {{-- Alert Bootstrap untuk success --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <a href="{{ route('pengajuan.create') }}" class="btn btn-success mb-3">+ Tambah Pengajuan</a>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="custom-header">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Lama pinjaman</th>
                    <th>Alasan</th>
                    <th>Status</th>
                    <th>Tanggapan</th>
                    @if($pengajuans->whereNotIn('status', [1, 2])->count() > 0)
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuans as $pengajuan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal)->format('d-m-Y') }}</td>
                        <td>Rp {{ number_format($pengajuan->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $pengajuan->lama_pinjaman }}</td>
                        <td>{{ $pengajuan->alasan }}</td>
                        <td>
                            @if ($pengajuan->status == 0)
                                <span class="badge bg-warning text-dark">Pending</span>
                            @elseif ($pengajuan->status == 1)
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </td>
                        <td>{{ $pengajuan->tanggapan ?? '-' }}</td>

                        @if(!in_array($pengajuan->status, [1, 2]))
                            <td>
                                <a href="{{ route('pengajuan.edit', $pengajuan->id) }}" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <form action="{{ route('pengajuan.destroy', $pengajuan->id) }}" method="POST" class="d-inline" id="formHapus{{ $pengajuan->id }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-danger" onclick="konfirmasiHapus({{ $pengajuan->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $pengajuans->whereNotIn('status', [1, 2])->count() > 0 ? 6 : 5 }}" class="text-center">
                            Tidak ada data pengajuan.
                        </td>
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

    @if(session('error'))
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '{{ session('error') }}',
            showConfirmButton: true
        });
    @endif

    function konfirmasiHapus(id) {
        Swal.fire({
            title: 'Yakin hapus?',
            text: "Data yang dihapus tidak bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('formHapus' + id).submit();
            }
        });
    }
</script>
@endsection

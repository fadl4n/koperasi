@extends('admin.layout.app')

@section('title', 'Daftar Pengajuan Anggota')

@section('content')
<div class="container">
    <h3 class="mb-4">Daftar Pengajuan Anggota</h3>
    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

    <div class="table-responsive">
     <table class="table table-bordered table-hover">
            <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Lama pinjaman</th>
                    <th>alasan</th>
                    <th>Status</th>
                    <th>Tanggapan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengajuans as $pengajuan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pengajuan->anggota->nama ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($pengajuan->tanggal)->format('d-m-Y') }}</td>
                        <td>Rp {{ number_format($pengajuan->jumlah, 0, ',', '.') }}</td>
                         <td>{{ $pengajuan->lama_pinjaman }}</td>
                          <td>{{ $pengajuan->alasan ?? '-' }}</td>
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
                        <td>
                            <a href="{{ route('admin.pengajuan.edit', $pengajuan->id) }}" class="btn btn-sm btn-warning">
                                <i class="fas fa-edit"></i>
                            </a>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada data pengajuan.</td>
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

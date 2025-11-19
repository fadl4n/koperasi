    @extends('admin.layout.app')

    @section('title', 'Data Pemasukan Pinjaman')

    @section('content')
    <div class="container">
        <h3 class="mb-4">Data Pemasukan Pinjaman</h3>

        <div class="mb-3 d-flex justify-content-end">
    <form action="{{ route('pemasukan_pinjaman.index') }}" method="GET" class="d-flex align-items-center">
        <input type="text" name="search" value="{{ request('search') }}"
               class="form-control me-2"
               style="width: 250px;"
               placeholder="Cari nama anggota...">
        <button type="submit" class="btn btn-success me-2">Cari</button>

    </form>
</div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Anggota</th>
                        <th>Jumlah Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anggotaList as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') }}</td> {{-- ✅ tampilkan tanggal --}}
                            <td>{{ $item['anggota']->nama }}</td>
                            <td>Rp {{ number_format($item['jumlah_pengeluaran'], 0, ',', '.') }}</td>
                            <td>
                                @if($item['all_lunas'])
                                    <span class="badge bg-success">Semua Lunas</span>
                                @else
                                    <span class="badge bg-warning text-dark">Belum Lunas</span>
                                @endif
                            </td>
                            <td>
<a href="{{ route('pemasukan_pinjaman.detail', ['anggotaId' => $item['anggota']->id, 'pengeluaranId' => $item['id_pengeluaran']]) }}" class="btn btn-sm btn-primary">

    <i class="fas fa-eye"></i>
</a>




                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endsection

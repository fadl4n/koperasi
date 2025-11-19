@extends('admin.layout.app')

@section('title', 'Data Pemasukan')

@section('content')
<div class="container">
    <h3 class="mb-4">Data Pemasukan</h3>

    <div class="mb-3 d-flex justify-content-end">
        <form action="{{ route('pemasukan.index') }}" method="GET" class="d-flex align-items-center">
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
                    <th>Tipe</th>
                    <th>Jumlah Total</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($anggotaList as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($item['tanggal'])->format('d-m-Y') }}</td>
                        <td>{{ $item['anggota']->nama }}</td>
                        <td>{{ $item['tipe'] }}</td>
                        <td>Rp {{ number_format($item['jumlah_pengeluaran'], 0, ',', '.') }}</td>
                        <td>
                            @if($item['all_lunas'])
                                <span class="badge bg-success">Semua Lunas</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Lunas</span>
                            @endif
                        </td>
                       <td>
    @if($item['tipe'] === 'Pinjaman')
        <a href="{{ route('pemasukan_pinjaman.detail', ['anggotaId' => $item['anggota']->id, 'pengeluaranId' => $item['id_pengeluaran']]) }}"
           class="btn btn-sm btn-primary">
            <i class="fas fa-eye"></i>
        </a>
    @elseif($item['tipe'] === 'P3KUM')
 <a href="{{ route('pemasukan_p3kum.detail', ['anggotaId' => $item['anggota']->id, 'pengeluaranId' => $item['id_pengeluaran']]) }}"
           class="btn btn-sm btn-primary">
            <i class="fas fa-eye"></i>
        </a>
    @elseif($item['tipe'] === 'Bansos')
        <a href="{{ route('pemasukan_bansos.detail', ['anggotaId' => $item['anggota']->id, 'pengeluaranId' => $item['id_pengeluaran']]) }}"
           class="btn btn-sm btn-primary">
            <i class="fas fa-eye"></i>
        </a>
    @endif
</td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">Data tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

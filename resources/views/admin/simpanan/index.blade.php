@extends('admin.layout.app')

@section('title', 'Rekap Simpanan Anggota')

@section('content')
<div class="container">
    <h3 class="mb-4">Rekap Simpanan Anggota</h3>

{{-- Search --}}
{{-- Search --}}
<div class="d-flex justify-content-between align-items-center mb-3">
    <a href="{{ route('simpanan.create') }}" class="btn btn-success">
        + Tambah Simpanan
    </a>

    <form action="{{ route('simpanan.index') }}" method="GET" class="d-flex" style="max-width: 300px;">
        <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            class="form-control form-control-sm me-2"
            placeholder="Cari nama anggota...">

        <button type="submit" class="btn btn-success btn-sm">
            Cari
        </button>
    </form>
</div>



    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead style="background-color: #a8d5ba; color: #1b3e2b;">
                <tr>
                    <th>No</th>
                    <th>Nama Anggota</th>
                    <th>Total Simpanan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($rekap as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $data->anggota->nama ?? '-' }}</td>
                        <td>Rp {{ number_format($data->total_simpanan) }}</td>
                        <td>
                            <a href="{{ route('simpanan.detail', $data->anggota->id) }}"
                               class="btn btn-sm btn-info">
                                  <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

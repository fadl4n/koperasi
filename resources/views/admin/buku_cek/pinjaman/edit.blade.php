@extends('admin.layout.app')

@section('title', 'Edit Transaksi Manual')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Transaksi Manual</h3>

    <form action="{{ route('buku_pengecekan_pinjaman.update', $manual->id) }}" method="POST" class="card p-4">
        @csrf
        @method('PUT')
        <input type="hidden" name="tipe" value="{{ $manual->tipe ?? 0 }}">

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" required
                   value="{{ old('tanggal', $manual->tanggal) }}">
        </div>

        <div class="mb-3">
            <label for="id_anggota" class="form-label">Nama Anggota (Opsional)</label>
            <select name="id_anggota" id="id_anggota" class="form-select">
                <option value="">-- Pilih Anggota --</option>
                @foreach($anggotas as $anggota)
                    <option value="{{ $anggota->id }}" {{ old('id_anggota', $manual->id_anggota) == $anggota->id ? 'selected' : '' }}>
                        {{ $anggota->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <input type="text" name="keterangan" id="keterangan" class="form-control" required
                   value="{{ old('keterangan', $manual->keterangan) }}">
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="pemasukan" class="form-label">Pemasukan</label>
                <input type="number" name="pemasukan" id="pemasukan" class="form-control"
                       value="{{ old('pemasukan', $manual->pemasukan) }}">
            </div>
            <div class="col-md-6 mb-3">
                <label for="pengeluaran" class="form-label">Pengeluaran</label>
                <input type="number" name="pengeluaran" id="pengeluaran" class="form-control"
                       value="{{ old('pengeluaran', $manual->pengeluaran) }}">
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <a href="{{ route('buku_pengecekan_pinjaman.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-success">Perbarui</button>
        </div>
    </form>
</div>
@endsection

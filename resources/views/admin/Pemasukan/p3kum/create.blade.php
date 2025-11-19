@extends('admin.layout.app')

@section('title', 'Tambah Pemasukan Pinjaman')

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Pemasukan Pinjaman</h3>

    <form action="{{ route('pemasukan_p3kum.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
        </div>

        <div class="mb-3">
            <label for="id_anggota" class="form-label">Nama Anggota</label>
            <select name="id_anggota" class="form-select" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach ($anggotas as $anggota)
                    <option value="{{ $anggota->id }}">{{ $anggota->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="angsuran_pokok" class="form-label">Angsuran Pokok</label>
            <input type="number" name="angsuran_pokok" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="bunga" class="form-label">Bunga</label>
            <input type="number" name="bunga" class="form-control" required>
        </div>

      

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('pemasukan_p3kum.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

@extends('admin.layout.app')

@section('title', 'Tambah Rapat Anggota')

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Rapat Anggota</h3>

    <form action="{{ route('rapat_anggota.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>
       <div class="mb-3">
            <label for="tempat_rapat" class="form-label">Tempat Rapat</label>
            <textarea name="tempat_rapat" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Jenis Rapat</label>
            <input type="text" name="jenis_rapat" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jumlah Anggota</label>
            <input type="number" class="form-control" value="{{ $jumlahAnggota }}" disabled>
        </div>
        <div class="mb-3">
            <label>Jumlah Anggota Hadir</label>
            <input type="number" name="jumlah_anggota_hadir" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Pimpinan Rapat</label>
            <input type="text" name="pimpinan_rapat" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Acara Rapat</label>
            <textarea name="acara_rapat" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Keputusan</label>
            <textarea name="keputusan" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('rapat_anggota.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

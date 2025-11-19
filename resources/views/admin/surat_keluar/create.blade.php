@extends('admin.layout.app')

@section('title', 'Tambah Surat Keluar')

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Surat Keluar</h3>

    <form action="{{ route('surat_keluar.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Penerima</label>
            <input type="text" name="penerima" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Ringkasan Isi</label>
            <textarea name="ringkasan_isi" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control" rows="2"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('surat_keluar.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

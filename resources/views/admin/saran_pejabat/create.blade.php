@extends('admin.layout.app')

@section('title', 'Tambah Saran Pejabat')

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Saran Pejabat</h3>

    <form action="{{ route('saran_pejabat.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Saran</label>
            <textarea name="saran" class="form-control" required></textarea>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('saran_pejabat.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

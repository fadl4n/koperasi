@extends('admin.layout.app')

@section('title', 'Tambah Surat Masuk')

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Surat Masuk</h3>

    <form action="{{ route('surat_masuk.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="pengirim" class="form-label">Pengirim</label>
            <input type="text" class="form-control" name="pengirim" id="pengirim" required>
        </div>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" class="form-control" name="tanggal" id="tanggal" required>
        </div>

        <div class="mb-3">
            <label for="ringkasan_isi" class="form-label">Ringkasan Isi</label>
            <textarea class="form-control" name="ringkasan_isi" id="ringkasan_isi" rows="4" required></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('surat_masuk.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

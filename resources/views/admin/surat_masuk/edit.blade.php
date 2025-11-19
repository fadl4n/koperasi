@extends('admin.layout.app')

@section('title', 'Edit Surat Masuk')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Surat Masuk</h3>

    <form action="{{ route('surat_masuk.update', $surat_masuk->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="pengirim" class="form-label">Pengirim</label>
            <input type="text" class="form-control" name="pengirim" id="pengirim" value="{{ $surat_masuk->pengirim }}" required>
        </div>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" class="form-control" name="tanggal" id="tanggal" value="{{ $surat_masuk->tanggal }}" required>
        </div>

        <div class="mb-3">
            <label for="ringkasan_isi" class="form-label">Ringkasan Isi</label>
            <textarea class="form-control" name="ringkasan_isi" id="ringkasan_isi" rows="4" required>{{ $surat_masuk->ringkasan_isi }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('surat_masuk.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

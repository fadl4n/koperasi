@extends('admin.layout.app')

@section('title', 'Edit Surat Keluar')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Surat Keluar</h3>

    <form action="{{ route('surat_keluar.update', $surat->id) }}" method="POST">
        @csrf
        @method('PUT')
         <div class="mb-3">
            <label>Penerima</label>
            <input type="text" name="penerima" class="form-control" value="{{ $surat->penerima }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ $surat->alamat }}" required>
        </div>

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $surat->tanggal }}" required>
        </div>

        <div class="mb-3">
            <label>Ringkasan Isi</label>
            <textarea name="ringkasan_isi" class="form-control" rows="3" required>{{ $surat->ringkasan_isi }}</textarea>
        </div>

        <div class="mb-3">
            <label>Catatan</label>
            <textarea name="catatan" class="form-control" rows="2">{{ $surat->catatan }}</textarea>
        </div>



        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('surat_keluar.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

@extends('admin.layout.app')

@section('title', 'Edit Saran Pejabat')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Saran Pejabat</h3>

    <form action="{{ route('saran_pejabat.update', $saran->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $saran->tanggal }}" required>
        </div>
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ $saran->nama }}" required>
        </div>
        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" value="{{ $saran->jabatan }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required>{{ $saran->alamat }}</textarea>
        </div>
        <div class="mb-3">
            <label>Saran</label>
            <textarea name="saran" class="form-control" required>{{ $saran->saran }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('saran_pejabat.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

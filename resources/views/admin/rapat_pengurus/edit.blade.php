@extends('admin.layout.app')

@section('title', 'Edit Rapat Pengurus')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Rapat Pengurus</h3>

    <form action="{{ route('rapat_pengurus.update', $rapat->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $rapat->tanggal) }}" required>
        </div>

        <div class="mb-3">
            <label>Tempat Rapat</label>
            <input type="text" name="tempat_rapat" class="form-control" value="{{ old('tempat_rapat', $rapat->tempat_rapat) }}" required>
        </div>

        <div class="mb-3">
            <label>Jenis Rapat</label>
            <input type="text" name="jenis_rapat" class="form-control" value="{{ old('jenis_rapat', $rapat->jenis_rapat) }}" required>
        </div>

        <div class="mb-3">
            <label>Jumlah Pengurus Aktif</label>
            <input type="number" class="form-control" value="{{ $jumlah_pengurus }}" readonly>
        </div>

        <div class="mb-3">
            <label>Jumlah Pengurus Hadir</label>
            <input type="number" name="jumlah_pengurus_hadir" class="form-control" value="{{ old('jumlah_pengurus_hadir', $rapat->jumlah_pengurus_hadir) }}" required>
            @error('jumlah_pengurus_hadir')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label>Pimpinan Rapat</label>
            <input type="text" name="pimpinan_rapat" class="form-control" value="{{ old('pimpinan_rapat', $rapat->pimpinan_rapat) }}" required>
        </div>

        <div class="mb-3">
            <label>Acara Rapat</label>
            <textarea name="acara_rapat" class="form-control" required>{{ old('acara_rapat', $rapat->acara_rapat) }}</textarea>
        </div>

        <div class="mb-3">
            <label>Keputusan</label>
            <textarea name="keputusan" class="form-control" required>{{ old('keputusan', $rapat->keputusan) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('rapat_pengurus.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

@extends('user.layouts.app')

@section('title', 'Edit Pengajuan')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Pengajuan</h3>

    <form action="{{ route('pengajuan.update', $pengajuan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah Pengajuan</label>
            <input type="number" name="jumlah" id="jumlah" class="form-control"
                   value="{{ old('jumlah', $pengajuan->jumlah) }}" required>
        </div>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control"
                   value="{{ old('tanggal', $pengajuan->tanggal) }}" required>
        </div>
        <div class="mb-3">
            <label for="lama_pinjaman" class="form-label">Lama Pinjamana</label>
            <input type="number" name="lama_pinjaman" id="lama_pinjaman" class="form-control"
                   value="{{ old('lama_pinjaman', $pengajuan->lama_pinjaman) }}" required>
        </div>
        <div class="form-group mb-3">
            <label>Alasan</label>
            <textarea name="alasan" class="form-control" rows="4" required>{{ $pengajuan->alasan }}</textarea>
        </div>

        {{-- Hidden untuk mempertahankan status & tanggapan lama --}}
        <input type="hidden" name="status" value="{{ $pengajuan->status }}">
        <input type="hidden" name="tanggapan" value="{{ $pengajuan->tanggapan }}">

        <button type="submit" class="btn btn-primary">Perbarui</button>
        <a href="{{ route('pengajuan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

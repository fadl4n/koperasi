@extends('admin.layout.app')

@section('title', 'Edit Pengajuan')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Pengajuan</h4>

    <form action="{{ route('admin.pengajuan.update', $pengajuan->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="0" {{ $pengajuan->status == 0 ? 'selected' : '' }}>Pending</option>
                <option value="1" {{ $pengajuan->status == 1 ? 'selected' : '' }}>Disetujui</option>
                <option value="2" {{ $pengajuan->status == 2 ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Tanggapan</label>
            <textarea name="tanggapan" class="form-control" rows="3">{{ old('tanggapan', $pengajuan->tanggapan) }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('admin.pengajuan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

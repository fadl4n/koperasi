@extends('admin.layout.app')

@section('title', 'Edit Saran Anggota')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Saran</h4>
    <form action="{{ route('saran_anggota.update', $saran_anggota->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $saran_anggota->tanggal }}" required>
        </div>
        <div class="mb-3">
            <label>Nama</label>
<select name="id_anggota" class="form-control">
    @foreach($anggotas as $anggota)
        <option value="{{ $anggota->id }}"
            {{ (old('id_anggota') == $anggota->id) || (!old('id_anggota') && $saran_anggota->id_anggota == $anggota->id) ? 'selected' : '' }}>
            {{ $anggota->nama }}
        </option>
    @endforeach
</select>

        </div>

        <div class="mb-3">
            <label>Saran</label>
            <textarea name="saran" class="form-control" required>{{ $saran_anggota->saran }}</textarea>
        </div>
        <div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" id="status" class="form-control">
        <option value="0" {{ old('status', $saranAnggota->status ?? 0) == 0 ? 'selected' : '' }}>Diproses</option>
        <option value="1" {{ old('status', $saranAnggota->status ?? 0) == 1 ? 'selected' : '' }}>Diterima</option>
        <option value="2" {{ old('status', $saranAnggota->status ?? 0) == 2 ? 'selected' : '' }}>Ditolak</option>
    </select>
</div>

        <div class="mb-3">
            <label>Tanggapan</label>
            <textarea name="tanggapan" class="form-control">{{ $saran_anggota->tanggapan }}</textarea>
        </div>
        <button class="btn btn-success">Update</button>
        <a href="{{ route('saran_anggota.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

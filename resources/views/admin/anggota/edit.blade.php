@extends('admin.layout.app')

@section('title', 'Edit Anggota')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Anggota</h3>

    <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" value="{{ $anggota->nama }}" class="form-control" required>
        </div>
   <div class="mb-3">
    <label class="form-label">Email</label>
    <input type="text" name="email" value="{{ old('email', $anggota->email) }}" class="form-control" required>

    @error('email')
        <div class="text-danger mt-1">{{ $message }}</div>
    @enderror
</div>


        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" required>{{ $anggota->alamat }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Umur</label>
            <input type="number" name="umur" value="{{ $anggota->umur }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" value="Laki-laki" {{ $anggota->jenis_kelamin == 'Laki-laki' ? 'checked' : '' }}>
                <label class="form-check-label">Laki-laki</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" value="Perempuan" {{ $anggota->jenis_kelamin == 'Perempuan' ? 'checked' : '' }}>
                <label class="form-check-label">Perempuan</label>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" value="{{ $anggota->tanggal_masuk }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Mata Pencaharian</label>
            <input type="text" name="mata_pencaharian" value="{{ $anggota->mata_pencaharian }}" class="form-control" required>
        </div>
        <div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control">
        <option value="0" {{ old('status', $anggota->status ?? 0) == 0 ? 'selected' : '' }}>Aktif</option>
        <option value="1" {{ old('status', $anggota->status ?? 0) == 1 ? 'selected' : '' }}>Tidak Aktif</option>
    </select>
</div>

        <div class="mb-3">
            <label class="form-label">Tanggal Berhenti</label>
            <input type="date" name="tanggal_berhenti" value="{{ $anggota->tanggal_berhenti }}" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Alasan</label>
            <textarea name="sebab" class="form-control">{{ $anggota->sebab }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

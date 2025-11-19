@extends('admin.layout.app')

@section('title', 'Tambah Anggota')

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Anggota</h3>

    <form action="{{ route('anggota.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="nama" class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
      <div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input type="text" name="email" class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email') }}" required>

    @error('email')
        <div class="invalid-feedback">
            {{ $message }}
        </div>
    @enderror
</div>

        <div class="mb-3">
            <label for="alamat" class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>

        <div class="mb-3">
            <label for="umur" class="form-label">Umur</label>
            <input type="number" name="umur" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jenis Kelamin</label><br>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" value="Laki-laki" required>
                <label class="form-check-label">Laki-laki</label>
            </div>
            <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="jenis_kelamin" value="Perempuan">
                <label class="form-check-label">Perempuan</label>
            </div>
        </div>

        <div class="mb-3">
            <label for="tanggal_masuk" class="form-label">Tanggal Masuk</label>
            <input type="date" name="tanggal_masuk" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="mata_pencaharian" class="form-label">Mata Pencaharian</label>
            <input type="text" name="mata_pencaharian" class="form-control" required>
        </div>
        <div class="mb-3">
    <label>Status</label>
    <select name="status" class="form-control">
        <option value="0" {{ old('status', $anggota->status ?? 0) == 0 ? 'selected' : '' }}>Aktif</option>
        <option value="1" {{ old('status', $anggota->status ?? 0) == 1 ? 'selected' : '' }}>Tidak Aktif</option>
    </select>
</div>

        <div class="mb-3">
            <label for="tanggal_berhenti" class="form-label">Tanggal Berhenti</label>
            <input type="date" name="tanggal_berhenti" class="form-control">
        </div>

        <div class="mb-3">
            <label for="sebab" class="form-label">Alasan</label>
            <textarea name="sebab" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('anggota.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

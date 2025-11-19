@extends('admin.layout.app')

@section('title', 'Edit Pengurus')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Pengurus</h3>

    <form action="{{ route('pengurus.update', $pengurus) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" value="{{ old('nama', $pengurus->nama) }}" required>
        </div>
        <div class="mb-3">
            <label>Umur</label>
            <input type="number" name="umur" class="form-control" value="{{ old('umur', $pengurus->umur) }}" required>
        </div>
        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="Laki-laki" {{ old('jenis_kelamin', $pengurus->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ old('jenis_kelamin', $pengurus->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Pekerjaan</label>
            <input type="text" name="pekerjaan" class="form-control" value="{{ old('pekerjaan', $pengurus->pekerjaan) }}" required>
        </div>
       <div class="mb-3">
    <label>Alamat</label>
    <textarea name="tempat_tinggal" class="form-control" required>{{ old('tempat_tinggal', $pengurus->tempat_tinggal) }}</textarea>
</div>

        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $pengurus->jabatan) }}" required>
        </div>
        <div class="mb-3">
            <label>Tanggal Dipilih</label>
            <input type="date" name="tanggal_dipilih" class="form-control" value="{{ old('tanggal_dipilih', $pengurus->tanggal_dipilih) }}" required>
        </div>
          <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="1" {{ old('status', $pengurus->status) == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ old('status', $pengurus->status) == 0 ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal Berhenti</label>
            <input type="date" name="tanggal_berhenti" class="form-control" value="{{ old('tanggal_berhenti', $pengurus->tanggal_berhenti) }}">
        </div>
        <div class="mb-3">
            <label>Alasan</label>
            <textarea name="sebab" class="form-control">{{ old('sebab', $pengurus->sebab) }}</textarea>
        </div>


        <button class="btn btn-success" type="submit">Update</button>
        <a href="{{ route('pengurus.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

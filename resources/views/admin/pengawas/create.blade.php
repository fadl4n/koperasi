@extends('admin.layout.app')

@section('title', 'Tambah Pengawas')

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Data Pengawas</h3>

    <form action="{{ route('pengawas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Umur</label>
            <input type="number" name="umur" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="">-- Pilih --</option>
                <option value="Laki-laki">Laki-laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Pekerjaan</label>
            <input type="text" name="pekerjaan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label for="tempat_tinggal" class="form-label">Alamat</label>
            <textarea name="tempat_tinggal" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tanggal Dipilih</label>
            <input type="date" name="tanggal_dipilih" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="1">Aktif</option>
                <option value="0">Tidak Aktif</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal Berhenti</label>
            <input type="date" name="tanggal_berhenti" class="form-control">
        </div>
   <div class="mb-3">
            <label for="sebab" class="form-label">Alasan</label>
            <textarea name="sebab" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('pengawas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

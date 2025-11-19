@extends('admin.layout.app')

@section('title', 'Edit Pengawas')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Data Pengawas</h3>

    <form action="{{ route('pengawas.update', $pengawas->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama" value="{{ $pengawas->nama }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Umur</label>
            <input type="number" name="umur" value="{{ $pengawas->umur }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Jenis Kelamin</label>
            <select name="jenis_kelamin" class="form-control" required>
                <option value="Laki-laki" {{ $pengawas->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ $pengawas->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Pekerjaan</label>
            <input type="text" name="pekerjaan" value="{{ $pengawas->pekerjaan }}" class="form-control" required>
        </div>
      <div class="mb-3">
    <label>Alamat</label>
    <textarea name="tempat_tinggal" class="form-control" required>{{ old('tempat_tinggal', $pengawas->tempat_tinggal) }}</textarea>
</div>

        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" value="{{ $pengawas->jabatan }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Tanggal Dipilih</label>
            <input type="date" name="tanggal_dipilih" value="{{ $pengawas->tanggal_dipilih }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="1" {{ $pengawas->status == 1 ? 'selected' : '' }}>Aktif</option>
                <option value="0" {{ $pengawas->status == 0 ? 'selected' : '' }}>Tidak Aktif</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Tanggal Berhenti</label>
            <input type="date" name="tanggal_berhenti" value="{{ $pengawas->tanggal_berhenti }}" class="form-control">
        </div>
        <div class="mb-3">
            <label>Alasan</label>
           <textarea name="sebab" value="{{ $pengawas->sebab }}" class="form-control"> </textarea>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('pengawas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

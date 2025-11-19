@extends('admin.layout.app')

@section('title', 'Tambah Saran Anggota')

@section('content')
<div class="container">
    <h4 class="mb-4">Tambah Saran</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('saran_anggota.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="id_anggota">Pilih Anggota</label>
            <select name="id_anggota" class="form-control" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach ($anggotas as $anggota)
                    <option value="{{ $anggota->id }}">
                        {{ $anggota->nama }} - {{ $anggota->alamat }} - {{ $anggota->pekerjaan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="saran">Saran</label>
            <textarea name="saran" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
    <label for="status" class="form-label">Status</label>
    <select name="status" id="status" class="form-control">
        <option value="">-- Pilih Status --</option>
        <option value="0" {{ old('status', $saranAnggota->status ?? '') == 0 ? 'selected' : '' }}>Diproses</option>
        <option value="1" {{ old('status', $saranAnggota->status ?? '') == 1 ? 'selected' : '' }}>Diterima</option>
        <option value="2" {{ old('status', $saranAnggota->status ?? '') == 2 ? 'selected' : '' }}>Ditolak</option>
    </select>
</div>

        <div class="mb-3">
            <label for="tanggapan">Tanggapan</label>
            <textarea name="tanggapan" class="form-control" rows="2"></textarea>
        </div>

        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('saran_anggota.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

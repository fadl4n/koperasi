@extends('admin.layout.app')

@section('title', 'Tambah Saran Pengawas')

@section('content')
<div class="container">
    <h4 class="mb-4">Tambah Saran Pengawas</h4>
    <form action="{{ route('saran_pengawas.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Nama Pengawas</label>

            <select name="id_pengawas" class="form-control" required>
                 <option value="">-- Pilih Pengawas --</option>
                @foreach ($pengawas as $p)
                    <option value="{{ $p->id }}">{{ $p->nama }} - {{ $p->tempat_tinggal }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Saran</label>
            <textarea name="saran" class="form-control" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label>Tanggapan</label>
            <textarea name="tanggapan" class="form-control" rows="2"></textarea>
        </div>
        <button class="btn btn-success">Simpan</button>
        <a href="{{ route('saran_pengawas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

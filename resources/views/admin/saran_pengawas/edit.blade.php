@extends('admin.layout.app')

@section('title', 'Edit Saran Pengawas')

@section('content')
<div class="container">
    <h4 class="mb-4">Edit Saran Pengawas</h4>
    <form action="{{ route('saran_pengawas.update', $saran_pengawas->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $saran_pengawas->tanggal }}" required>
        </div>
        <div class="mb-3">
            <label>Nama Pengawas</label>
            <select name="id_pegawas" class="form-control" required>
                @foreach ($pengawas as $p)
                    <option value="{{ $p->id }}" {{ $p->id == $saran_pengawas->id_pengawas ? 'selected' : '' }}>
                        {{ $p->nama }} - {{ $p->pekerjaan }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label>Saran</label>
            <textarea name="saran" class="form-control" rows="3" required>{{ $saran_pengawas->saran }}</textarea>
        </div>
        <div class="mb-3">
            <label>Tanggapan</label>
            <textarea name="tanggapan" class="form-control" rows="2">{{ $saran_pengawas->tanggapan }}</textarea>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control">
                <option value="0" {{ $saran_pengawas->status == 0 ? 'selected' : '' }}>Diproses</option>
                <option value="1" {{ $saran_pengawas->status == 1 ? 'selected' : '' }}>Diterima</option>
                <option value="2" {{ $saran_pengawas->status == 2 ? 'selected' : '' }}>Ditolak</option>
            </select>
        </div>
        <button class="btn btn-success">Perbarui</button>
        <a href="{{ route('saran_pengawas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

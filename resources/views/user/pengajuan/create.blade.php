@extends('user.layouts.app')

@section('title', 'Tambah Pengajuan')

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Pengajuan</h3>

    <form action="{{ route('pengajuan.store') }}" method="POST">
        @csrf
          <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
        </div>
        <div class="mb-3">
            <label for="jumlah" class="form-label">Jumlah Pengajuan</label>
            <input type="number" name="jumlah" id="jumlah" class="form-control" value="{{ old('jumlah') }}" required>
        </div>
         <div class="mb-3">
            <label for="lama_pinjaman" class="form-label">Lama pinjaman</label>
            <input type="number" name="lama_pinjaman" id="lama_pinjaman" class="form-control" value="{{ old('lama_pinjaman') }}" required>
        </div>
         <div class="form-group mb-3">
            <label>Alasan</label>
            <textarea name="alasan" class="form-control" rows="4" required></textarea>
        </div>



    {{-- Status otomatis 0 (Pending) --}}
        <input type="hidden" name="status" value="0">

        {{-- Tanggapan awal kosong --}}
        <input type="hidden" name="tanggapan" value="">

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('pengajuan.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

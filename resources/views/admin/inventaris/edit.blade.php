@extends('admin.layout.app')

@section('title', 'Edit Inventaris')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Inventaris</h3>

    <form action="{{ route('inventaris.update', $inventaris->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Nama Barang</label>
            <input type="text" name="nama_barang" class="form-control" value="{{ $inventaris->nama_barang }}" required>
        </div>
        <div class="mb-3">
            <label>Tipe</label>
            <input type="text" name="tipe" class="form-control" value="{{ $inventaris->tipe }}" required>
        </div>
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $inventaris->tanggal }}" required>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="{{ $inventaris->jumlah }}" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="number" name="harga" class="form-control" value="{{ $inventaris->harga }}" required>
        </div>

        <button type="submit" class="btn btn-success">Perbarui</button>
        <a href="{{ route('inventaris.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

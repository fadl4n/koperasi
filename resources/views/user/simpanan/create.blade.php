@extends('user.layouts.app')

@section('title', 'Tambah Simpanan')

@section('content')
    <div class="container">
        <h3 class="mb-4">Tambah Simpanan</h3>

        <form action="{{ route('simpanan-user.pembayaran') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" name="jumlah" id="jumlah" class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Jenis Simpanan</label>
                <select name="status" id="status" class="form-control" required>
                    <option value="">-- Pilih Jenis --</option>
                    <option value="0">Wajib</option>
                    <option value="1">Pokok</option>
                    <option value="2">Sukarela</option>
                </select>
            </div>

          <button type="submit" class="btn btn-success">Bayar</button>

        </form>
    </div>
@endsection


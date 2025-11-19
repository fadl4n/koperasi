@extends('admin.layout.app')

@section('title', 'Bayar Pemasukan Bansos')

@section('content')
<div class="container">
    <h3 class="mb-4">Bayar Pemasukan Bansos</h3>
      @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

    <form action="{{ route('pemasukan_bansos.update', $pemasukan->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $pemasukan->tanggal) }}" required>
        </div>

        <div class="mb-3">
            <label for="id_anggota" class="form-label">Nama Anggota</label>
            <select name="id_anggota" class="form-select" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach ($anggotas as $anggota)
                    <option value="{{ $anggota->id }}" {{ $pemasukan->id_anggota == $anggota->id ? 'selected' : '' }}>
                        {{ $anggota->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="angsuran_awal" class="form-label">Angsuran Pokok</label>
            <input type="number" name="angsuran_awal" class="form-control" value="{{ old('angsuran_awal', $pemasukan->angsuran_awal) }}" required>
        </div>

        <div class="mb-3">
            <label for="bunga_awal" class="form-label">Bunga</label>
            <input type="number" name="bunga_awal" class="form-control" value="{{ old('bunga_awal', $pemasukan->bunga_awal) }}" required>
        </div>

        <div class="mb-3">
            <label for="bukti_pembayaran" class="form-label">Bukti Pembayaran (opsional)</label>
            <input type="file" name="bukti_pembayaran" class="form-control" accept="image/*">
        </div>

        @if ($pemasukan->bukti_pembayaran)
            <div class="mb-3">
                <label class="form-label">Bukti yang sudah diunggah:</label><br>
                <a href="{{ asset('storage/' . $pemasukan->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-info">
                    Lihat Bukti
                </a>
            </div>
        @endif

        <button type="submit" class="btn btn-success">Bayar</button>
 <a href="{{ route('pemasukan_bansos.detail', [$pemasukan->id_anggota, $pemasukan->id_pengeluaran]) }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection

@extends('admin.layout.app')

@section('title', 'Bayar Pemasukan Pinjaman')

@section('content')
<div class="container">
    <h3 class="mb-4">Bayar Pemasukan Pinjaman</h3>
 @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form action="{{ route('pemasukan_pinjaman.update', $pemasukan->id) }}" method="POST" enctype="multipart/form-data">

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
            <label for="angsuran_pokok" class="form-label">Angsuran Pokok</label>
            <input type="number" name="angsuran_pokok" class="form-control" value="{{ old('angsuran_pokok', $pemasukan->angsuran_pokok) }}" required>
        </div>

        <div class="mb-3">
            <label for="bunga" class="form-label">Bunga</label>
            <input type="number" name="bunga" class="form-control" value="{{ old('bunga', $pemasukan->bunga) }}" required>
        </div>

           <div class="mb-3">
        <label for="bukti_pembayaran" class="form-label">Bukti Pembayaran</label>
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
<a href="{{ route('pemasukan_pinjaman.detail', ['anggotaId' => $pemasukan->id_anggota, 'pengeluaranId' => $pemasukan->id_pengeluaran]) }}" class="btn btn-secondary">Batal</a>


    </form>
</div>
@endsection

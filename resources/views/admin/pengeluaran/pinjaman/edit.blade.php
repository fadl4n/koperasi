@extends('admin.layout.app')

@section('title', 'Edit Pengeluaran Pinjaman')

@section('content')
<div class="container">
    <h3 class="mb-4">Edit Pengeluaran Pinjaman</h3>

    <form action="{{ route('pengeluaran_pinjaman.update', $pengeluaran->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" value="{{ $pengeluaran->tanggal }}" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="id_anggota">Nama Anggota</label>
            <select name="id_anggota" class="form-control" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach($anggotas as $anggota)
                    <option value="{{ $anggota->id }}" {{ $anggota->id == $pengeluaran->id_anggota ? 'selected' : '' }}>
                        {{ $anggota->nama }}
                    </option>
                @endforeach
            </select>
        </div>



        <div class="mb-3">
            <label for="jumlah">Jumlah</label>
            <input type="number" name="jumlah" value="{{ $pengeluaran->jumlah }}" class="form-control" required>
        </div>

       {{-- Edit Form --}}

<div class="mb-3">
    <label for="lama_pinjaman">Lama Pinjaman (bulan)</label>
    <input type="number" name="lama_pinjaman"class="form-control"value="{{ old('lama_pinjaman', $pengeluaran->pemasukan()->count()) }}"min="1" max="60" required >
</div>



        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('pengeluaran_pinjaman.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

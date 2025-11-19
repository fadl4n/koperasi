@extends('admin.layout.app')

@section('title', 'Tambah Pengeluaran Pinjaman')

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Pengeluaran Pinjaman</h3>

    <form action="{{ route('pengeluaran_pinjaman.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label for="tanggal">Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal') }}" required>
        </div>

        <div class="mb-3">
            <label for="id_anggota">Nama Anggota</label>
            <select name="id_anggota" class="form-control" required>
                <option value="">-- Pilih Anggota --</option>
                @foreach($anggotas as $anggota)
                    <option value="{{ $anggota->id }}" {{ old('id_anggota') == $anggota->id ? 'selected' : '' }}>
                        {{ $anggota->nama }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="jumlah">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah') }}" required>
        </div>

        <div class="mb-3">
    <label for="lama_pinjaman">Lama Pinjaman (bulan)</label>
    <input type="number" name="lama_pinjaman" class="form-control"  min="1" max="60" required>
</div>


        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="{{ route('pengeluaran_pinjaman.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if ($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                html: `{!! implode('<br>', $errors->all()) !!}`,
                confirmButtonColor: '#d33'
            });
        @endif
    });
</script>
@endsection

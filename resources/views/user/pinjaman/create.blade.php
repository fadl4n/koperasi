@extends('user.layouts.app')

@section('title', 'Tambah Pembayaran Pinjaman')

@section('content')
<div class="container">
    <h3 class="mb-4">Tambah Pembayaran Pinjaman</h3>



    @if (!$tagihan)
        <div class="alert alert-info">
            Tidak ada tagihan yang harus dibayar saat ini.
        </div>
    @else
        <form action="{{ route('pinjaman-user.pembayaran') }}" method="GET">
            <input type="hidden" name="id_anggota" value="{{ $anggota->id }}">
            <input type="hidden" name="id_pemasukan" value="{{ $tagihan->id }}">

            <div class="mb-3">
                <label class="form-label">Tanggal</label>
                <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($tagihan->tanggal)->format('d-m-Y') }}" >
            </div>

               <div class="mb-3">
                <label class="form-label">Angsuran Pokok</label>
                <input type="number" name="angsuran_awal" class="form-control @error('angsuran_awal') is-invalid @enderror"
                       value="{{ $tagihan->angsuran_awal }}">
                @error('angsuran_awal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Bunga</label>
                <input type="number" name="bunga_awal" class="form-control @error('bunga_awal') is-invalid @enderror"
                       value="{{ $tagihan->bunga_awal }}">
                @error('bunga_awal')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-success">Lanjut ke Pembayaran</button>
        </form>
    @endif
</div>
@endsection
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            showConfirmButton: false,
            timer: 2500
        });
    @endif
</script>

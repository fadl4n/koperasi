@extends('user.layouts.app')

@section('title', 'Konfirmasi Pembayaran')

@section('content')
<div class="container">
    <h3 class="mb-4 text-success fw-bold"> Konfirmasi Pembayaran Pinjaman</h3>

    <form action="{{ route('pinjaman-user.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Data tersembunyi --}}
        <input type="hidden" name="id_anggota" value="{{ request('id_anggota') }}">
        <input type="hidden" name="id_pemasukan" value="{{ request('id_pemasukan') }}">
        <input type="hidden" name="angsuran_awal" value="{{ request('angsuran_awal') }}">
        <input type="hidden" name="bunga_awal" value="{{ request('bunga_awal') }}">

        {{-- Jumlah Bayar --}}
        <div class="mb-4">
            <label class="form-label fw-bold">Jumlah yang harus dibayar</label>
            <input type="text" class="form-control fs-5 fw-bold text-danger"
                   value="Rp {{ number_format(request('angsuran_awal') + request('bunga_awal'), 0, ',', '.') }}" readonly>
        </div>

        {{-- Informasi Rekening --}}
        <div class="card border-success shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title text-success fw-bold mb-3">
                    <i class="fas fa-university me-2"></i>Informasi Pembayaran
                </h5>
                <p class="mb-1"><strong>🏦 Bank:</strong> BNI</p>
                <p class="mb-1"><strong>💳 No Rekening:</strong> 1234567890</p>
                <p class="mb-0"><strong>👤 A/N:</strong> Refika Putri</p>
            </div>
        </div>

        {{-- Upload Bukti --}}
        <div class="mb-4">
            <label class="form-label fw-bold">Upload Bukti Pembayaran</label>
            <input type="file" name="bukti_pembayaran" class="form-control @error('bukti_pembayaran') is-invalid @enderror" required>
            @error('bukti_pembayaran')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol Aksi --}}
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success px-4">Kirim Pembayaran</button>
            <a href="{{ route('pinjaman-user.index') }}" class="btn btn-secondary px-4">Batal</a>
        </div>
    </form>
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

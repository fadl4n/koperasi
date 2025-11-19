@extends('user.layouts.app')

@section('title', 'Pembayaran Simpanan')

@section('content')
<div class="container">
    <h3 class="mb-4 text-success fw-bold">Pembayaran Simpanan</h3>

    {{-- Notifikasi sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('simpanan-user.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Data tersembunyi --}}
        <input type="hidden" name="tanggal" value="{{ $tanggal }}">
        <input type="hidden" name="jumlah" value="{{ $jumlah }}">
        <input type="hidden" name="status" value="{{ $status }}">

        {{-- Jumlah Pembayaran --}}
        <div class="mb-4">
            <label class="form-label fw-bold">Jumlah yang Anda Bayar</label>
            <input type="text" class="form-control fs-5 fw-bold text-danger"
                   value="Rp {{ number_format($jumlah, 0, ',', '.') }}" readonly>
        </div>

        {{-- Informasi Rekening --}}
        <div class="card border-primary shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title text-success fw-bold mb-3">
                    <i class="fas fa-university me-2"></i>Informasi Pembayaran
                </h5>
                <p class="mb-1"><strong>🏦 Bank:</strong> Bank Nagari</p>
                <p class="mb-1"><strong>💳 No Rekening:</strong> 123456789</p>
                    <p class="mb-0"><strong>👤 A/N:</strong> Refika Putri</p>
            </div>
        </div>

        {{-- Upload Bukti --}}
        <div class="mb-4">
            <label for="bukti_pembayaran" class="form-label fw-bold">Upload Bukti Pembayaran</label>
            <input type="file" name="bukti_pembayaran" id="bukti_pembayaran"
                   class="form-control @error('bukti_pembayaran') is-invalid @enderror" required>
            @error('bukti_pembayaran')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Tombol Aksi --}}
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-success px-4">Konfirmasi Pembayaran</button>
            <a href="{{ route('simpanan-user.index') }}" class="btn btn-secondary px-4">Batal</a>
        </div>
    </form>
</div>
@endsection

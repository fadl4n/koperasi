@extends('admin.layout.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Halo Admin 👋</h2>
 @if(count($peringatan) > 0)
    <div class="alert alert-warning shadow-sm rounded-3">
        <h5 class="mb-2">🔔 Peringatan Tenggat Pembayaran</h5>
        <ul class="list-unstyled mb-0">
            @foreach ($peringatan as $p)
               <li class="mb-1">
    <strong>{{ $p['nama'] }}</strong> — jatuh tempo <strong>{{ $p['jatuh_tempo'] }}</strong>,
    tagihan bulan ini <strong>Rp {{ $p['jumlah'] }}</strong>
</li>

            @endforeach
        </ul>
    </div>
@endif



    <div class="row">
        <!-- Card Anggota -->
        <div class="col-md-4 mb-4">
            <div class="bg-white rounded shadow p-4 text-center">
                <i class="bi bi-people-fill display-4 text-success mb-3"></i>
                <h5 class="text-dark">Jumlah Anggota</h5>
                <p class="fs-4 fw-bold text-secondary">{{ $jumlahAnggota }}</p>
            </div>
        </div>

        <!-- Card Pengurus -->
        <div class="col-md-4 mb-4">
            <div class="bg-white rounded shadow p-4 text-center">
                <i class="bi bi-person-badge-fill display-4 text-primary mb-3"></i>
                <h5 class="text-dark">Jumlah Pengurus</h5>
                <p class="fs-4 fw-bold text-secondary">{{ $jumlahPengurus }}</p>
            </div>
        </div>

        <!-- Card Pengawas -->
        <div class="col-md-4 mb-4">
            <div class="bg-white rounded shadow p-4 text-center">
                <i class="bi bi-shield-lock-fill display-4 text-danger mb-3"></i>
                <h5 class="text-dark">Jumlah Pengawas</h5>
                <p class="fs-4 fw-bold text-secondary">{{ $jumlahPengawas }}</p>
            </div>
        </div>
    </div>
</div>
@endsection

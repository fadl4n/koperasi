@extends('user.layouts.app')

@section('title', 'Notifikasi')

@section('content')
    <div class="container mt-4">
        <h3 class="mb-4">📢 Notifikasi Anda</h3>

        @if(count($notifikasi) > 0)
            @foreach($notifikasi as $notif)
                @php
                    // Warna alert & ikon berdasarkan tipe
                    $alertClass = $notif['tipe'] === 'pinjaman' ? 'alert-warning' : 'alert-info';
                    $icon = $notif['tipe'] === 'pinjaman' ? '💰' : '💬';
                @endphp

                <div class="alert {{ $alertClass }} d-flex align-items-center" role="alert">
                    <div class="me-2" style="font-size: 1.5rem;">{{ $icon }}</div>
                    <div>
                        {!! $notif['pesan'] !!}
                    </div>
                </div>
            @endforeach
        @else
            <div class="alert alert-success d-flex align-items-center" role="alert">
                <div class="me-2" style="font-size: 1.5rem;">✅</div>
                <div>
                    Tidak ada notifikasi saat ini. Semua dalam kondisi baik.
                </div>
            </div>
        @endif
    </div>
@endsection

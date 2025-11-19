@extends('admin.layout.app')

@section('title', 'Detail Anggota Tidak Aktif')

@section('content')
<div class="container">
    <h3 class="mb-4">Detail Anggota Tidak Aktif</h3>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 30%">Nama</th>
                    <td>{{ $anggota->nama }}</td>
                </tr>
                <tr>
                    <th>Tanggal Berhenti</th>
                    <td>{{ $anggota->tanggal_berhenti ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Alasan</th>
                    <td>{{ $anggota->sebab ?? '-' }}</td>
                </tr>
            </table>

            <a href="{{ route('anggota.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar</a>
        </div>
    </div>
</div>
@endsection

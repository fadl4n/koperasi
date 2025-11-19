@extends('admin.layout.app')

@section('title', 'Detail Pengawas Tidak Aktif')

@section('content')
<div class="container">
    <h3 class="mb-4">Detail Pengawas Tidak Aktif</h3>

    <div class="card">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th style="width: 30%">Nama</th>
                    <td>{{ $pengawas->nama }}</td>
                </tr>
                <tr>
                    <th>Tanggal Berhenti</th>
                    <td>{{ $pengawas->tanggal_berhenti ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Alasan</th>
                    <td>{{ $pengawas->sebab ?? '-' }}</td>
                </tr>
            </table>

            <a href="{{ route('pengawas.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar</a>
        </div>
    </div>
</div>
@endsection

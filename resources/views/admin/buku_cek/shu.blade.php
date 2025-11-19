@extends('admin.layout.app')

@section('content')
<div class="card shadow-sm">
    <div class="card-header bg-success d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-white">Perhitungan SHU Tahun {{ $tahun }}</h5>
        <form action="{{ route('shu.index') }}" method="GET" class="d-flex">
            <select name="tahun" class="form-select form-select-sm me-2" onchange="this.form.submit()">
                @for ($y = now()->year; $y >= 2020; $y--)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <noscript><button type="submit" class="btn btn-sm btn-primary">Filter</button></noscript>
        </form>
    </div>

    <div class="card-body">
        <p><strong>Periode:</strong> {{ $start->format('d M Y') }} - {{ $end->format('d M Y') }}</p>
        <p><strong>Total SHU:</strong> Rp {{ number_format($distribusi['total_shu'], 0, ',', '.') }}</p>

        <hr>

        <table class="table table-bordered">
            <thead class="table-success">
                <tr>
                    <th>Tujuan</th>
                    <th>Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>Anggota</td><td>Rp {{ number_format($distribusi['untuk_anggota'], 0, ',', '.') }}</td></tr>
                <tr><td>Cadangan</td><td>Rp {{ number_format($distribusi['cadangan'], 0, ',', '.') }}</td></tr>
                <tr><td>Pengurus</td><td>Rp {{ number_format($distribusi['pengurus'], 0, ',', '.') }}</td></tr>
                <tr><td>Pengawas</td><td>Rp {{ number_format($distribusi['pengawas'], 0, ',', '.') }}</td></tr>
                <tr><td>Pendidikan</td><td>Rp {{ number_format($distribusi['pendidikan'], 0, ',', '.') }}</td></tr>
                <tr><td>Dana Kesejahteraan</td><td>Rp {{ number_format($distribusi['dana_kesejahteraan'], 0, ',', '.') }}</td></tr>
                <tr><td>Dana Sosial</td><td>Rp {{ number_format($distribusi['dana_sosial'], 0, ',', '.') }}</td></tr>
                <tr><td>Pengembangan Daerah Kerja</td><td>Rp {{ number_format($distribusi['pengembangan_daerah_kerja'], 0, ',', '.') }}</td></tr>
            </tbody>
            <tfoot>
                <tr class="table-secondary">
                    <th>Total SHU</th>
                    <th>Rp {{ number_format($distribusi['total_shu'], 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection

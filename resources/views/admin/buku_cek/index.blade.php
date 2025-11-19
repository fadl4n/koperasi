@extends('admin.layout.app')

@section('title', 'Buku Pengecekan')

@section('content')
<div class="container">
    <h3 class="mb-4">Buku Pengecekan</h3>

 <div class="d-flex justify-content-between mb-3">
    <form method="GET" action="{{ route('buku_pengecekan.index') }}" class="d-flex gap-2">
        <!-- filter bulan & tahun -->
        <select name="bulan" class="form-select">
            <option value="">-- Pilih Bulan --</option>
            @foreach(range(1, 12) as $b)
                <option value="{{ $b }}" {{ request('bulan') == $b ? 'selected' : '' }}>
                    {{ DateTime::createFromFormat('!m', $b)->format('F') }}
                </option>
            @endforeach
        </select>
        <select name="tahun" class="form-select">
            <option value="">-- Pilih Tahun --</option>
            @foreach(range(date('Y'), 2020) as $t)
                <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-success">Filter</button>
    </form>

    <div class="d-flex gap-2">

        <a href="{{ route('buku-pengecekan.pdf', ['bulan' => request('bulan'), 'tahun' => request('tahun')]) }}" class="btn" style="background-color: #dc3545; color: white;">
            <i class="bi bi-download"></i> Download PDF
        </a>
    </div>
</div>
    <table class="table table-bordered table-hover">
        <thead style="background-color: #a8d5ba; color: #1b3e2b;">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>Keterangan</th>
                <th>Pemasukan</th>
                <th>Pengeluaran</th>
                <th>Saldo</th>

            </tr>
        </thead>
        <tbody>
            @forelse ($dataGabungan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                  <td>{{ \Carbon\Carbon::parse(data_get($item, 'tanggal'))->format('d-m-Y') }}</td>
                  <td> {{ \App\Models\Anggota::find($item['id_anggota'])->nama ?? '-' }}</td>
                    <td>
                        @if (data_get($item, 0) > 0)
                            Pemasukan {{ data_get($item, 'keterangan', '-') }}
                        @elseif (data_get($item, 0) > 0)
                            Pengeluaran {{ data_get($item, 'keterangan', '-') }}
                        @else
                            {{ data_get($item, 'keterangan', '-') }}
                        @endif
                    </td>
                    <td>
                        {{ data_get($item, 'pemasukan') ? number_format(data_get($item, 'pemasukan'), 0, ',', '.') : '-' }}
                    </td>
                    <td>
                        {{ data_get($item, 'pengeluaran') ? number_format(data_get($item, 'pengeluaran'), 0, ',', '.') : '-' }}
                    </td>
                    <td>
                        {{ isset($item['saldo']) ? number_format($item['saldo'], 0, ',', '.') : '-' }}
                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Tidak ada data</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

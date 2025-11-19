<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buku Pengecekan PDF</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        th, td {
            border: 1px solid #444;
            padding: 6px;
            text-align: center;
        }
        th {
            background-color: #a8d5ba;
            color: #1b3e2b;
        }
    </style>
</head>
<body>
    <h3 style="text-align: center;">Buku Pengecekan</h3>
    <table>
        <thead>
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
            @foreach ($dataGabungan as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ \Carbon\Carbon::parse(data_get($item, 'tanggal'))->format('d-m-Y') }}</td>
                        <td> {{ \App\Models\Anggota::find($item['id_anggota'])->nama ?? '-' }}</td> 
<td>
    @if (data_get($item, 'pemasukan', 0) > 0)
        Pemasukan {{ data_get($item, 'keterangan') }}
    @elseif (data_get($item, 'pengeluaran', 0) > 0)
        Pengeluaran {{ data_get($item, 'keterangan') }}
    @else
        {{ data_get($item, 'keterangan', '-') }}
    @endif
</td>
<td>{{ data_get($item, 'pemasukan') ? number_format($item['pemasukan'], 0, ',', '.') : '-' }}</td>
<td>{{ data_get($item, 'pengeluaran') ? number_format($item['pengeluaran'], 0, ',', '.') : '-' }}</td>
<td>{{ isset($item['saldo']) ? number_format($item['saldo'], 0, ',', '.') : '-' }}</td>

                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

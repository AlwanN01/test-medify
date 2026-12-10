<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 5px;
            text-align: left;
        }

        footer {
            position: fixed;
            bottom: 0;
            font-size: 10px;
        }
    </style>
</head>

<body>
    <footer>Dicetak pada: {{ $printedAt->format('d-m-Y H:i:s') }} WIB</footer>

    <h2>Kategori: {{ $kategori->nama }} ({{ $kategori->kode }})</h2>

    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Supplier</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategori->masterItems as $m)
                <tr>
                    <td>{{ $m->kode }}</td>
                    <td>{{ $m->nama }}</td>
                    <td>{{ $m->supplier }}</td>
                    <td>Rp {{ number_format($m->harga_beli, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($m->harga_beli + $m->harga_beli * $m->laba / 100, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada item</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>

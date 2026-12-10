<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Master Item {{ $item->kode }}</title>
    <style>
        @page {
            margin: 40px 40px 70px 40px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            margin: 0 0 15px 0;
        }

        table.detail {
            border-collapse: collapse;
        }

        table.detail th {
            text-align: left;
            padding: 4px 10px 4px 0;
            width: 130px;
        }

        table.detail td {
            padding: 4px 0;
        }

        footer {
            position: fixed;
            bottom: -45px;
            left: 0;
            right: 0;
            border-top: 1px solid #999;
            padding-top: 5px;
            font-size: 10px;
            color: #555;
        }
    </style>
</head>

<body>
    <footer>
        Dicetak pada: {{ $printedAt->format('d-m-Y H:i:s') }} WIB
    </footer>

    <h2>Detail Master Item</h2>
    @php
        $path = $item->foto ? storage_path('app/public/' . $item->foto) : null;
    @endphp

    @if($path && file_exists($path))
        <img src="data:{{ mime_content_type($path) }};base64,{{ base64_encode(file_get_contents($path)) }}"
            style="max-width: 200px; max-height: 200px; margin-bottom: 15px;">
    @endif
    <table class="detail">
        <tr>
            <th>Kode</th>
            <td>:</td>
            <td>{{ $item->kode }}</td>
        </tr>
        <tr>
            <th>Nama</th>
            <td>:</td>
            <td>{{ $item->nama }}</td>
        </tr>
        <tr>
            <th>Kategori</th>
            <td>:</td>
            <td>{{ $item->kategoris->pluck('nama')->implode(', ') ?: '-' }}</td>
        </tr>
        <tr>
            <th>Supplier</th>
            <td>:</td>
            <td>{{ $item->supplier }}</td>
        </tr>
        <tr>
            <th>Harga Beli</th>
            <td>:</td>
            <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <th>Laba</th>
            <td>:</td>
            <td>{{ $item->laba }}%</td>
        </tr>
        <tr>
            <th>Harga Jual</th>
            <td>:</td>
            <td>Rp {{ number_format($hargaJual, 0, ',', '.') }}</td>
        </tr>
    </table>
</body>

</html>

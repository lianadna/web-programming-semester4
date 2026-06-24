<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        .top-bar {
            display: flex;
            justify-content: flex-start;
            align-items: center;
            gap: 10px;
            margin-bottom: 15px;
        }

        .jumlah {
            margin: 0;
            font-size: 16px;
        }

        .btn {
            background-color: #222;
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            border-radius: 20px;
        }

        .btn:hover {
            background-color: #444;
        }

        table {
            border-collapse: collapse;
            width: auto;
        }

        th {
            padding: 10px;
            background-color: #222;
            color: white;
        }

        th, td {
            border: 1px solid #000;
            text-align: left;
        }

        td {
            padding: 50px 10px;
        }
    </style>
</head>
<body>
    <h1>Produk</h1>

    <div class="top-bar">
        <a href="/produk/create">
            <button class="btn">Tambah Data</button>
        </a>

        <p class="jumlah">Terdapat {{ $jumlah }} Produk</p>
    </div>

    <table>
        <tr>
            <th style="text-align: center;">No</th>
            <th style="text-align: center;">Nama</th>
            <th style="text-align: center;">Harga</th>
        </tr>

        @foreach($produks as $index => $p)
        <tr>
            <td style="text-align: center; width: 40px;">{{ $index + 1 }}</td>
            <td style="width: 150px;">{{ $p->nama }}</td>
            <td style="text-align: right; width: 150px;">Rp. {{ number_format($p->harga, 0, ',', '.') }}</td>
        </tr>
        @endforeach
    </table>
</body>
</html>
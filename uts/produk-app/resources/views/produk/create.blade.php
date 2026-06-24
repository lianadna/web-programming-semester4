<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Produk</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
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

        input {
            padding: 8px;
            width: 200px;
        }
    </style>
</head>
<body>
    <h1>Form Produk</h1>

    <form action="/produk/store" method="POST">
        @csrf

        <label>Nama</label><br>
        <input type="text" name="nama" placeholder="Masukkan nama produk" style="font-size: 16px;"><br><br>

        <label>Harga</label><br>
        <input type="number" name="harga" placeholder="Masukkan harga produk" style="font-size: 16px;"><br><br>

        <button type="submit" class="btn">Simpan</button>
    </form>
</body>
</html>
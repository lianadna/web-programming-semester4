<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Mengatur background menjadi putih bersih */
        body { 
            margin: 0; 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            background-color: #ffffff;
        }

        /* Modifikasi bentuk tombol agar tetap modern dan rapi */
        .btn-custom {
            padding: 10px 24px;
            font-weight: 500;
            border-radius: 8px; /* Sudut tombol membulat (pill) */
            box-shadow: 0 4px 12px rgba(0,0,0,0.08); /* Bayangan lembut agar tombol terlihat kontras di atas warna putih */
            transition: transform 0.2s, box-shadow 0.2s;
        }

        /* Efek sedikit terangkat saat kursor diarahkan ke tombol */
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.12);
        }
    </style>
</head>
<body>
    
    <div class="d-flex gap-3 justify-content-center">
        <a href="{{ route('biodata.pdf') }}" target="_blank" class="btn btn-danger btn-custom">Lihat PDF</a>
        
        <a href="{{ route('biodata.excel') }}" class="btn btn-success btn-custom">Unduh Excel</a>
    </div>

</body>
</html>
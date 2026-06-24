<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Biodata Diri</title>
    <style>
        body { font-family: sans-serif; font-size: 16px; margin: 30px; }
        .title { text-align: center; font-size: 19px; font-weight: bold; margin-bottom: 30px; }
        .container-table { width: 100%; border-collapse: collapse; }
        .photo-column { width: 35px; vertical-align: top; text-align: center; }
        .data-column { width: 65px; vertical-align: top; padding-left: 20px; }
        .info-item { margin-bottom: 16px; }
        .label { font-weight: bold; color: #555; font-size: 11px; margin-bottom: 2px; }
        .value { font-size: 13px; color: #000; }
        
        /* CSS Baru untuk fotonya */
        .photo { 
            width: 200px; 
            height: 265px; 
            object-fit: cover; /* Agar foto tidak gepeng jika rasionya beda */
            border: 1px solid #999; 
        }
    </style>
</head>
<body>

    <div class="title">Biodata Diri</div>

    <table class="container-table">
        <tr>
            <td class="photo-column">
                <img src="{{ public_path('img/foto.jpeg') }}" class="photo" alt="Foto">
            </td>
            
            <td class="data-column">
                <div class="info-item">
                    <div class="label">Name</div>
                    <div class="value">{{ $data['name'] }}</div>
                </div>
                <div class="info-item">
                    <div class="label">NIM</div>
                    <div class="value">{{ $data['nim'] }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Jenis Kelamin</div>
                    <div class="value">{{ $data['gender'] }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Tempat Lahir</div>
                    <div class="value">{{ $data['pob'] }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Tanggal Lahir</div>
                    <div class="value">{{ $data['dob'] }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Email</div>
                    <div class="value">{{ $data['email'] }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Telepon</div>
                    <div class="value">{{ $data['phone'] }}</div>
                </div>
                <div class="info-item">
                    <div class="label">Program Studi</div>
                    <div class="value">{{ $data['prodi'] }}</div>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
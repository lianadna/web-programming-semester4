<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Edit Mahasiswa</h2>

    <form action="{{ route('mahasiswa.update', $mahasiswa->_id) }}" method="POST">
        @csrf
        @method('PUT')

        Nama: <input type="text" name="nama" value="{{ $mahasiswa->nama }}"><br>
        NIM: <input type="text" name="nim" value="{{ $mahasiswa->nim }}"><br>
        Jenis Kelamin: <input type="text" name="jenis_kelamin" value="{{ $mahasiswa->jenis_kelamin }}"><br>
        Usia: <input type="number" name="usia" value="{{ $mahasiswa->usia }}"><br>
        Prodi: <input type="text" name="prodi" value="{{ $mahasiswa->prodi['nama'] }}"><br>

        <button type="submit">Update</button>
    </form>
</body>
</html> -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa</title>

    <!-- Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-header bg-warning text-dark">
            <h4 class="mb-0">Edit Mahasiswa</h4>
        </div>

        <div class="card-body">

            <form action="{{ route('mahasiswa.update', $mahasiswa->_id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" class="form-control"
                           value="{{ $mahasiswa->nama }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control"
                           value="{{ $mahasiswa->nim }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" 
                            {{ $mahasiswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                            Laki-laki
                        </option>
                        <option value="Perempuan"
                            {{ $mahasiswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Usia</label>
                    <input type="number" name="usia" class="form-control"
                           value="{{ $mahasiswa->usia }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Prodi</label>
                    <input type="text" name="prodi[nama]" class="form-control"
                           value="{{ $mahasiswa->prodi['nama'] }}" required>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-warning">
                        Update
                    </button>
                </div>

            </form>

        </div>
    </div>

</div>

</body>
</html>
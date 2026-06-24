<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Pesepakbola</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .btn-delete {
            background: linear-gradient(45deg,#ff4d4d,#cc0000);
            color:white;
            border:none;
            border-radius:6px;
            padding:5px 10px;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-4">

    <h3>Manajemen Data Pesepakbola ⚽</h3>

    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">+ Tambah Pemain</button>

    <div class="collapse" id="formAdd">
        <div class="card card-body mb-3">
            <form action="{{ route('pesepakbola.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label>Nama Pemain</label>
                        <input type="text" name="nama" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" required>
                    </div>
                </div>

                <label>Jenis Kelamin</label><br>
                <input type="radio" name="jenis_kelamin" value="Laki-laki"> Laki-laki
                <input type="radio" name="jenis_kelamin" value="Perempuan" class="ms-3"> Perempuan
                <br><br>

                <label>Benua</label>
                <select name="benua" class="form-control mb-2">
                    <option>Eropa</option>
                    <option>Asia</option>
                    <option>Afrika</option>
                    <option>Amerika</option>
                    <option>Australia</option>
                </select>

                <label>Foto Pemain</label>
                <input type="file" name="foto" class="form-control mb-2">

                <button class="btn btn-success">Simpan Data</button>
            </form>
        </div>
    </div>

    <table id="tabelPemain" class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Foto</th>
                <th>Nama</th>
                <th>Tgl Lahir</th>
                <th>JK</th>
                <th>Benua</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $d)
            <tr>
                <td>
                    @if($d->foto)
                    <img src="{{ asset('storage/'.$d->foto) }}" width="60">
                    @endif
                </td>
                <td>{{ $d->nama }}</td>
                <td>{{ $d->tanggal_lahir }}</td>
                <td>{{ $d->jenis_kelamin }}</td>
                <td>{{ $d->benua }}</td>
                <td>
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $d->id }}">Edit</button>

                    <form action="{{ route('pesepakbola.delete',$d->id) }}" method="POST" style="display:inline;" onsubmit="return confirmHapus()">
                        @csrf @method('DELETE')
                        <button class="btn-delete">Hapus</button>
                    </form>
                </td>
            </tr>

            <!-- Modal Edit -->
            <div class="modal fade" id="edit{{ $d->id }}">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('pesepakbola.update',$d->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header"><h5>Edit Pemain</h5></div>
                            <div class="modal-body">
                                <input type="text" name="nama" value="{{ $d->nama }}" class="form-control mb-2">
                                <input type="date" name="tanggal_lahir" value="{{ $d->tanggal_lahir }}" class="form-control mb-2">

                                <input type="radio" name="jenis_kelamin" value="Laki-laki" class="ms-3" {{$d->jenis_kelamin=='Laki-laki'?'checked':''}}>Laki-laki
                                <input type="radio" name="jenis_kelamin" value="Perempuan" class="ms-3" {{$d->jenis_kelamin=='Perempuan'?'checked':''}}>Perempuan
                                <br>
                                <input type="text" name="benua" value="{{ $d->benua }}" class="form-control mb-2">
                                <input type="file" name="foto" class="form-control">
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-success">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            @endforeach
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function() {
    $('#tabelPemain').DataTable();
});

function confirmHapus() {
    return confirm("Yakin mau menghapus data pemain ini?");
}
</script>
</body>
</html>

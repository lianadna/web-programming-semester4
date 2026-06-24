<!DOCTYPE html>
<html>
<head>
    <title>Manajemen Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        .confirm-delete {
            background: #ff4d4d;
            color: white;
            border-radius: 6px;
            padding: 4px 10px;
        }
    </style>
</head>
<body class="bg-light">
<div class="container mt-4">

    <h3 class="mb-3">Manajemen Barang</h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <button class="btn btn-primary mb-3" data-bs-toggle="collapse" data-bs-target="#formAdd">+ Tambah Barang</button>

    <div class="collapse" id="formAdd">
        <div class="card card-body mb-3">
            <form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="text" name="nama_barang" class="form-control mb-2" placeholder="Nama Barang" required>

                <select name="merek" class="form-control mb-2" required>
                    <option value="">-- Pilih Merk --</option>
                    <option>Samsung</option>
                    <option>LG</option>
                    <option>Polytron</option>
                </select>

                <input type="number" name="harga" class="form-control mb-2" placeholder="Harga" required>
                <input type="number" name="stock" class="form-control mb-2" placeholder="Stok" required>
                <input type="file" name="gambar" class="form-control mb-2">

                <button class="btn btn-success">Simpan</button>
            </form>
        </div>
    </div>

    <table id="tabelBarang" class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Nama</th>
                <th>Merk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $b)
            <tr>
                <td>{{ $b->nama_barang }}</td>
                <td>{{ $b->merek }}</td>
                <td>Rp {{ number_format($b->harga) }}</td>
                <td>{{ $b->stock }}</td>
                <td>
                    @if($b->gambar)
                        <img src="{{ asset('storage/'.$b->gambar) }}" width="60">
                    @endif
                </td>
                <td>
                    <!-- Update -->
                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#edit{{ $b->id }}">Edit</button>

                    <!-- Delete -->
                    <form action="{{ route('barang.delete',$b->id) }}" method="POST" style="display:inline;" onsubmit="return confirmDelete()">
                        @csrf @method('DELETE')
                        <button class="confirm-delete">Hapus</button>
                    </form>
                </td>
            </tr>

            <!-- Modal Edit -->
            <div class="modal fade" id="edit{{ $b->id }}">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('barang.update',$b->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-header"><h5>Edit Barang</h5></div>
                            <div class="modal-body">
                                <input type="text" name="nama_barang" value="{{ $b->nama_barang }}" class="form-control mb-2">
                                <input type="text" name="merek" value="{{ $b->merek }}" class="form-control mb-2">
                                <input type="number" name="harga" value="{{ $b->harga }}" class="form-control mb-2">
                                <input type="number" name="stock" value="{{ $b->stock }}" class="form-control mb-2">
                                <input type="file" name="gambar" class="form-control">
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

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
$(document).ready(function () {
    $('#tabelBarang').DataTable();
});

function confirmDelete() {
    return confirm("Yakin mau hapus barang ini?");
}
</script>

</body>
</html>

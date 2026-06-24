$(document).ready(function() {
    const apiBase = 'http://127.0.0.1:8000/api/mahasiswa';

    function fetchTable() {
        $.get(apiBase, function(data) {
            let html = '';
            data.forEach(m => {
                html += `<tr data-id="${btoa(m.id)}">
                    <td>${m.nim}</td>
                    <td>${m.nama}</td>
                    <td>${m.jenis_kelamin}</td>
                    <td>${m.usia}</td>
                    <td>${m.prodi}</td>
                    <td>
                        <button class="btn btn-sm btn-warning edit" data-bs-toggle="modal" data-bs-target="#mahasiswaModal">Edit</button>
                        <button class="btn btn-sm btn-danger delete">Hapus</button>
                    </td>
                </tr>`;
            });
            $('#mahasiswa-table').html(html);
        });
    }

    fetchTable();

    // Export PDF & Excel (Langsung Redirect)
    $('#pdf').click(function() { window.location.href = apiBase + '/export/pdf'; });
    $('#excel').click(function() { window.location.href = apiBase + '/export/excel'; });

    // Tambah Data
    $('#add').click(function() {
        $('#mahasiswaForm')[0].reset();
        $('#save').data('id', '');
        $('#mahasiswaModalLabel').text('Tambah Mahasiswa');
    });

    // Simpan Data
    $('#mahasiswaForm').submit(function(e) {
        e.preventDefault();
        let id = $('#save').data('id');
        let method = id ? 'PUT' : 'POST';
        let url = id ? apiBase + '/' + atob(id) : apiBase;

        $.ajax({
            url: url,
            method: method,
            data: {
                nim: $('#nim').val(),
                nama: $('#nama').val(),
                jenis_kelamin: $('#jenis_kelamin').val(),
                usia: $('#usia').val(),
                prodi: $('#prodi').val()
            },
            success: function() {
                $('#mahasiswaModal').modal('hide');
                fetchTable();
            }
        });
    });

    // Event Edit & Delete
    $('#mahasiswa-table').on('click', '.edit', function() {
        let id = $(this).closest('tr').data('id');
        $.get(apiBase + '/' + atob(id), function(m) {
            $('#nim').val(m.nim); $('#nama').val(m.nama);
            $('#jenis_kelamin').val(m.jenis_kelamin);
            $('#usia').val(m.usia); $('#prodi').val(m.prodi);
            $('#save').data('id', id);
            $('#mahasiswaModalLabel').text('Edit Mahasiswa');
        });
    });

    $('#mahasiswa-table').on('click', '.delete', function() {
        if(confirm('Hapus data?')) {
            let id = atob($(this).closest('tr').data('id'));
            $.ajax({
                url: apiBase + '/' + id,
                method: 'DELETE',
                success: fetchTable
            });
        }
    });
});
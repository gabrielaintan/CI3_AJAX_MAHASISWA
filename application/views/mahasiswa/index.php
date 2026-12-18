
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa AJAX</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Pencarian dan Update Data Mahasiswa</h4>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <label class="form-label">Masukkan ID Mahasiswa</label>
                <div class="input-group">
                    <input type="number" id="id" class="form-control"
                           placeholder="Contoh: 1">
                    <button type="button" id="cari" class="btn btn-primary">
                        Cari
                    </button>
                </div>
            </div>

            <div id="pesan"></div>

            <hr>

            <form id="formMahasiswa">
                <input type="hidden" id="id_mahasiswa" name="id">

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" id="nim" name="nim"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Mahasiswa</label>
                    <input type="text" id="nama" name="nama"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" id="email" name="email"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Perubahan
                </button>

                <a href="<?= site_url('dashboard'); ?>"
                   class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function() {

    // Pencarian data mahasiswa
    $('#cari').click(function() {

        let id = $('#id').val();

        if (id === '') {
            $('#pesan').html(
                '<div class="alert alert-warning">Masukkan ID mahasiswa terlebih dahulu!</div>'
            );
            return;
        }

        $.ajax({
            url: '<?= site_url("mahasiswa/get_mahasiswa"); ?>',
            type: 'GET',
            data: {id: id},
            dataType: 'json',

            success: function(data) {

                if (data) {
                    $('#id_mahasiswa').val(data.id);
                    $('#nim').val(data.nim);
                    $('#nama').val(data.nama);
                    $('#email').val(data.email);

                    $('#pesan').html(
                        '<div class="alert alert-success">Data mahasiswa ditemukan!</div>'
                    );
                } else {
                    $('#formMahasiswa')[0].reset();

                    $('#pesan').html(
                        '<div class="alert alert-danger">Data mahasiswa tidak ditemukan!</div>'
                    );
                }
            },

            error: function() {
                $('#pesan').html(
                    '<div class="alert alert-danger">Gagal mengambil data mahasiswa!</div>'
                );
            }
        });
    });

    // Update data mahasiswa
    $('#formMahasiswa').submit(function(e) {

        e.preventDefault();

        $.ajax({
            url: '<?= site_url("mahasiswa/update"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',

            success: function(response) {

                if (response.status) {
                    $('#pesan').html(
                        '<div class="alert alert-success">' + response.pesan + '</div>'
                    );
                } else {
                    $('#pesan').html(
                        '<div class="alert alert-danger">' + response.pesan + '</div>'
                    );
                }
            },

            error: function() {
                $('#pesan').html(
                    '<div class="alert alert-danger">Gagal memperbarui data!</div>'
                );
            }
        });
    });

});
</script>

</body>
</html>

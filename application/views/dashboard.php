
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard AJAX Mahasiswa</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body>

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <span class="navbar-brand">Dashboard CI3 Auth</span>
        <a href="<?= site_url('logout'); ?>" class="btn btn-light btn-sm">
            Logout
        </a>
    </div>
</nav>

<div class="container mt-5">

    <div class="card shadow mb-4">
        <div class="card-body p-4">
            <h2>Selamat Datang!</h2>
            <p>Halo, <strong><?= html_escape($this->session->userdata('user_name')); ?></strong>.</p>
            <p>Login berhasil. Kamu sudah masuk ke dashboard.</p>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body p-4">

            <h3 class="mb-3">Pencarian Data Mahasiswa</h3>
            <p>Masukkan ID mahasiswa untuk mencari data.</p>

            <div class="input-group mb-3">
                <input type="number" id="id" class="form-control"
                       placeholder="Masukkan ID mahasiswa">
                <button class="btn btn-primary" id="cari">
                    Cari Data
                </button>
            </div>

            <div id="pesan"></div>

            <hr>

            <h4>Update Data Mahasiswa</h4>

            <form id="formMahasiswa">
                <input type="hidden" name="id" id="id_mahasiswa">

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" id="nim"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama</label>
                    <input type="text" name="nama" id="nama"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" id="email"
                           class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success">
                    Simpan Perubahan
                </button>
            </form>

        </div>
    </div>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
$(document).ready(function() {

    $('#cari').click(function() {
        let id = $('#id').val();

        if (id === '') {
            $('#pesan').html('<div class="alert alert-warning">Masukkan ID mahasiswa terlebih dahulu.</div>');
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

                    $('#pesan').html('<div class="alert alert-success">Data mahasiswa ditemukan.</div>');
                } else {
                    $('#formMahasiswa')[0].reset();
                    $('#pesan').html('<div class="alert alert-danger">Data mahasiswa tidak ditemukan.</div>');
                }
            },

            error: function() {
                $('#pesan').html('<div class="alert alert-danger">Terjadi kesalahan saat mencari data.</div>');
            }
        });
    });

    $('#formMahasiswa').submit(function(e) {
        e.preventDefault();

        $.ajax({
            url: '<?= site_url("mahasiswa/update"); ?>',
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',

            success: function(response) {
                let jenis = response.status ? 'success' : 'danger';
                $('#pesan').html(
                    '<div class="alert alert-' + jenis + '">' + response.pesan + '</div>'
                );
            },

            error: function() {
                $('#pesan').html('<div class="alert alert-danger">Gagal memperbarui data.</div>');
            }
        });
    });

});
</script>

</body>
</html>

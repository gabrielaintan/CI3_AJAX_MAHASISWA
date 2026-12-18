
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot Password - CI3 Auth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow">
                <div class="card-body p-4">

                    <h3 class="text-center mb-4">Lupa Password</h3>

                    <p class="text-muted text-center">
                        Masukkan email yang terdaftar untuk mendapatkan link reset password.
                    </p>

                    <?php if ($this->session->flashdata('success')): ?>
                        <div class="alert alert-success">
                            <?= $this->session->flashdata('success'); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger">
                            <?= html_escape($this->session->flashdata('error')); ?>
                        </div>
                    <?php endif; ?>

                    <?= form_open('forgot-password'); ?>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input
                                type="email"
                                name="email"
                                class="form-control"
                                placeholder="Masukkan email"
                                required
                            >
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Kirim Link Reset
                        </button>

                    <?= form_close(); ?>

                    <div class="text-center mt-3">
                        <a href="<?= site_url('login'); ?>">
                            Kembali ke Login
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

</body>
</html>

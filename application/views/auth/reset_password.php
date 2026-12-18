
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-4">
                    <h3 class="text-center mb-4">Reset Password</h3>

                    <?php if (isset($error)): ?>
                        <div class="alert alert-danger">
                            <?= html_escape($error); ?>
                        </div>
                    <?php endif; ?>

                    <?= form_open('reset-password/' . $token); ?>

                    <div class="mb-3">
                        <label>Password Baru</label>
                        <input type="password" name="password"
                               class="form-control" required minlength="6">
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Simpan Password Baru
                    </button>

                    <?= form_close(); ?>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>

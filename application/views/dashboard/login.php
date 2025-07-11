<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    .full-page-shadow {
        width: 90%;
        min-height: 100vh;
        /* Agar mencapai seluruh tinggi layar */
        margin: auto;
        box-shadow: 0px 10px 30px rgba(187, 187, 187, 0.49);
        background-color: #22C55E;
        /* Full-page shadow tetap ada */
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .login-container {
        background-color: white;
        /* Form tetap putih */
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
        width: 100%;
        max-width: 400px;
        text-align: center;
    }

    .login-container h2 {
        margin-bottom: 20px;
    }
    </style>
</head>

<body>
    <div class="container full-page-shadow">
        <div class="login-container">
            <h2>Login</h2>
            <?= $this->session->flashdata('error'); ?>
            <form action="<?= base_url('login/login'); ?>" method="POST">
                <div class="mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <p class="mt-3">Belum punya akun? <a href="<?= base_url('register'); ?>">Daftar</a></p>
        </div>
    </div>
</body>

</html>
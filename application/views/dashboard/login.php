<!doctype html>
<html lang="en">

<head>
    <title>Login - BUMD PT Lampung Jasa Utama</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="icon" type="image/x-icon" href="<?= base_url('uploads/PT Lampung Jasa Utama (Perseroda) Logo.ico'); ?>">



    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">

    <style>
    body {
        background: #f6f6f6;
        min-height: 100vh;
        margin: 0;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .card {
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        overflow: hidden;
        max-width: 900px;
        width: 100%;
        display: flex;
        flex-direction: row;
    }

    .card-left {
        background-color: #ff8c00;
        color: white;
        text-align: center;
        padding: 40px 20px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        width: 50%;
    }

    .card-left img {
        margin-bottom: 15px;
        display: block;
        background-color: #fff;
        border-radius: 20px;
        width: 200px;
    }

    .card-left h4 {
        font-weight: bold;
        margin-top: 10px;
    }

    .card-right {
        padding: 40px 30px;
        width: 50%;
    }

    .login-btn {
        background-color: #ff8c00;
        border: none;
    }

    .login-btn:hover {
        background-color: #e67e00;
    }

    .card-footer {
        text-align: center;
        font-size: 0.7rem;
        background-color: #f8f9fa;
        margin-top: 20px;
        border-top: 1px solid #ddd;
    }

    @media (max-width: 768px) {
        .card {
            flex-direction: column;
        }

        .card-left,
        .card-right {
            width: 100%;
        }
    }
    </style>
</head>

<body>
    <div class="card">
        <!-- LEFT -->
        <div class="card-left">
            <img src="<?= base_url('assets/img/PT Lampung Jasa Utama (Perseroda) Logo.png'); ?>" alt="Logo">
            <h4>BUMD PT Lampung Jasa Utama (Perseroda)</h4>
            <p style="font-size: 14px; font-style: italic;">Kami adalah perusahaan yang bergerak di bidang teknologi &
                inovasi untuk
                masa
                depan
                yang
                lebih
                baik.</p>
        </div>

        <!-- RIGHT -->
        <div class=" card-right">
            <h4 class="text-center mb-4">Login ke Admin</h4>

            <?php if (!empty($this->session->flashdata('failed'))) { ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('failed'); ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?php } ?>

            <form method="POST" action="<?= base_url('login/login'); ?>">
                <div class="form-group">
                    <label for="user">Username</label>
                    <input type="text" required class="form-control" name="username" id="user"
                        placeholder="Masukkan Username">
                </div>
                <div class="form-group">
                    <label for="pass">Password</label>
                    <input type="password" required class="form-control" name="password" id="pass"
                        placeholder="Masukkan Password">
                </div>
                <button type="submit" class="btn btn-block login-btn text-white">Login</button>
            </form>

            <div class="card-footer">
                &copy; <?= date('Y'); ?> BUMD PT Lampung Jasa Utama. All rights reserved.
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</body>

</html>
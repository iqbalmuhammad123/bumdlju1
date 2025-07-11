<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container full-page-shadow mt-5 pt-5" style="margin-top: 80px; margin-bottom: 100px; max-width: 800px;">
        <h2 class="text-center mb-4">Profil login</h2>
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <!-- Foto Profil -->
                <img src="<?= base_url('assets/img/' . (!empty($login['foto']) ? $login['foto'] : 'default.png')); ?>"
                    alt="Foto Profil" class="rounded-circle mb-3"
                    style="width: 150px; height: 150px; object-fit: cover;">



                <h5 class="card-title mb-3"><?= $login['nama']; ?></h5>

                <!-- Informasi Profil -->
                <ul class="list-group list-group-flush text-start">
                    <li class="list-group-item"><strong>Email:</strong> <?= $login['email']; ?></li>
                    <li class="list-group-item"><strong>No HP:</strong> <?= $login['no_hp']; ?></li>
                    <li class="list-group-item"><strong>Instansi/Kampus:</strong> <?= $login['instansi']; ?></li>
                    <li class="list-group-item"><strong>Role:</strong> <?= $login['role']; ?></li>
                </ul>

                <!-- Tombol Aksi -->
                <div class="mt-4">
                    <a href="<?= base_url('dashboard'); ?>" class="btn btn-primary">Kembali ke Dashboard</a>
                    <a href="<?= base_url('profile/edit'); ?>" class="btn btn-warning">Edit Profil</a>
                    <a href="<?= base_url('login/logout'); ?>" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
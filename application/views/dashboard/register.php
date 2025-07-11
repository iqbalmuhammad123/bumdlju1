<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container text-center" style="margin-top: 100px; max-width: 500px;">
        <h2 class="mb-4">Daftar Akun</h2>

        <form action="<?= base_url('register/auth'); ?>" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <input type="text" name="nama" class="form-control" placeholder="Nama Lengkap" required>
            </div>
            <div class="mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="mb-3">
                <input type="password" name="password" class="form-control" placeholder="Password" required>
            </div>
            <div class="mb-3">
                <input type="text" name="no_hp" class="form-control" placeholder="Nomor HP">
            </div>
            <div class="mb-3">
                <input type="text" name="instansi" class="form-control" placeholder="Instansi/Kampus">
            </div>
            <div class="mb-3">
                <select name="role" class="form-control">
                    <option value="User">User</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>
            <div class="mb-3">
                <input type="file" name="foto" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary w-100">Daftar</button>
        </form>
    </div>
</body>

</html>
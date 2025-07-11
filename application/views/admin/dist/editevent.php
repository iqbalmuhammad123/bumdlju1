<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://unpkg.com/feather-icons"></script>

    <link rel="icon" type="image/x-icon" href="<?php echo base_url('assets/img/logo30.ico'); ?>">
    <title>Admin | E-vent Mahasiswa</title>
</head>

<body>

    <div class="container p-5">
        <h1 class="mb-3 text-success">Update Data Event</h1>

        <?php if ($this->session->flashdata('success')): ?>
        <script type="text/javascript">
        alert("<?php echo $this->session->flashdata('success'); ?>");
        window.location.href = "<?php echo base_url('admin/tambah_event'); ?>";
        </script>
        <?php endif; ?>

        <form action="<?= base_url('admin/edit_event/'. $event->id); ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= isset($event) ? $event['id'] : ''; ?>">

            <div class="mb-3">
                <label for="judul" class="form-label">Judul Event</label>
                <input type="text" class="form-control" name="judul" id="judul"
                    value="<?= isset($event) ? $event['judul'] : ''; ?>" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" id="deskripsi"
                    required><?= isset($event) ? $event['deskripsi'] : ''; ?></textarea>
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Event</label>
                <input type="file" class="form-control" name="gambar" id="gambar">
                <input type="hidden" name="gambar_lama" value="<?= isset($event) ? $event['gambar'] : ''; ?>">
                <?php if (isset($event['gambar']) && $event['gambar']): ?>
                <img src="<?= base_url('uploads/' . $event['gambar']); ?>" width="100" alt="Gambar Event">
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>

    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script>
    feather.replace();
    </script>

    <!-- Option 2: Separate Popper and Bootstrap JS -->
    <!--
    <sript src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></sript>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
    -->
</body>

</html>
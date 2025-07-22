<div class="page-header">
    <h3 class="page-title"> Form Tambah Kontak </h3>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">Forms</a></li>
            <li class="breadcrumb-item active" aria-current="page">Tambah Kontak</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-md-12 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Tambah Kontak</h4>
                <form class="forms-sample" action="<?= base_url("admin/act_tambah_kontak") ?>" method="POST"
                    enctype="multipart/form-data">
                    <!-- Nama -->
                    <div class="form-group row">
                        <label for="name" class="col-sm-3 col-form-label">Nama</label>
                        <div class="col-sm-9">
                            <input type="text"
                                class="form-control <?php echo form_error('name') ? 'is-invalid' : ''; ?>" name="name"
                                id="name" value="<?php echo set_value('name'); ?>" placeholder="Nama" required>
                            <div class="invalid-feedback">
                                <?php echo form_error('name'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="form-group row">
                        <label for="email" class="col-sm-3 col-form-label">Email</label>
                        <div class="col-sm-9">
                            <input type="email"
                                class="form-control <?php echo form_error('email') ? 'is-invalid' : ''; ?>" name="email"
                                id="email" value="<?php echo set_value('email'); ?>" placeholder="Email" required>
                            <div class="invalid-feedback">
                                <?php echo form_error('email'); ?>
                            </div>
                        </div>
                    </div>

                    <!-- Pesan -->
                    <div class="form-group row">
                        <label for="message" class="col-sm-3 col-form-label">Pesan</label>
                        <div class="col-sm-9">
                            <textarea class="form-control <?php echo form_error('message') ? 'is-invalid' : ''; ?>"
                                name="message" id="message" rows="4" placeholder="Pesan"
                                required><?php echo set_value('message'); ?></textarea>
                            <div class="invalid-feedback">
                                <?php echo form_error('message'); ?>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Tambah Kontak</button>
                    <button class="btn btn-light" type="button" onclick="window.history.back()">Cancel</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">User /</span> My Profile</h4>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Foto Profil -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-body text-center">
                    <?php 
                        $fotoProfil = isset($user->foto) && $user->foto != 'default.png' ? base_url('img/profil/' . $user->foto) : base_url('assets/img/avatars/1.png');
                    ?>
                    <img src="<?= $fotoProfil ?>" id="uploadedAvatar" alt="avatar" class="rounded-circle img-fluid mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    <h5 class="my-3"><?= esc($user->username) ?></h5>
                    <p class="text-muted mb-4"><?= esc($user->role) ?></p>
                    
                    <form action="<?= base_url('user/update') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="foto" class="form-label">Ubah Foto Profil</label>
                            <input class="form-control form-control-sm" type="file" id="foto" name="foto" required>
                            <small class="text-muted text-start d-block mt-1">Maks: 2MB (JPG, JPEG, PNG)</small>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary w-100"><i class="bx bx-upload me-1"></i> Upload Foto</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Detail Profil -->
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-sm-4">
                            <p class="mb-0 fw-bold">Username</p>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-muted mb-0"><?= $user->username ?></p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-4">
                            <p class="mb-0 fw-bold">Email Address</p>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-muted mb-0"><?= $user->email ?></p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-4">
                            <p class="mb-0 fw-bold">Account Role</p>
                        </div>
                        <div class="col-sm-8">
                            <p class="text-muted mb-0">
                                <span class="badge bg-label-primary"><?= $user->role ?></span>
                            </p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-sm-12 text-end">
                            <a href="<?= ($user->role == 'admin') ? base_url('admin') : base_url('/') ?>" class="btn btn-outline-secondary">
                                <i class="bx bx-arrow-back me-1"></i> Back
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function (e) {
        const fileInput = document.getElementById('foto');
        const imgElement = document.getElementById('uploadedAvatar');

        if (fileInput && imgElement) {
            fileInput.onchange = () => {
                if (fileInput.files[0]) {
                    imgElement.src = window.URL.createObjectURL(fileInput.files[0]);
                }
            };
        }
    });
</script>

<?= $this->endSection(); ?>
<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Pengaturan Sistem / <a href="<?= base_url('admin/users') ?>" class="text-muted">Manajemen User</a> /</span> Tambah
    </h4>

    <div class="row">
        <div class="col-xl-6 col-md-8 col-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Pendaftaran Akun Baru</h5>
                </div>
                <div class="card-body">
                    <?php if (session()->getFlashdata('errors')) : ?>
                        <div class="alert alert-danger" role="alert">
                            <ul>
                                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                                    <li><?= esc($error) ?></li>
                                <?php endforeach ?>
                            </ul>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('admin/users/store') ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label class="form-label" for="username">Username <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <span id="basic-icon-default-username2" class="input-group-text"><i class="bx bx-user"></i></span>
                                <input type="text" id="username" name="username" class="form-control" placeholder="john.doe" value="<?= old('username') ?>" required />
                            </div>
                            <div class="form-text">Bebas Huruf dan Angka, minimal 3 karakter.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">Alamat Email <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                <input type="email" id="email" name="email" class="form-control" placeholder="john.doe@example.com" value="<?= old('email') ?>" required />
                            </div>
                        </div>

                        <div class="mb-3 form-password-toggle">
                            <label class="form-label" for="password">Password <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <input type="password" id="password" name="password" class="form-control" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" aria-describedby="password" required />
                                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                            </div>
                            <div class="form-text">Minimal 8 karakter.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="role">Hak Akses / Role <span class="text-danger">*</span></label>
                            <select id="role" name="role" class="form-select" required>
                                <option value="" disabled <?= old('role') ? '' : 'selected' ?>>Pilih Level Akses</option>
                                <option value="admin" <?= old('role') == 'admin' ? 'selected' : '' ?>>Admin Sistem</option>
                                <option value="petugas" <?= old('role') == 'petugas' ? 'selected' : '' ?>>Petugas Perpustakaan</option>
                                <option value="anggota" <?= old('role') == 'anggota' ? 'selected' : '' ?>>Anggota Pembaca</option>
                            </select>
                        </div>
                        
                        <hr>
                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/users') ?>" class="btn btn-label-secondary border">Kembali</a>
                            <button type="submit" class="btn btn-primary d-flex align-items-center">
                                <i class="bx bx-save me-2"></i> Buat Akun
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

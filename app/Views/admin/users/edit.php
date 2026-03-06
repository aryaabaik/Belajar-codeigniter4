<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Pengaturan Sistem / <a href="<?= base_url('admin/users') ?>" class="text-muted">Manajemen User</a> /</span> Edit
    </h4>

    <div class="row">
        <div class="col-xl-6 col-md-8 col-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Edit Data & Akses Akun</h5>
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

                    <form action="<?= base_url('admin/users/update/' . $user->id) ?>" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label class="form-label" for="username">Username <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-user"></i></span>
                                <input type="text" id="username" name="username" class="form-control" value="<?= esc(old('username', $user->username)) ?>" required />
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label" for="email">Alamat Email <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-envelope"></i></span>
                                <input type="email" id="email" name="email" class="form-control" value="<?= esc(old('email', $user->email)) ?>" required />
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label" for="role">Hak Akses / Role <span class="text-danger">*</span></label>
                                <select id="role" name="role" class="form-select" required>
                                    <option value="admin" <?= old('role', $user->role) == 'admin' ? 'selected' : '' ?>>Admin Sistem</option>
                                    <option value="petugas" <?= old('role', $user->role) == 'petugas' ? 'selected' : '' ?>>Petugas Perpustakaan</option>
                                    <option value="anggota" <?= old('role', $user->role) == 'anggota' ? 'selected' : '' ?>>Anggota Pembaca</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label d-block text-secondary">Status Akun Aktif?</label>
                                <div class="form-check form-check-inline mt-2">
                                    <input class="form-check-input" type="radio" name="active" id="active1" value="1" <?= old('active', $user->active) == '1' ? 'checked' : '' ?>>
                                    <label class="form-check-label text-success" for="active1">Aktif & Bisa Login</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="active" id="active0" value="0" <?= old('active', $user->active) == '0' ? 'checked' : '' ?>>
                                    <label class="form-check-label text-danger" for="active0">Dibekukan</label>
                                </div>
                            </div>
                        </div>

                        <hr>
                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/users') ?>" class="btn btn-label-secondary border">Batal</a>
                            <button type="submit" class="btn btn-primary d-flex align-items-center">
                                <i class="bx bx-check-double me-2"></i> Update Data Akun
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

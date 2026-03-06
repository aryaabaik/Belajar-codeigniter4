<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Profil /</span> User Setting</h4>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('errors')) : ?>
        <div class="alert alert-danger alert-dismissible" role="alert">
            <ul>
                <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                    <li><?= $error ?></li>
                <?php endforeach ?>
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4 shadow-sm">
                <h5 class="card-header border-bottom">Informasi Akun & Keanggotaan</h5>
                <!-- Form Profil -->
                <form id="formAccountSettings" method="POST" action="<?= base_url('anggota/profil/update') ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="card-body mt-3">
                        <div class="d-flex align-items-start align-items-sm-center gap-4 mb-4">
                            <?php $fotoDas = $user->foto && $user->foto != 'default.png' ? base_url('img/profil/' . $user->foto) : base_url('assets/img/avatars/1.png'); ?>
                            <img src="<?= $fotoDas ?>" alt="user-avatar" class="d-block rounded-circle" style="width: 100px; height: 100px; object-fit: cover;" id="uploadedAvatar" />
                            <div class="button-wrapper">
                                <h4 class="mb-1 fw-bold"><?= user()->username ?></h4>
                                <span class="badge bg-label-info mb-3">ID Anggota: <?= esc($anggota['nis'] ?? 'Belum Ada') ?></span>
                                <p class="text-muted mb-0 small">Terdaftar sebagai anggota sejak <?= date('d M Y', strtotime($user->created_at)) ?></p>
                                
                                <label for="upload" class="btn btn-primary me-2 mt-3" tabindex="0">
                                  <span class="d-none d-sm-block">Ganti Foto Baru</span>
                                  <i class="bx bx-upload d-block d-sm-none"></i>
                                  <input type="file" id="upload" name="foto" class="account-file-input" hidden accept="image/png, image/jpeg" />
                                </label>
                                <p class="text-muted mb-0 mt-2 small">Diizinkan format JPG, GIF atau PNG. Ukuran maks 2MB</p>
                            </div>
                        </div>
                    </div>
                    <hr class="my-0" />
                    <div class="card-body">
                        <div class="row">
                            <div class="mb-3 col-md-6">
                                <label for="username" class="form-label text-heading fw-bold">Username</label>
                                <input class="form-control" type="text" id="username" name="username" value="<?= user()->username ?>" readonly />
                                <small class="text-muted">Username tidak dapat diubah sendiri.</small>
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="email" class="form-label text-heading fw-bold">E-mail</label>
                                <input class="form-control" type="text" id="email" name="email" value="<?= old('email', user()->email) ?>" placeholder="john.doe@example.com" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="name" class="form-label text-heading fw-bold">Nama Lengkap</label>
                                <input class="form-control" type="text" name="name" id="name" value="<?= old('name', $anggota['name'] ?? '') ?>" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="kelas" class="form-label text-heading fw-bold">Kelas / Jurusan</label>
                                <input class="form-control" type="text" name="kelas" id="kelas" value="<?= old('kelas', $anggota['kelas'] ?? '') ?>" />
                            </div>
                            <div class="mb-3 col-md-6">
                                <label for="no_hp" class="form-label text-heading fw-bold">Nomor Telepon</label>
                                <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= old('no_hp', $anggota['no_hp'] ?? '') ?>" />
                            </div>
                            <div class="mb-3 col-md-6 border-start ps-4">
                                <label for="alamat" class="form-label text-heading fw-bold">Alamat Saat Ini</label>
                                <textarea class="form-control" name="alamat" id="alamat" rows="2"><?= old('alamat', $anggota['alamat'] ?? '') ?></textarea>
                            </div>
                        </div>
                        <div class="mt-4 pt-3 border-top d-flex justify-content-end gap-2">
                            <button type="submit" class="btn btn-primary px-5 py-2 fw-bold">Simpan Perubahan</button>
                            <button type="reset" class="btn btn-outline-secondary">Reset</button>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="card border-info bg-light">
                <div class="card-body">
                    <h6 class="fw-bold text-info"><i class="bx bx-info-circle me-1"></i> Catatan Penting</h6>
                    <p class="mb-0 small text-muted">Akses ke laporan keuangan, data anggota lain, dan manajemen sistem tetap dibatasi sesuai dengan level akses Anggota untuk menjaga keamanan data perpustakaan.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function (e) {
        const fileInput = document.querySelector('.account-file-input');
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

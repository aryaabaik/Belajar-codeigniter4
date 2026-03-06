<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <span class="text-muted fw-light">Master Data / <a href="<?= base_url('admin/anggota') ?>" class="text-muted">Anggota</a> /</span> Registrasi Baru
            </h4>
            <p class="text-muted mb-0">Lengkapi formulir di bawah untuk mendaftarkan anggota baru perpustakaan</p>
        </div>
        <a href="<?= base_url('admin/anggota') ?>" class="btn btn-label-secondary">
            <i class="bx bx-chevron-left me-1"></i> Batal
        </a>
    </div>

    <div class="row">
        <!-- Form Section -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header border-bottom py-3">
                    <h5 class="card-title mb-0">Formulir Pendaftaran</h5>
                </div>
                <div class="card-body pt-4">
                    <?php if (session()->getFlashdata('errors')) : ?>
                        <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
                            <div class="d-flex">
                                <i class="bx bx-error-circle me-2 mt-1"></i>
                                <ul class="mb-0 ps-3">
                                    <?php foreach (session()->getFlashdata('errors') as $error) : ?>
                                        <li><?= esc($error) ?></li>
                                    <?php endforeach ?>
                                </ul>
                            </div>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('admin/anggota/store') ?>" method="POST" id="formAnggota">
                        <?= csrf_field() ?>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold" for="user_id">Hubungkan Ke Akun Login <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge border-2 border-primary rounded overflow-hidden">
                                <span class="input-group-text bg-label-primary border-0"><i class="bx bx-link-alt"></i></span>
                                <select id="user_id" name="user_id" class="form-select border-0 py-2" required>
                                    <option value="" disabled <?= old('user_id') ? '' : 'selected' ?>>-- Pilih Akun User "Anggota" --</option>
                                    <?php foreach ($users as $usr) : ?>
                                        <option value="<?= esc($usr->id) ?>" data-username="<?= esc($usr->username) ?>" <?= old('user_id') == $usr->id ? 'selected' : '' ?>>
                                            <?= esc($usr->username) ?> (<?= esc($usr->email) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-text mt-2"><i class="bx bx-info-circle me-1"></i> Jika akun tidak muncul, pastikan Anda sudah membuat user dengan role "anggota" yang belum terhubung ke profil manapun.</div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="nis">NIS / Nomor Induk <span class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-barcode"></i></span>
                                    <input type="text" id="nis" name="nis" class="form-control" placeholder="Contoh: 2024001" value="<?= old('nis') ?>" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="kelas">Kelas / Departemen <span class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-building"></i></span>
                                    <input type="text" id="kelas" name="kelas" class="form-control" placeholder="Contoh: XII IPA 1" value="<?= old('kelas') ?>" required />
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" for="name">Nama Lengkap Sesuai Identitas <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-user-circle"></i></span>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Masukkan nama lengkap" value="<?= old('name') ?>" required />
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" for="no_hp">Nomor WhatsApp Aktif <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-phone"></i></span>
                                <input type="number" id="no_hp" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" value="<?= old('no_hp') ?>" required />
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold" for="alamat">Alamat Domisili <span class="text-danger">*</span></label>
                            <textarea id="alamat" name="alamat" class="form-control" placeholder="Alamat lengkap tempat tinggal saat ini..." rows="3" required><?= old('alamat') ?></textarea>
                        </div>
                        
                        <div class="pt-3 border-top d-flex justify-content-end gap-2">
                            <button type="reset" class="btn btn-label-secondary">Reset Form</button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bx bx-save me-2"></i> Simpan Data & Aktifkan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Preview Section -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm border-0 bg-primary text-white mb-4 overflow-hidden">
                <div class="card-body p-4 text-center position-relative" style="z-index: 1;">
                    <div class="mb-3">
                        <div class="avatar avatar-xl mx-auto border border-3 border-white shadow">
                            <span class="avatar-initial rounded-circle bg-white text-primary fs-1" id="previewInitial">?</span>
                        </div>
                    </div>
                    <h5 class="text-white mb-1 fw-bold" id="previewName">Nama Anggota</h5>
                    <p class="mb-3 opacity-75" id="previewClass">Kelas / Instansi</p>
                    
                    <div class="bg-white bg-opacity-10 rounded p-3 text-start">
                        <div class="d-flex justify-content-between mb-2 small">
                            <span>ID / NIS:</span>
                            <span class="fw-bold" id="previewNIS">-</span>
                        </div>
                        <div class="d-flex justify-content-between small">
                            <span>Username:</span>
                            <span class="fw-bold" id="previewUser">-</span>
                        </div>
                    </div>
                </div>
                <!-- Background Decoration -->
                <i class="bx bxs-user-badge position-absolute" style="font-size: 15rem; color: rgba(255,255,255,0.05); right: -30px; bottom: -50px;"></i>
            </div>

            <div class="card shadow-sm border-0 border-start border-3 border-info">
                <div class="card-body">
                    <h6 class="fw-bold mb-2 text-info"><i class="bx bx-bulb me-1"></i> Tips Pendaftaran</h6>
                    <ul class="list-unstyled mb-0 small text-muted">
                        <li class="mb-2">1. Pastikan **Akun Login** sudah tersedia di menu Role & Akses.</li>
                        <li class="mb-2">2. **Nomor WhatsApp** akan digunakan untuk notifikasi denda otomastis.</li>
                        <li>3. Satu akun login hanya bisa memiliki satu profil anggota.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById('formAnggota');
    const updatePreview = () => {
        const name = form.name.value || 'Nama Anggota';
        const kelas = form.kelas.value || 'Kelas / Instansi';
        const nis = form.nis.value || '-';
        const userSelect = form.user_id;
        const selectedUser = userSelect.options[userSelect.selectedIndex]?.dataset?.username || '-';

        document.getElementById('previewName').textContent = name;
        document.getElementById('previewClass').textContent = kelas;
        document.getElementById('previewNIS').textContent = nis;
        document.getElementById('previewUser').textContent = selectedUser;
        document.getElementById('previewInitial').textContent = name.charAt(0).toUpperCase();
    };

    form.addEventListener('input', updatePreview);
    form.user_id.addEventListener('change', updatePreview);
    
    // Initial Trigger
    updatePreview();
});
</script>
<?= $this->endSection(); ?>

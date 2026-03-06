<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <span class="text-muted fw-light">Master Data / <a href="<?= base_url('admin/anggota') ?>" class="text-muted">Anggota</a> /</span> Perbarui Profil
            </h4>
            <p class="text-muted mb-0">Ubah informasi profil anggota perpustakaan</p>
        </div>
        <a href="<?= base_url('admin/anggota') ?>" class="btn btn-label-secondary">
            <i class="bx bx-x me-1"></i> Batal
        </a>
    </div>

    <div class="row">
        <!-- Form Section -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header border-bottom py-3">
                    <h5 class="card-title mb-0">Edit Data Anggota</h5>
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

                    <form action="<?= base_url('admin/anggota/update/' . $anggota['id']) ?>" method="POST" id="formAnggota">
                        <?= csrf_field() ?>
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold" for="user_id">Akun Terhubung (Read Only)</label>
                            <div class="bg-light p-3 rounded border">
                                <div class="d-flex align-items-center">
                                    <div class="avatar avatar-sm me-2">
                                        <span class="avatar-initial rounded-circle bg-label-success"><i class="bx bx-user-check"></i></span>
                                    </div>
                                    <div class="d-flex flex-column">
                                        <span class="fw-bold text-dark"><?= esc($anggota['username']) ?></span>
                                        <small class="text-muted"><?= esc($anggota['email']) ?></small>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" id="user_username" value="<?= esc($anggota['username']) ?>">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="nis">NIS / Nomor Induk <span class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-barcode"></i></span>
                                    <input type="text" id="nis" name="nis" class="form-control" value="<?= esc(old('nis', $anggota['nis'])) ?>" required />
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="kelas">Kelas / Departemen <span class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-building"></i></span>
                                    <input type="text" id="kelas" name="kelas" class="form-control" value="<?= esc(old('kelas', $anggota['kelas'])) ?>" required />
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" for="name">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-user-circle"></i></span>
                                <input type="text" id="name" name="name" class="form-control" value="<?= esc(old('name', $anggota['name'])) ?>" required />
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold" for="no_hp">Nomor WhatsApp <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-phone"></i></span>
                                <input type="number" id="no_hp" name="no_hp" class="form-control" value="<?= esc(old('no_hp', $anggota['no_hp'])) ?>" required />
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold" for="alamat">Alamat Domisili <span class="text-danger">*</span></label>
                            <textarea id="alamat" name="alamat" class="form-control" rows="3" required><?= esc(old('alamat', $anggota['alamat'])) ?></textarea>
                        </div>
                        
                        <div class="pt-3 border-top d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-5">
                                <i class="bx bx-refresh me-2"></i> Perbarui Profil Anggota
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Preview Section -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow-sm border-0 bg-info text-white mb-4 overflow-hidden">
                <div class="card-body p-4 text-center position-relative" style="z-index: 1;">
                    <div class="mb-3">
                        <div class="avatar avatar-xl mx-auto border border-3 border-white shadow">
                            <span class="avatar-initial rounded-circle bg-white text-info fs-1" id="previewInitial">?</span>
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
                            <span>Akun Login:</span>
                            <span class="fw-bold" id="previewUser"><?= esc($anggota['username']) ?></span>
                        </div>
                    </div>
                </div>
                <i class="bx bx-user-pin position-absolute" style="font-size: 15rem; color: rgba(255,255,255,0.05); right: -30px; bottom: -50px;"></i>
            </div>

            <div class="alert alert-info border-0 shadow-sm">
                <div class="d-flex">
                    <i class="bx bx-info-circle me-2 mt-1"></i>
                    <div>
                        <h6 class="alert-heading fw-bold mb-1">Catatan Edit</h6>
                        <p class="mb-0 small">Menghapus data NIS atau Nama mungkin akan mempengaruhi laporan riwayat denda yang sudah ada. Mohon teliti dalam melakukan pembaruan data.</p>
                    </div>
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

        document.getElementById('previewName').textContent = name;
        document.getElementById('previewClass').textContent = kelas;
        document.getElementById('previewNIS').textContent = nis;
        document.getElementById('previewInitial').textContent = name.charAt(0).toUpperCase();
    };

    form.addEventListener('input', updatePreview);
    updatePreview();
});
</script>
<?= $this->endSection(); ?>

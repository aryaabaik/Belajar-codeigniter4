<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Perbarui Kategori</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/kategori') ?>">Katalog</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('admin/kategori') ?>">Kategori</a></li>
                <li class="breadcrumb-item active"><?= esc($kategori['nama_kategori']) ?></li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-xl-6 col-lg-8">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold"><i class="bx bx-edit me-2 text-primary"></i>Edit Informasi Kategori</h5>
                </div>
                <div class="card-body pt-4">
                    <form action="<?= base_url('admin/kategori/update/' . $kategori['id']) ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-4">
                            <label class="form-label fw-semibold" for="nama_kategori">Nama Kategori <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-tag-alt"></i></span>
                                <input type="text" class="form-control form-control-lg border-start-0" id="nama_kategori" name="nama_kategori" value="<?= old('nama_kategori', $kategori['nama_kategori']) ?>" required />
                            </div>
                            <div class="form-text mt-2 text-muted">
                                <i class="bx bx-time-five me-1"></i> Terakhir diperbarui: <?= date('d M Y, H:i', strtotime($kategori['updated_at'])) ?>
                            </div>
                        </div>

                        <hr class="my-4 border-light">

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/kategori') ?>" class="btn btn-outline-secondary px-4">
                                <i class="bx bx-x me-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bx bx-check-double me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="avatar flex-shrink-0 me-3">
                            <span class="avatar-initial rounded bg-label-info"><i class="bx bx-info-circle"></i></span>
                        </div>
                        <h6 class="mb-0 fw-bold">Statistik Kategori</h6>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">ID Kategori:</span>
                        <span class="fw-bold">#<?= $kategori['id'] ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Tanggal Dibuat:</span>
                        <span><?= date('d M Y', strtotime($kategori['created_at'])) ?></span>
                    </div>
                    
                    <div class="p-3 bg-light rounded mt-4">
                        <div class="d-flex align-items-center">
                            <i class="bx bx-error-alt text-warning fs-4 me-2"></i>
                            <p class="mb-0 small text-dark">
                                Perubahan nama kategori akan langsung berdampak pada pencarian katalog buku yang terkait.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

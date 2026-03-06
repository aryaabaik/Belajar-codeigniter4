<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Tambah Kategori Baru</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/kategori') ?>">Katalog</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('admin/kategori') ?>">Kategori</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-xl-6 col-lg-8">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="mb-0 fw-bold"><i class="bx bx-category me-2 text-primary"></i>Informasi Kategori</h5>
                </div>
                <div class="card-body pt-4">
                    <form action="<?= base_url('admin/kategori/store') ?>" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-4">
                            <label class="form-label fw-semibold" for="nama_kategori">Nama Kategori <span class="text-danger">*</span></label>
                            <div class="input-group input-group-merge">
                                <span class="input-group-text"><i class="bx bx-tag-alt"></i></span>
                                <input type="text" class="form-control form-control-lg border-start-0" id="nama_kategori" name="nama_kategori" placeholder="Contoh: Teknologi, Fiksi, atau Biografi" required value="<?= old('nama_kategori') ?>" />
                            </div>
                            <div class="form-text mt-2">
                                <i class="bx bx-info-circle me-1"></i> Gunakan nama yang singkat dan deskriptif.
                            </div>
                        </div>

                        <hr class="my-4 border-light">

                        <div class="d-flex justify-content-between">
                            <a href="<?= base_url('admin/kategori') ?>" class="btn btn-outline-secondary px-4">
                                <i class="bx bx-arrow-back me-1"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary px-4 shadow-sm">
                                <i class="bx bx-save me-1"></i> Simpan Kategori
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-xl-6 col-lg-4 d-none d-lg-block">
            <div class="card border-0 bg-primary text-white shadow-sm h-100 position-relative overflow-hidden">
                <div class="card-body p-5">
                    <h5 class="text-white fw-bold mb-3"><i class="bx bxs-bulb me-2"></i>Tips Kategori</h5>
                    <ul class="list-unstyled mb-0 lh-lg opacity-75">
                        <li class="d-flex align-items-start mb-2"><i class="bx bx-check-circle me-2 mt-1"></i> Kategorisasi yang baik membantu anggota menemukan buku lebih cepat.</li>
                        <li class="d-flex align-items-start mb-2"><i class="bx bx-check-circle me-2 mt-1"></i> Contoh kategori umum: Pendidikan, Novel, Komik, Kamus, atau Referensi.</li>
                        <li class="d-flex align-items-start"><i class="bx bx-check-circle me-2 mt-1"></i> Hindari kategori yang terlalu spesifik jika koleksinya sedikit.</li>
                    </ul>
                </div>
                <!-- Decorative Icon -->
                <i class="bx bx-category position-absolute opacity-25" style="bottom: -20px; right: -20px; font-size: 15rem;"></i>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

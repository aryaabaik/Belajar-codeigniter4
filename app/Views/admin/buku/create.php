<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4">
        <h4 class="fw-bold mb-1">Tambah Buku Baru</h4>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/buku') ?>">Katalog</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('admin/buku') ?>">Buku</a></li>
                <li class="breadcrumb-item active">Tambah</li>
            </ol>
        </nav>
    </div>

    <form action="<?= base_url('admin/buku/store') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        
        <div class="row">
            <!-- Left Side: Basic Info -->
            <div class="col-xl-8 col-lg-7">
                <div class="card mb-4 border-0 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold"><i class="bx bx-info-circle me-2 text-primary"></i>Informasi Buku</h5>
                        <span class="badge bg-label-primary">Wajib Diisi</span>
                    </div>
                    <div class="card-body pt-4">
                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-semibold" for="judul">Judul Lengkap Buku <span class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-book"></i></span>
                                    <input type="text" class="form-control form-control-lg border-start-0" id="judul" name="judul" placeholder="Contoh: Pemrograman Modern dengan PHP 8" required value="<?= old('judul') ?>" />
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label class="form-label fw-semibold" for="deskripsi">Sinopsis / Deskripsi Buku</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" placeholder="Tuliskan rangkuman singkat isi buku..."><?= old('deskripsi') ?></textarea>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold" for="pengarang">Pengarang / Penulis <span class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-user"></i></span>
                                    <input type="text" class="form-control border-start-0" id="pengarang" name="pengarang" placeholder="Nama Penulis" required value="<?= old('pengarang') ?>" />
                                </div>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold" for="kategori_id">Kategori <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="kategori_id" name="kategori_id" required>
                                    <option value="" selected disabled>Pilih Kategori</option>
                                    <?php foreach ($kategori as $kat) : ?>
                                        <option value="<?= esc($kat['id']) ?>" <?= old('kategori_id') == $kat['id'] ? 'selected' : '' ?>><?= esc($kat['nama_kategori']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="form-label fw-semibold" for="tahun_terbit">Tanggal Terbit <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" id="tahun_terbit" name="tahun_terbit" required value="<?= old('tahun_terbit') ?>" />
                            </div>
                            <div class="col-md-6 mb-0">
                                <label class="form-label fw-semibold" for="stok">Jumlah Stok <span class="text-danger">*</span></label>
                                <div class="input-group input-group-merge">
                                    <input type="number" class="form-control border-end-0" id="stok" name="stok" min="1" placeholder="Eksemplar" required value="<?= old('stok') ?>" />
                                    <span class="input-group-text">Buku</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side: Cover and Actions -->
            <div class="col-xl-4 col-lg-5">
                <div class="card mb-4 border-0 shadow-sm overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3">
                        <h5 class="mb-0 fw-bold"><i class="bx bx-image me-2 text-primary"></i>Sampul Buku</h5>
                    </div>
                    <div class="card-body text-center pt-4">
                        <div class="mb-4">
                            <div id="preview-container" class="preview-img-container mx-auto mb-3">
                                <img id="cover-preview" src="<?= base_url('assets/img/elements/18.jpg') ?>" alt="Preview" class="img-fluid rounded shadow-sm">
                                <div class="preview-overlay">
                                    <i class="bx bx-cloud-upload fs-1"></i>
                                </div>
                            </div>
                            <p class="text-muted small">Format: JPG, PNG, GIF (Maks. 2MB)</p>
                            <input class="form-control" type="file" id="sampul" name="sampul" accept="image/*" onchange="previewImage(event)">
                        </div>
                        <div class="alert alert-info border-0 shadow-none py-2 px-3 text-start mb-0">
                            <ul class="mb-0 small ps-3">
                                <li>Gunakan gambar kualitas tinggi</li>
                                <li>Rasio ideal 2:3 (Potrait)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm card-actions">
                    <div class="card-body">
                        <button type="submit" class="btn btn-primary d-flex align-items-center justify-content-center w-100 mb-3 py-2 fw-bold">
                            <i class="bx bx-save me-2"></i> Simpan Katalog
                        </button>
                        <a href="<?= base_url('admin/buku') ?>" class="btn btn-outline-secondary d-flex align-items-center justify-content-center w-100 py-2">
                            <i class="bx bx-arrow-back me-2"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
.preview-img-container {
    width: 200px;
    height: 300px;
    border-radius: 8px;
    background: #f8f9fa;
    border: 2px dashed #dee2e6;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    position: relative;
    cursor: pointer;
}
.preview-img-container img {
    max-height: 100%;
    max-width: 100%;
    object-fit: cover;
    transition: opacity 0.3s;
}
.preview-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(105, 108, 255, 0.4);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    opacity: 0;
    transition: opacity 0.3s;
}
.preview-img-container:hover .preview-overlay {
    opacity: 1;
}
.preview-img-container:hover img {
    opacity: 0.7;
}
.card-actions .btn {
    transition: all 0.2s ease;
}
.card-actions .btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
</style>

<script>
function previewImage(event) {
    const input = event.target;
    const preview = document.getElementById('cover-preview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?= $this->endSection(); ?>

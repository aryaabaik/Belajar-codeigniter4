<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="row align-items-center">
        <div class="col-8">
            <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Member /</span> <?= $title; ?></h4>
        </div>
        <div class="col-4 text-end">
            <form action="" method="GET" class="d-flex">
                <input type="text" name="keyword" value="<?= esc($keyword) ?>" class="form-control me-2" placeholder="Cari judul/pengarang...">
                <button type="submit" class="btn btn-primary"><i class="bx bx-search"></i></button>
            </form>
        </div>
    </div>

    <!-- Filter Kategori -->
    <div class="btn-group mb-4" role="group">
        <a href="<?= base_url('anggota/katalog') ?>" class="btn btn-outline-primary <?= empty($filter_kategori) ? 'active' : '' ?>">Semua</a>
        <?php foreach($kategori as $k): ?>
            <a href="<?= base_url('anggota/katalog?kategori=' . $k['id']) ?>" class="btn btn-outline-primary <?= $filter_kategori == $k['id'] ? 'active' : '' ?>">
                <?= esc($k['nama_kategori']) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php if (count($buku) > 0) : ?>
            <?php foreach ($buku as $row) : ?>
                <div class="col-md-3 col-sm-6 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <small class="text-primary fw-bold text-uppercase"><?= esc($row['nama_kategori']) ?></small>
                                <span class="badge bg-label-<?= $row['stok'] > 0 ? 'success' : 'danger' ?>">
                                    <?= $row['stok'] > 0 ? 'Stok: ' . $row['stok'] : 'Sisa 0' ?>
                                </span>
                            </div>
                            <h5 class="card-title fw-bold mb-1 lh-base" style="min-height: 3em;">
                                <a href="<?= base_url('anggota/katalog/detail/' . $row['id']) ?>" class="text-dark">
                                    <?= esc($row['judul']) ?>
                                </a>
                            </h5>
                            <p class="card-text text-muted small mb-3">
                                <i class="bx bx-user-circle me-1"></i> <?= esc($row['pengarang']) ?>
                            </p>
                            
                            <div class="d-grid gap-2 mt-auto">
                                <a href="<?= base_url('anggota/katalog/detail/' . $row['id']) ?>" class="btn btn-sm btn-outline-info">
                                    <i class="bx bx-info-circle me-1"></i> Detail
                                </a>
                                <?php if($row['stok'] > 0): ?>
                                    <form action="<?= base_url('anggota/katalog/pinjam/' . $row['id']) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin meminjam buku ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-primary w-100">
                                            <i class="bx bx-bookmark-plus me-1"></i> Pinjam Sekarang
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-secondary" disabled>Habis</button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="col-12">
                <div class="card bg-lighter border-0 py-5">
                    <div class="card-body text-center mt-3">
                        <i class="bx bx-book-open display-1 text-muted opacity-50"></i>
                        <h4 class="mt-3 text-muted">Buku tidak ditemukan.</h4>
                        <p class="text-muted">Gunakan kata kunci atau kategori yang berbeda.</p>
                        <a href="<?= base_url('anggota/katalog') ?>" class="btn btn-primary mt-2">Reset Pencarian</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>

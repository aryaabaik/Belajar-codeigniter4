<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Katalog /</span> <?= $title; ?>
        </h4>
        <?php if(user()->role === 'petugas'): ?>
        <a href="<?= base_url('admin/kategori/create') ?>" class="btn btn-primary shadow-sm">
            <i class="bx bx-plus me-1"></i> Tambah Kategori
        </a>
        <?php endif; ?>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <div class="d-flex">
                <i class="bx bx-check-circle me-2 fs-4"></i>
                <div><?= session()->getFlashdata('success') ?></div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form action="<?= base_url('admin/kategori') ?>" method="get">
                        <div class="row align-items-center">
                            <div class="col-md-8 mb-3 mb-md-0">
                                <h5 class="mb-0">Daftar Kategori Koleksi</h5>
                                <p class="text-muted small mb-0">Kelola kategori buku untuk memudahkan pencarian katalog.</p>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-search"></i></span>
                                    <input type="text" name="keyword" class="form-control" placeholder="Cari nama kategori..." value="<?= esc($keyword) ?>">
                                    <?php if($keyword): ?>
                                        <a href="<?= base_url('admin/kategori') ?>" class="btn btn-outline-secondary">
                                            <i class="bx bx-x"></i>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php if (count($kategori) > 0) : ?>
            <?php foreach ($kategori as $row) : ?>
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm card-kategori">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div class="avatar avatar-lg rounded bg-label-primary p-2">
                                    <i class="bx bx-category fs-3"></i>
                                </div>
                                <?php if(user()->role === 'petugas'): ?>
                                <div class="dropdown">
                                    <button class="btn p-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="bx bx-dots-vertical-rounded"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end shadow-sm border-0">
                                        <a class="dropdown-item" href="<?= base_url('admin/kategori/edit/' . $row['id']) ?>">
                                            <i class="bx bx-edit-alt me-2 text-primary"></i> Edit
                                        </a>
                                        <form action="<?= base_url('admin/kategori/delete/' . $row['id']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="button" class="dropdown-item btn-delete" data-text="Kategori '<?= esc($row['nama_kategori']) ?>' akan dihapus. Buku di kategori ini mungkin perlu dikaitkan ulang!">
                                                <i class="bx bx-trash me-2 text-danger"></i> Hapus
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                            <h5 class="fw-bold mb-1 mt-2 text-dark"><?= esc($row['nama_kategori']) ?></h5>
                            <div class="d-flex align-items-center mt-3">
                                <div class="badge bg-label-info rounded-pill px-3 py-2 me-2">
                                    <i class="bx bx-book me-1"></i> <?= esc($row['total_buku']) ?> Koleksi
                                </div>
                                <small class="text-muted italic">Tersedia di katalog</small>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent border-top-0 p-4 pt-0">
                            <a href="<?= base_url('admin/buku?keyword=' . urlencode($row['nama_kategori'])) ?>" class="btn btn-sm btn-outline-primary w-100 py-2">
                                <i class="bx bx-list-ul me-1"></i> Lihat Koleksi
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else : ?>
            <div class="col-12 w-100">
                <div class="card border-0 shadow-sm p-5 text-center">
                    <div class="card-body">
                        <i class="bx bx-category-alt fs-1 text-muted mb-3 d-block"></i>
                        <h5 class="text-muted">Kategori tidak ditemukan</h5>
                        <p class="text-muted">Coba cari dengan kata kunci lain atau tambahkan kategori baru.</p>
                        <?php if($keyword): ?>
                            <a href="<?= base_url('admin/kategori') ?>" class="btn btn-secondary btn-sm">Reset Pencarian</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.card-kategori {
    transition: all 0.3s ease;
    overflow: hidden;
}
.card-kategori:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
}
.bg-label-primary {
    background-color: #e7e7ff !important;
    color: #696cff !important;
}
.bg-label-info {
    background-color: #e1f0ff !important;
    color: #03c3ec !important;
}
.card-kategori .avatar {
    transition: transform 0.3s ease;
}
.card-kategori:hover .avatar {
    transform: rotate(10deg) scale(1.1);
}
</style>
<?= $this->endSection(); ?>

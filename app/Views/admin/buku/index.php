<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold mb-0">
            <span class="text-muted fw-light">Katalog /</span> <?= $title; ?>
        </h4>
        <?php if(user()->role === 'petugas'): ?>
        <a href="<?= base_url('admin/buku/create') ?>" class="btn btn-primary shadow-sm">
            <i class="bx bx-plus me-1"></i> Tambah Buku Baru
        </a>
        <?php endif; ?>
    </div>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert">
            <div class="d-flex">
                <i class="bx bx-check-circle me-2 fs-4"></i>
                <div>
                    <?= session()->getFlashdata('success') ?>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert">
            <div class="d-flex">
                <i class="bx bx-error-circle me-2 fs-4"></i>
                <div class="w-100">
                    <?php if (is_array(session()->getFlashdata('error'))) : ?>
                        <ul class="mb-0">
                            <?php foreach (session()->getFlashdata('error') as $error) : ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php else : ?>
                        <?= session()->getFlashdata('error') ?>
                    <?php endif; ?>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm overflow-hidden">
        <div class="card-header bg-white py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="mb-0">Daftar Koleksi Buku</h5>
                </div>
                <div class="col-md-6">
                    <form action="<?= base_url('admin/buku') ?>" method="get">
                        <div class="input-group input-group-merge border-light">
                            <span class="input-group-text bg-light border-0" id="basic-addon-search31"><i class="bx bx-search"></i></span>
                            <input type="text" name="keyword" class="form-control bg-light border-0" placeholder="Cari judul, pengarang, atau kode..." value="<?= esc($keyword) ?>" aria-label="Search..." aria-describedby="basic-addon-search31">
                            <?php if($keyword): ?>
                                <a href="<?= base_url('admin/buku') ?>" class="btn btn-outline-secondary border-0 bg-light text-muted">
                                    <i class="bx bx-x"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Buku</th>
                        <th>Kategori</th>
                        <th>Pengarang / Tahun</th>
                        <th>Stok</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php if (count($buku) > 0) : ?>
                        <?php foreach ($buku as $row) : ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-md me-3 overflow-hidden rounded shadow-sm border" style="width: 50px; height: 75px;">
                                            <img src="<?= $row['sampul'] ? base_url('uploads/buku/' . $row['sampul']) : base_url('assets/img/elements/18.jpg') ?>" 
                                                 alt="<?= esc($row['judul']) ?>" 
                                                 class="h-100 w-100 object-fit-cover">
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark text-wrap mb-1" style="max-width: 250px;">
                                                <?= esc($row['judul']) ?>
                                            </div>
                                            <small class="text-muted fw-medium d-block">
                                                <span class="badge bg-label-secondary border-0 px-2 py-1"><?= esc($row['kode_buku']) ?></span>
                                            </small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill bg-label-info"><?= esc($row['nama_kategori'] ?? 'Umum') ?></span>
                                </td>
                                <td>
                                    <div class="text-dark fw-medium"><?= esc($row['pengarang']) ?></div>
                                    <small class="text-muted"><?= date('Y', strtotime($row['tahun_terbit'])) ?></small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <?php 
                                        $stokClass = 'bg-success';
                                        $percent = ($row['stok'] > 20) ? 100 : ($row['stok'] / 20 * 100);
                                        if ($row['stok'] == 0) $stokClass = 'bg-danger';
                                        elseif ($row['stok'] <= 5) $stokClass = 'bg-warning';
                                        ?>
                                        <div class="flex-grow-1 me-2" style="width: 60px;">
                                            <div class="progress" style="height: 6px;">
                                                <div class="progress-bar <?= $stokClass ?>" role="progressbar" style="width: <?= $percent ?>%;" aria-valuenow="<?= $row['stok'] ?>" aria-valuemin="0" aria-valuemax="20"></div>
                                            </div>
                                        </div>
                                        <span class="fw-bold"><?= esc($row['stok']) ?></span>
                                    </div>
                                </td>
                                <td class="pe-4 text-center">
                                    <?php if(user()->role === 'petugas'): ?>
                                    <div class="d-inline-flex gap-2">
                                        <button type="button" 
                                                class="btn btn-sm btn-icon btn-label-info border-0 rounded-circle btn-view-detail" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#detailBukuModal"
                                                data-judul="<?= esc($row['judul']) ?>"
                                                data-kode="<?= esc($row['kode_buku']) ?>"
                                                data-kategori="<?= esc($row['nama_kategori'] ?? 'Umum') ?>"
                                                data-pengarang="<?= esc($row['pengarang']) ?>"
                                                data-tahun="<?= date('Y', strtotime($row['tahun_terbit'])) ?>"
                                                data-stok="<?= esc($row['stok']) ?>"
                                                data-deskripsi="<?= esc($row['deskripsi'] ?? 'Tidak ada deskripsi.') ?>"
                                                data-sampul="<?= $row['sampul'] ? base_url('uploads/buku/' . $row['sampul']) : base_url('assets/img/elements/18.jpg') ?>"
                                                title="Detail Buku">
                                            <i class="bx bx-show"></i>
                                        </button>
                                        <a href="<?= base_url('admin/buku/edit/' . $row['id']) ?>" 
                                           class="btn btn-sm btn-icon btn-label-primary border-0 rounded-circle" 
                                           data-bs-toggle="tooltip" 
                                           title="Edit Buku">
                                            <i class="bx bx-edit-alt"></i>
                                        </a>
                                        <form action="<?= base_url('admin/buku/delete/' . $row['id']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="button" 
                                                    class="btn btn-sm btn-icon btn-label-danger border-0 rounded-circle btn-delete" 
                                                    data-bs-toggle="tooltip" 
                                                    title="Hapus Buku"
                                                    data-text="Buku '<?= esc($row['judul']) ?>' akan dihapus permanen!">
                                                <i class="bx bx-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <?php else: ?>
                                        <span class="text-muted small italic">Lihat Saja</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="empty-state">
                                    <i class="bx bx-book-content fs-1 text-muted mb-3 d-block"></i>
                                    <h5 class="text-muted">Tidak ada buku ditemukan</h5>
                                    <p class="text-muted small">Coba sesuaikan pencarian Anda atau tambahkan buku baru.</p>
                                    <?php if($keyword): ?>
                                        <a href="<?= base_url('admin/buku') ?>" class="btn btn-secondary btn-sm">Reset Pencarian</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail Buku -->
<div class="modal fade" id="detailBukuModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary py-3">
                <h5 class="modal-title text-white fw-bold"><i class="bx bx-book-open me-2"></i>Detail Informasi Buku</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-md-5 bg-light p-4 text-center">
                        <div class="detail-sampul-container rounded shadow-sm overflow-hidden mb-3 mx-auto" style="max-width: 240px;">
                            <img src="" id="detail-sampul" class="img-fluid w-100 h-100 object-fit-cover" alt="Sampul">
                        </div>
                        <div class="badge bg-label-primary fs-6 py-2 px-3 mb-2" id="detail-kode"></div>
                        <div class="d-block text-muted small">Status: <span id="detail-stok-status"></span></div>
                    </div>
                    <div class="col-md-7 p-4">
                        <h4 class="fw-bold mb-1 text-primary" id="detail-judul"></h4>
                        <p class="text-muted mb-3"><i class="bx bx-user me-1"></i> <span id="detail-pengarang"></span> | <i class="bx bx-calendar me-1"></i> <span id="detail-tahun"></span></p>
                        
                        <div class="mb-4">
                            <span class="badge bg-label-info rounded-pill" id="detail-kategori"></span>
                        </div>

                        <div class="p-3 bg-light rounded mb-4" style="min-height: 150px; max-height: 250px; overflow-y: auto;">
                            <h6 class="fw-bold small text-uppercase text-muted mb-2">Sinopsis / Deskripsi:</h6>
                            <p class="mb-0 text-dark lh-base" id="detail-deskripsi"></p>
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Tersedia:</small>
                                <span class="fw-bold fs-5 text-dark" id="detail-stok">0</span> Eks.
                            </div>
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.object-fit-cover {
    object-fit: cover;
}
.btn-label-primary {
    background: #e7e7ff;
    color: #696cff;
}
.btn-label-primary:hover {
    background: #696cff; color: #fff;
}
.btn-label-danger {
    background: #ffe5e5;
    color: #ff3e1d;
}
.btn-label-danger:hover {
    background: #ff3e1d; color: #fff;
}
.btn-label-info {
    background: #e1f0ff;
    color: #03c3ec;
}
.btn-label-info:hover {
    background: #03c3ec; color: #fff;
}
.avatar-md img {
    transition: transform 0.3s ease;
}
tr:hover .avatar-md img {
    transform: scale(1.1);
}
.table-hover tbody tr:hover {
    background-color: rgba(105, 108, 255, 0.04) !important;
}
.detail-sampul-container {
    aspect-ratio: 2/3;
    background: #eee;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const viewButtons = document.querySelectorAll('.btn-view-detail');
    viewButtons.forEach(button => {
        button.addEventListener('click', function() {
            const data = this.dataset;
            document.getElementById('detail-judul').textContent = data.judul;
            document.getElementById('detail-kode').textContent = data.kode;
            document.getElementById('detail-kategori').textContent = data.kategori;
            document.getElementById('detail-pengarang').textContent = data.pengarang;
            document.getElementById('detail-tahun').textContent = data.tahun;
            document.getElementById('detail-stok').textContent = data.stok;
            document.getElementById('detail-deskripsi').textContent = data.deskripsi;
            document.getElementById('detail-sampul').src = data.sampul;

            const stokStatus = document.getElementById('detail-stok-status');
            if(parseInt(data.stok) > 5) {
                stokStatus.innerHTML = '<span class="text-success fw-bold">Tersedia</span>';
            } else if(parseInt(data.stok) > 0) {
                stokStatus.innerHTML = '<span class="text-warning fw-bold">Terbatas</span>';
            } else {
                stokStatus.innerHTML = '<span class="text-danger fw-bold">Habis</span>';
            }
        });
    });

    // Initialize Tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    })
});
</script>
<?= $this->endSection(); ?>

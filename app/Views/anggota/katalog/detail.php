<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Katalog / <a href="<?= base_url('anggota/katalog') ?>">Buku</a> /</span> <?= $title; ?></h4>

    <div class="row">
        <div class="col-md-5 mb-4 mb-md-0">
            <div class="card h-100 shadow-sm">
                <div class="card-body text-center p-5">
                    <div class="mb-4">
                        <i class="bx bx-book-reader text-primary display-1"></i>
                    </div>
                    <h5 class="card-title fw-bold display-6 mb-2 text-dark"><?= esc($buku['judul']) ?></h5>
                    <p class="card-text text-muted mb-4 h5">
                        <i class="bx bx-user me-1"></i> <?= esc($buku['pengarang']) ?>
                    </p>
                    <hr>
                    <div class="d-grid mt-4">
                        <?php if($buku['stok'] > 0): ?>
                            <form action="<?= base_url('anggota/katalog/pinjam/' . $buku['id']) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin meminjam buku ini?')">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-lg btn-primary w-100 py-3 shadow">
                                    <i class="bx bx-bookmark-plus me-1 h4 mb-0"></i> PINJAM SEKARANG
                                </button>
                                <p class="text-success mt-2 mb-0 fw-bold">Stok yang tersedia: <?= $buku['stok'] ?></p>
                            </form>
                        <?php else: ?>
                            <button class="btn btn-lg btn-secondary w-100 py-3" disabled>STOK HABIS</button>
                            <p class="text-danger mt-2 mb-0 fw-bold">Semua eksemplar sedang dipinjam.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-7">
            <div class="card h-100 shadow-sm">
                <div class="card-header border-bottom">
                    <h5 class="mb-0">Informasi Lengkap Buku</h5>
                </div>
                <div class="card-body mt-3">
                    <table class="table table-borderless">
                        <tbody>
                            <tr>
                                <th class="ps-0 py-3" width="30%">Kode Buku</th>
                                <td class="py-3"><span class="badge bg-label-primary h6 mb-0"><?= esc($buku['kode_buku']) ?></span></td>
                            </tr>
                            <tr>
                                <th class="ps-0 py-3">Kategori</th>
                                <td class="py-3 h6 mb-0 text-dark"><?= esc($buku['nama_kategori']) ?></td>
                            </tr>
                            <tr>
                                <th class="ps-0 py-3">Tahun Terbit</th>
                                <td class="py-3 h6 mb-0 text-dark"><?= date('Y', strtotime($buku['tahun_terbit'])) ?></td>
                            </tr>
                            <tr>
                                <th class="ps-0 py-3">Status Pinjam</th>
                                <td class="py-3">
                                    <?php if($buku['stok'] > 10): ?>
                                        <span class="badge bg-label-success">Tersedia Banyak</span>
                                    <?php elseif($buku['stok'] > 0): ?>
                                        <span class="badge bg-label-warning">Stok Terbatas (Hanya <?= $buku['stok'] ?> buku sisa)</span>
                                    <?php else: ?>
                                        <span class="badge bg-label-danger">Kosong</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    
                    <div class="mt-4 p-4 bg-light rounded shadow-inner">
                        <h6 class="fw-bold mb-3"><i class="bx bxs-quote-left text-primary me-2"></i>Tentang Buku</h6>
                        <p class="text-muted lh-lg mb-0">
                            Buku berjudul <strong>"<?= esc($buku['judul']) ?>"</strong> karya <strong><?= esc($buku['pengarang']) ?></strong> merupakan koleksi unggulan di perpustakaan kami. Memberikan wawasan yang mendalam di kategori <?= esc($buku['nama_kategori']) ?>. Anda dapat meminjam buku ini maksimal selama 7 hari sebelum harus dikembalikan atau diperpanjang.
                        </p>
                    </div>

                    <div class="mt-4 pt-2">
                        <a href="<?= base_url('anggota/katalog') ?>" class="btn btn-outline-secondary">
                            <i class="bx bx-arrow-back me-1"></i> Kembali ke Katalog
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

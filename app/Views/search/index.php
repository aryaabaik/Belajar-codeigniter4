<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="mb-4 d-flex align-items-center justify-content-between">
        <div>
            <h4 class="fw-bold mb-1"><span class="text-muted fw-light">Sistem /</span> Hasil Pencarian Hub</h4>
            <p class="text-muted mb-0">Menampilkan hasil pencarian untuk: <span class="fw-bold text-primary">"<?= esc($keyword) ?>"</span></p>
        </div>
        <a href="<?= base_url() ?>" class="btn btn-outline-secondary btn-sm">
            <i class="bx bx-chevron-left"></i> Kembali
        </a>
    </div>

    <div class="row">
        <!-- Dashboard Statistics for Search -->
        <div class="col-12 mb-4">
            <div class="d-flex flex-wrap gap-2">
                <span class="badge bg-label-primary px-3 py-2"><i class="bx bx-book me-1"></i> Books: <?= count($results['buku'] ?? []) ?></span>
                <?php if(in_groups(['admin', 'petugas'])): ?>
                    <span class="badge bg-label-success px-3 py-2"><i class="bx bx-user me-1"></i> Users: <?= count($results['users'] ?? []) ?></span>
                    <span class="badge bg-label-info px-3 py-2"><i class="bx bx-group me-1"></i> Members: <?= count($results['anggota'] ?? []) ?></span>
                    <span class="badge bg-label-warning px-3 py-2"><i class="bx bx-transfer me-1"></i> Loans: <?= count($results['peminjaman'] ?? []) ?></span>
                    <span class="badge bg-label-danger px-3 py-2"><i class="bx bx-wallet me-1"></i> Fines: <?= count($results['denda'] ?? []) ?></span>
                <?php endif; ?>
            </div>
        </div>

        <!-- 1. Books Results -->
        <?php if (!empty($results['buku'])) : ?>
        <div class="col-12 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="card-header d-flex align-items-center bg-white border-bottom py-3">
                    <i class="bx bx-book me-2 fs-4 text-primary"></i>
                    <h5 class="mb-0 fw-bold">Koleksi Buku</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th>Informasi Buku</th>
                                <th>Kategori</th>
                                <th class="text-center">Status</th>
                                <th class="text-end px-4">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($results['buku'] as $b) : ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-3 border">
                                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-book-open"></i></span>
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark"><?= esc($b['judul']) ?></div>
                                            <small class="text-muted"><?= esc($b['pengarang']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge bg-label-secondary"><?= esc($b['nama_kategori']) ?></span></td>
                                <td class="text-center">
                                    <?php if ($b['stok'] > 0) : ?>
                                        <span class="text-success small fw-bold"><i class="bx bx-check-circle me-1"></i> Ready (<?= $b['stok'] ?>)</span>
                                    <?php else : ?>
                                        <span class="text-danger small fw-bold"><i class="bx bx-x-circle me-1"></i> Out of Stock</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-end px-4">
                                    <a href="<?= base_url((in_groups('anggota') ? 'anggota/katalog/detail/' : 'admin/buku/edit/') . $b['id']) ?>" class="btn btn-sm btn-primary px-3">Buka</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- 2. Users (Accounts) Results -->
        <?php if (!empty($results['users'])) : ?>
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header d-flex align-items-center bg-white border-bottom py-3">
                    <i class="bx bx-user me-2 fs-4 text-success"></i>
                    <h5 class="mb-0 fw-bold">Akun Pengguna</h5>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($results['users'] as $u) : ?>
                    <div class="list-group-item d-flex align-items-center justify-content-between py-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-3 border-start border-success border-3 ps-2">
                                <img src="<?= $u['foto'] ? base_url('img/profil/'.$u['foto']) : base_url('assets/img/avatars/1.png') ?>" class="rounded-circle" style="object-fit:cover">
                            </div>
                            <div>
                                <div class="fw-bold text-dark mb-0"><?= esc($u['username']) ?></div>
                                <small class="text-muted"><?= esc($u['email']) ?></small>
                            </div>
                        </div>
                        <span class="badge bg-label-success text-uppercase" style="font-size: 0.6rem;"><?= esc($u['role']) ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- 3. Members (Anggota) Results -->
        <?php if (!empty($results['anggota'])) : ?>
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header d-flex align-items-center bg-white border-bottom py-3">
                    <i class="bx bx-group me-2 fs-4 text-info"></i>
                    <h5 class="mb-0 fw-bold">Database Member</h5>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($results['anggota'] as $a) : ?>
                    <a href="<?= base_url('admin/anggota/rekap/' . $a['id']) ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-3">
                                <span class="avatar-initial rounded bg-label-info"><i class="bx bx-id-card"></i></span>
                            </div>
                            <div>
                                <div class="fw-bold text-dark mb-0"><?= esc($a['name']) ?></div>
                                <small class="text-muted">NIS: <?= esc($a['nis']) ?></small>
                            </div>
                        </div>
                        <i class="bx bx-chevron-right text-muted"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- 4. Peminjaman (Loans) Results -->
        <?php if (!empty($results['peminjaman'])) : ?>
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex align-items-center bg-white border-bottom py-3">
                    <i class="bx bx-transfer me-2 fs-4 text-warning"></i>
                    <h5 class="mb-0 fw-bold">Data Pinjaman</h5>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($results['peminjaman'] as $p) : ?>
                    <a href="<?= base_url('admin/peminjaman/detail/' . $p['id']) ?>" class="list-group-item list-group-item-action d-flex align-items-center justify-content-between py-3">
                        <div>
                            <div class="fw-bold text-primary mb-0">Record #<?= $p['id'] ?></div>
                            <small class="text-muted">Peminjam: <span class="text-dark"><?= esc($p['anggota_name']) ?></span></small>
                        </div>
                        <span class="badge bg-label-<?= ($p['status'] == 'dipinjam') ? 'info' : (($p['status'] == 'kembali') ? 'success' : 'warning') ?> px-2 py-1">
                            <?= strtoupper($p['status']) ?>
                        </span>
                    </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- 5. Denda (Fines) Results -->
        <?php if (!empty($results['denda'])) : ?>
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header d-flex align-items-center bg-white border-bottom py-3">
                    <i class="bx bx-wallet me-2 fs-4 text-danger"></i>
                    <h5 class="mb-0 fw-bold">Tagihan Denda</h5>
                </div>
                <div class="list-group list-group-flush">
                    <?php foreach ($results['denda'] as $d) : ?>
                    <div class="list-group-item d-flex align-items-center justify-content-between py-3 border-start border-danger border-3">
                        <div>
                            <div class="fw-bold text-dark mb-0"><?= esc($d['anggota']) ?></div>
                            <small class="text-muted">Rp <?= number_format($d['jumlah_denda'], 0, ',', '.') ?> | <?= esc($d['keterangan']) ?></small>
                        </div>
                        <span class="badge bg-<?= ($d['status_bayar'] == 'lunas') ? 'success' : 'danger' ?> rounded-pill">
                            <?= strtoupper($d['status_bayar']) ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>

    <!-- Empty State -->
    <?php if (empty($results['buku']) && empty($results['users']) && empty($results['anggota']) && empty($results['peminjaman']) && empty($results['denda'])) : ?>
    <div class="card border-0 shadow-sm py-5">
        <div class="card-body text-center py-5">
            <div class="mb-4">
                <i class="bx bx-search-alt display-1 text-muted opacity-25"></i>
            </div>
            <h3 class="text-dark fw-bold">Tidak Menemukan Apapun</h3>
            <p class="text-muted mx-auto mb-4" style="max-width: 400px;">Kami sudah mencari di seluruh database (Buku, User, Anggota, Pinjaman, dan Denda) tapi tidak ada hasil untuk "<?= esc($keyword) ?>".</p>
            <div class="d-flex justify-content-center gap-2">
                <a href="<?= base_url() ?>" class="btn btn-primary">Kembali ke Beranda</a>
                <button onclick="document.getElementById('nav-search-input').focus()" class="btn btn-outline-primary">Coba Kata Kunci Lain</button>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?= $this->endSection(); ?>

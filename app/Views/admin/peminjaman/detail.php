<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <span class="text-muted fw-light">Transaksi / <a href="<?= base_url('admin/peminjaman') ?>" class="text-muted">Peminjaman</a> /</span> Detail #<?= $peminjaman['id'] ?>
            </h4>
            <p class="text-muted mb-0">Informasi lengkap transaksi peminjaman buku</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-label-secondary" onclick="window.print()">
                <i class="bx bx-printer me-1"></i> Cetak
            </button>
            <a href="<?= base_url('admin/peminjaman') ?>" class="btn btn-primary">
                <i class="bx bx-chevron-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Status Header -->
    <div class="card mb-4 overflow-hidden border-0 shadow-sm">
        <?php 
            $statusClass = 'bg-label-warning';
            $statusText = 'DIPINJAM';
            $statusIcon = 'bx-book-open';
            
            if($peminjaman['status'] == 'diajukan_kembali') {
                $statusClass = 'bg-label-primary';
                $statusText = 'MENUNGGU VERIFIKASI';
                $statusIcon = 'bx-time';
            } elseif($peminjaman['status'] == 'dikembalikan') {
                $statusClass = 'bg-label-success';
                $statusText = 'TELAH DIKEMBALIKAN';
                $statusIcon = 'bx-check-double';
            }
        ?>
        <div class="card-body p-0">
            <div class="d-flex align-items-center p-4 <?= $statusClass ?>">
                <div class="avatar avatar-lg me-3">
                    <span class="avatar-initial rounded bg-white text-primary shadow-sm"><i class="bx <?= $statusIcon ?> fs-2"></i></span>
                </div>
                <div>
                    <h5 class="mb-0 fw-bold text-heading">Status: <?= $statusText ?></h5>
                    <small class="text-muted">ID Transaksi: <strong>#PMJ-<?= $peminjaman['id'] ?></strong> | Diperbarui: <?= date('d M Y H:i', strtotime($peminjaman['updated_at'] ?? $peminjaman['created_at'])) ?></small>
                </div>
                <?php if($peminjaman['status'] == 'dipinjam' && strtotime(date('Y-m-d')) > strtotime($peminjaman['tanggal_kembali'])): ?>
                    <div class="ms-auto">
                        <span class="badge bg-danger animate__animated animate__pulse animate__infinite">TERLAMBAT</span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Peminjam Info -->
        <div class="col-xl-4 col-lg-5 mb-4">
            <div class="card h-100 shadow-sm">
                <div class="card-header border-bottom d-flex align-items-center py-3">
                    <h5 class="card-title mb-0">Profil Peminjam</h5>
                </div>
                <div class="card-body py-4">
                    <div class="text-center mb-4">
                        <div class="avatar avatar-xl mx-auto mb-3">
                            <span class="avatar-initial rounded-circle bg-label-primary fs-2"><?= strtoupper(substr($peminjaman['name'], 0, 1)) ?></span>
                        </div>
                        <h5 class="mb-1"><?= esc($peminjaman['name']) ?></h5>
                        <span class="badge bg-label-secondary">NIS: <?= esc($peminjaman['nis']) ?></span>
                    </div>

                    <div class="info-container">
                        <ul class="list-unstyled">
                            <li class="mb-3 d-flex align-items-center">
                                <i class="bx bx-calendar-event me-2 text-primary"></i>
                                <span class="fw-semibold me-2">Tgl Pinjam:</span>
                                <span><?= date('d M Y', strtotime($peminjaman['tanggal_pinjam'])) ?></span>
                            </li>
                            <li class="mb-3 d-flex align-items-center">
                                <i class="bx bx-calendar-check me-2 text-warning"></i>
                                <span class="fw-semibold me-2">Tenggat:</span>
                                <span><?= date('d M Y', strtotime($peminjaman['tanggal_kembali'])) ?></span>
                            </li>
                            <li class="mb-3 d-flex align-items-center border-top pt-3">
                                <i class="bx bx-info-circle me-2 text-info"></i>
                                <span class="fw-semibold me-2">Status Saat Ini:</span>
                                <span class="text-capitalize"><?= str_replace('_', ' ', $peminjaman['status']) ?></span>
                            </li>
                        </ul>
                    </div>

                    <?php if($peminjaman['status'] == 'dipinjam' && user()->role === 'petugas'): ?>
                        <div class="d-grid mt-4">
                            <a href="<?= base_url('admin/peminjaman/kembali/' . $peminjaman['id']) ?>" class="btn btn-primary d-flex align-items-center justify-content-center">
                                <i class="bx bx-check-double me-1"></i> Proses Pengembalian
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Book List -->
        <div class="col-xl-8 col-lg-7">
            <div class="card h-100 shadow-sm">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center py-3">
                    <h5 class="card-title mb-0">Daftar Buku Dipinjam</h5>
                    <span class="badge bg-label-info"><?= count($detail) ?> Judul</span>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th width="50">No</th>
                                <th>Informasi Buku</th>
                                <th class="text-center">Kode Unit</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <?php $no = 1; foreach($detail as $d): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-3 bg-label-secondary rounded">
                                                <i class="bx bx-book"></i>
                                            </div>
                                            <div class="d-flex flex-column">
                                                <span class="fw-bold text-heading"><?= esc($d['judul']) ?></span>
                                                <small class="text-muted">Kategori: Literature</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-label-primary fw-bold">#<?= esc($d['kode_buku']) ?></span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="card-body border-top bg-light">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-muted small mb-0"><strong>Catatan Petugas:</strong><br>Pastikan buku dikembalikan dalam keadaan baik sesuai dengan catatan saat peminjaman.</p>
                        </div>
                        <div class="col-md-6 text-md-end mt-3 mt-md-0">
                            <span class="text-muted small">Dicetak otomatis oleh Sistem Perpustakaan Digital</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .btn, .sidebar, .layout-navbar, .footer { display: none !important; }
    .container-p-y { padding: 0 !important; }
    .card { border: 1px solid #ddd !important; box-shadow: none !important; }
    .layout-page { padding: 0 !important; }
}
</style>
<?= $this->endSection(); ?>

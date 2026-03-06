<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">
        <span class="text-muted fw-light">Anggota /</span> Rekap & Detail
    </h4>

    <div class="row">
        <!-- Profil Singkat -->
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <?php $fotoDas = isset($anggota['foto']) && $anggota['foto'] != 'default.png' ? base_url('img/profil/' . $anggota['foto']) : base_url('assets/img/avatars/1.png'); ?>
                    <img src="<?= $fotoDas ?>" alt="user-avatar" class="d-block rounded-circle mx-auto mb-3" style="width: 100px; height: 100px; object-fit: cover;" />
                    <h5 class="mb-1 text-primary fw-bold"><?= esc($anggota['name']) ?></h5>
                    <span class="badge bg-label-info mb-3">NIS: <?= esc($anggota['nis']) ?></span>
                    
                    <ul class="list-group list-group-flush text-start mt-2">
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold"><i class="bx bx-buildings text-muted me-1"></i> Kelas</span>
                            <span><?= esc($anggota['kelas']) ?></span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold"><i class="bx bx-phone text-muted me-1"></i> Nomor HP</span>
                            <span><?= esc($anggota['no_hp']) ?></span>
                        </li>
                        <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <span class="fw-semibold"><i class="bx bx-map text-muted me-1"></i> Alamat</span>
                            <span class="text-end" style="max-width: 150px;"><?= esc($anggota['alamat']) ?></span>
                        </li>
                    </ul>
                    
                    <a href="<?= base_url('admin/anggota') ?>" class="btn btn-outline-secondary w-100 mt-4">
                        <i class="bx bx-arrow-back me-1"></i> Kembali
                    </a>
                </div>
            </div>
        </div>

        <!-- Rekap Data (Tabs) -->
        <div class="col-md-8">
            <div class="nav-align-top mb-4">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item">
                        <button type="button" class="nav-link active" role="tab" data-bs-toggle="tab" data-bs-target="#navs-peminjaman" aria-controls="navs-peminjaman" aria-selected="true">
                            <i class="bx bx-book-reader me-1"></i> Riwayat Pinjaman
                            <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-label-primary ms-1"><?= count($peminjaman) ?></span>
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="nav-link" role="tab" data-bs-toggle="tab" data-bs-target="#navs-denda" aria-controls="navs-denda" aria-selected="false">
                            <i class="bx bx-money me-1"></i> Rekap Denda
                            <?php 
                                $unpaid = count(array_filter($denda, function($d) { return $d['status_bayar'] !== 'lunas'; }));
                            ?>
                            <?php if($unpaid > 0): ?>
                            <span class="badge rounded-pill badge-center h-px-20 w-px-20 bg-danger ms-1"><?= $unpaid ?></span>
                            <?php endif; ?>
                        </button>
                    </li>
                </ul>
                <div class="tab-content">
                    <!-- Tab Peminjaman -->
                    <div class="tab-pane fade show active" id="navs-peminjaman" role="tabpanel">
                        <div class="table-responsive text-nowrap rounded">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID</th>
                                        <th>Tgl Pinjam</th>
                                        <th>Tgl Kembali</th>
                                        <th>Status</th>
                                        <th>Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($peminjaman) > 0): ?>
                                        <?php foreach($peminjaman as $p): ?>
                                        <tr>
                                            <td><span class="fw-medium text-primary">#PMJ-<?= esc($p['id']) ?></span></td>
                                            <td><?= date('d M Y', strtotime($p['tanggal_pinjam'])) ?></td>
                                            <td><?= date('d M Y', strtotime($p['tanggal_kembali'])) ?></td>
                                            <td>
                                                <?php if($p['status'] == 'dipinjam'): ?>
                                                    <span class="badge bg-label-warning">Dipinjam</span>
                                                <?php elseif($p['status'] == 'dikembalikan'): ?>
                                                    <span class="badge bg-label-success">Selesai</span>
                                                <?php elseif($p['status'] == 'diajukan_kembali'): ?>
                                                    <span class="badge bg-label-primary">Dicek Petugas</span>
                                                <?php elseif($p['status'] == 'diajukan'): ?>
                                                    <span class="badge bg-label-secondary">Diajukan</span>
                                                <?php elseif($p['status'] == 'ditolak'): ?>
                                                    <span class="badge bg-label-danger">Ditolak</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <a href="<?= base_url('admin/peminjaman/detail/' . $p['id']) ?>" class="btn btn-xs btn-outline-info">Lihat Detail</a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" class="text-center">Belum ada riwayat peminjaman buku.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    <!-- Tab Denda -->
                    <div class="tab-pane fade" id="navs-denda" role="tabpanel">
                        <div class="table-responsive text-nowrap rounded">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>ID Peminjaman</th>
                                        <th>Keterangan Denda</th>
                                        <th>Jumlah Tagihan</th>
                                        <th>Status Pembayaran</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if(count($denda) > 0): ?>
                                        <?php foreach($denda as $d): ?>
                                        <tr>
                                            <td>
                                                <a href="<?= base_url('admin/peminjaman/detail/' . $d['peminjaman_id']) ?>" class="text-primary fw-medium">
                                                    #PMJ-<?= esc($d['peminjaman_id']) ?>
                                                </a>
                                            </td>
                                            <td style="max-width: 15rem; white-space: normal;"><?= esc($d['keterangan'] ?? 'Terlambat') ?></td>
                                            <td class="fw-bold text-danger">Rp <?= number_format($d['jumlah_denda'], 0, ',', '.') ?></td>
                                            <td>
                                                <?php if($d['status_bayar'] == 'lunas'): ?>
                                                    <span class="badge bg-success"><i class="bx bx-check-circle me-1"></i> Lunas</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger"><i class="bx bx-x-circle me-1"></i> Belum Lunas</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="4" class="text-center">Anggota ini tidak memiliki catatan denda.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

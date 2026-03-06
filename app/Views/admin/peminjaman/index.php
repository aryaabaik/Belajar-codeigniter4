<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><?= $title; ?></h4>
            <p class="text-muted mb-0">Kelola semua transaksi peminjaman buku perpustakaan</p>
        </div>
        <div class="d-flex gap-2">
            <?php if(user()->role === 'petugas'): ?>
            <a href="<?= base_url('admin/peminjaman/pengajuan') ?>" class="btn btn-label-warning">
                <i class="bx bx-bell me-1"></i> Pengajuan
            </a>
            <a href="<?= base_url('admin/peminjaman/create') ?>" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Unit Baru
            </a>
            <?php endif; ?>
        </div>
    </div>

    <?php
        $totalActive = 0;
        $totalOverdue = 0;
        $totalPending = 0;
        $totalRusak = 0;
        
        foreach($peminjaman as $p) {
            if($p['status'] === 'dipinjam') {
                $totalActive++;
                if(strtotime(date('Y-m-d')) > strtotime($p['tanggal_kembali'])) $totalOverdue++;
            }
            if($p['status'] === 'diajukan_kembali') {
                $totalPending++;
                if(isset($laporanMap[$p['id']])) $totalRusak++;
            }
        }
    ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card card-border-shadow-primary h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2 pb-1">
                        <div class="avatar me-2">
                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-book-open"></i></span>
                        </div>
                        <h4 class="ms-1 mb-0"><?= $totalActive ?></h4>
                    </div>
                    <p class="mb-1">Sedang Dipinjam</p>
                    <p class="mb-0">
                        <span class="fw-medium me-1">Aktif</span>
                        <small class="text-muted">saat ini</small>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card card-border-shadow-danger h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2 pb-1">
                        <div class="avatar me-2">
                            <span class="avatar-initial rounded bg-label-danger"><i class="bx bx-time-five"></i></span>
                        </div>
                        <h4 class="ms-1 mb-0"><?= $totalOverdue ?></h4>
                    </div>
                    <p class="mb-1">Terlambat</p>
                    <p class="mb-0">
                        <span class="fw-medium me-1 text-danger">Butuh Tindakan</span>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card card-border-shadow-warning h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2 pb-1">
                        <div class="avatar me-2">
                            <span class="avatar-initial rounded bg-label-warning"><i class="bx bx-git-pull-request"></i></span>
                        </div>
                        <h4 class="ms-1 mb-0"><?= $totalPending ?></h4>
                    </div>
                    <p class="mb-1">Pengajuan Kembali</p>
                    <p class="mb-0">
                        <span class="fw-medium me-1">Menunggu</span>
                        <small class="text-muted">verifikasi</small>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card card-border-shadow-info h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2 pb-1">
                        <div class="avatar me-2">
                            <span class="avatar-initial rounded bg-label-info"><i class="bx bx-check-shield"></i></span>
                        </div>
                        <h4 class="ms-1 mb-0"><?= count($peminjaman) ?></h4>
                    </div>
                    <p class="mb-1">Total Transaksi</p>
                    <p class="mb-0">
                        <span class="fw-medium me-1">Kumulatif</span>
                        <small class="text-muted">riwayat</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <?php if($totalRusak > 0): ?>
    <div class="alert alert-danger d-flex align-items-center mb-4 shadow-sm py-3" role="alert">
        <span class="badge badge-center rounded-pill bg-danger me-3"><i class="bx bx-error-alt fs-4"></i></span>
        <div class="d-flex flex-column ps-1">
            <h6 class="alert-heading d-flex align-items-center fw-bold mb-1">Peringatan Kerusakan Buku!</h6>
            <span>Ada <strong><?= $totalRusak ?> pengajuan</strong> dengan laporan kondisi buku <strong>RUSAK</strong>. Harap periksa fisik buku sebelum konfirmasi.</span>
        </div>
        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Riwayat & Transaksi Aktif</h5>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="cardOpt3" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="bx bx-filter-alt me-1"></i> Filter Status
                </button>
                <div class="dropdown-menu dropdown-menu-end" aria-labelledby="cardOpt3">
                    <a class="dropdown-item" href="javascript:void(0);">Semua</a>
                    <a class="dropdown-item" href="javascript:void(0);">Dipinjam</a>
                    <a class="dropdown-item" href="javascript:void(0);">Terlambat</a>
                    <a class="dropdown-item" href="javascript:void(0);">Selesai</a>
                </div>
            </div>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">No. Pinjam</th>
                        <th>Peminjam</th>
                        <th>Periode</th>
                        <th>Sisa Waktu</th>
                        <th>Status</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php if (count($peminjaman) > 0) : ?>
                        <?php foreach ($peminjaman as $row) : ?>
                            <?php 
                                $hasRusak = isset($laporanMap[$row['id']]); 
                                $isTerlambat = ($row['status'] == 'dipinjam' && strtotime(date('Y-m-d')) > strtotime($row['tanggal_kembali']));
                                
                                // Hitung sisa hari
                                $tglSekarang = new DateTime(date('Y-m-d'));
                                $tglKembali = new DateTime($row['tanggal_kembali']);
                                $diff = $tglSekarang->diff($tglKembali);
                                $daysRemaining = $diff->days;
                                $isPast = $diff->invert;
                            ?>
                            <tr class="<?= ($row['status'] == 'diajukan_kembali' && $hasRusak) ? 'bg-label-danger' : '' ?>">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs me-2">
                                            <span class="avatar-initial rounded-circle bg-label-secondary">#</span>
                                        </div>
                                        <span class="fw-bold text-heading"><?= esc($row['id']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center user-name">
                                        <div class="avatar-wrapper">
                                            <div class="avatar avatar-sm me-3">
                                                <span class="avatar-initial rounded-circle bg-label-<?= ['primary', 'success', 'danger', 'info', 'warning'][rand(0, 4)] ?>">
                                                    <?= strtoupper(substr($row['name'], 0, 1)) ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold text-heading"><?= esc($row['name']) ?></span>
                                            <small class="text-muted"><?= esc($row['nis']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <small class="text-muted mb-1">Masa Pinjam:</small>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-label-secondary me-1"><?= date('d M', strtotime($row['tanggal_pinjam'])) ?></span>
                                            <i class="bx bx-right-arrow-alt text-muted"></i>
                                            <span class="badge bg-label-secondary ms-1"><?= date('d M Y', strtotime($row['tanggal_kembali'])) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if($row['status'] == 'dipinjam'): ?>
                                        <?php if($isPast && $daysRemaining > 0): ?>
                                            <span class="text-danger fw-bold"><i class="bx bx-up-arrow-circle me-1"></i>+<?= $daysRemaining ?> Hari</span>
                                        <?php elseif($daysRemaining == 0): ?>
                                            <span class="text-warning fw-bold"><i class="bx bx-alarm me-1"></i>Hari Ini</span>
                                        <?php else: ?>
                                            <span class="text-success fw-bold"><?= $daysRemaining ?> Hari lagi</span>
                                        <?php endif; ?>
                                    <?php elseif($row['status'] == 'diajukan_kembali'): ?>
                                        <span class="badge bg-label-info">Checking...</span>
                                    <?php else: ?>
                                        <span class="text-muted">---</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if($row['status'] == 'dipinjam'): ?>
                                        <span class="badge bg-label-<?= $isTerlambat ? 'danger' : 'warning' ?> rounded-pill">
                                            <?= $isTerlambat ? 'Terlambat' : 'Dipinjam' ?>
                                        </span>
                                    <?php elseif($row['status'] == 'diajukan_kembali'): ?>
                                        <span class="badge bg-label-primary rounded-pill">Verifikasi</span>
                                        <?php if($hasRusak): ?>
                                            <span class="badge badge-center rounded-pill bg-danger ms-1" title="Ada Laporan Kerusakan"><i class="bx bx-error-alt"></i></span>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <span class="badge bg-label-success rounded-pill">Selesai</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center pe-4">
                                    <div class="d-inline-block">
                                        <a href="javascript:;" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></a>
                                        <div class="dropdown-menu dropdown-menu-end m-0">
                                            <a href="<?= base_url('admin/peminjaman/detail/' . $row['id']) ?>" class="dropdown-item"><i class="bx bx-show me-2"></i> Lihat Detail</a>
                                            <?php if(in_array($row['status'], ['dipinjam', 'diajukan_kembali']) && user()->role === 'petugas'): ?>
                                                <div class="dropdown-divider"></div>
                                                <a href="<?= base_url('admin/peminjaman/kembali/' . $row['id']) ?>" class="dropdown-item <?= $hasRusak ? 'text-danger' : 'text-primary' ?>">
                                                    <i class="bx <?= $hasRusak ? 'bx-error-circle' : 'bx-check-double' ?> me-2"></i> <?= $hasRusak ? 'Proses Kerusakan' : 'Selesaikan' ?>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="empty-state-icon bg-label-secondary mb-3">
                                        <i class="bx bx-folder-open fs-1"></i>
                                    </div>
                                    <h5 class="mb-1">Belum ada data peminjaman</h5>
                                    <p class="text-muted">Semua transaksi peminjaman akan muncul di sini.</p>
                                    <a href="<?= base_url('admin/peminjaman/create') ?>" class="btn btn-primary mt-2">Buat Peminjaman Pertama</a>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.card-border-shadow-primary { border-bottom: 3px solid #696cff; }
.card-border-shadow-danger { border-bottom: 3px solid #ff3e1d; }
.card-border-shadow-warning { border-bottom: 3px solid #ffab00; }
.card-border-shadow-info { border-bottom: 3px solid #03c3ec; }

.empty-state-icon {
    width: 80px;
    height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    margin: 0 auto;
}

.table th {
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 1px;
    font-weight: 600;
}
</style>
<?= $this->endSection(); ?>


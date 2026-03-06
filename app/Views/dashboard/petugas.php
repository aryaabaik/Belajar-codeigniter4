<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<style>
    /* Premium Staff Dashboard Styles */
    .staff-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        border-radius: 20px;
        padding: 2rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .staff-banner::after {
        content: '';
        position: absolute;
        top: -100px;
        right: -100px;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    .alert-glass {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: 12px;
    }
    .metric-card {
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        transition: all 0.25s;
        background: #fff;
    }
    .metric-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 20px -5px rgba(0,0,0,0.05);
    }
    .action-button {
        transition: all 0.2s;
        border-radius: 12px;
        padding: 0.8rem 1rem;
    }
    .action-button:hover {
        transform: translateX(5px);
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <!-- 1. Operational Banner -->
    <div class="staff-banner text-white">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <h3 class="text-white fw-bold mb-2">Hello, Staff Control! 👋</h3>
                <p class="text-white-50 mb-3 opacity-75">Sistem sirkulasi terpantau aktif. Silakan tinjau antrean pengajuan di bawah ini.</p>
                
                <div class="d-flex gap-2">
                    <?php if($pengajuan_baru > 0): ?>
                        <div class="badge alert-glass px-3 py-2 d-flex align-items-center">
                            <i class="bx bx-bell-plus me-2 text-warning"></i>
                            <span><?= $pengajuan_baru ?> Pengajuan Baru</span>
                        </div>
                    <?php endif; ?>
                    <?php if($pengembalian_baru > 0): ?>
                        <div class="badge alert-glass px-3 py-2 d-flex align-items-center">
                            <i class="bx bx-refresh me-2 text-info"></i>
                            <span><?= $pengembalian_baru ?> Perlu Cek Fisik</span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5 text-lg-end mt-4 mt-lg-0">
                <a href="<?= base_url('admin/peminjaman/pengajuan') ?>" class="btn btn-warning px-4 py-2 fw-bold shadow-sm">
                    <i class="bx bxs-check-shield me-2"></i> Proses Antrean
                </a>
            </div>
        </div>
    </div>

    <!-- 2. Operational Metrics -->
    <div class="row mb-4">
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card metric-card shadow-sm p-3">
                <div class="d-flex align-items-center mb-3">
                    <div class="avatar bg-label-success p-2 rounded-3 me-3">
                        <i class="bx bx-bookmark-check fs-3"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Active Loans</small>
                        <h4 class="fw-bold mb-0 text-dark"><?= $peminjaman_aktif ?></h4>
                    </div>
                </div>
                <div class="progress" style="height: 4px;">
                    <div class="progress-bar bg-success" style="width: 75%"></div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card metric-card shadow-sm p-3 border-start border-warning border-3">
                <div class="d-flex align-items-center">
                    <div class="avatar bg-label-warning p-2 rounded-3 me-3">
                        <i class="bx bx-time-five fs-3"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Overdue Books</small>
                        <h4 class="fw-bold mb-0 text-dark"><?= $jatuh_tempo ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card metric-card shadow-sm p-3 border-start border-danger border-3">
                <div class="d-flex align-items-center">
                    <div class="avatar bg-label-danger p-2 rounded-3 me-3">
                        <i class="bx bx-wallet fs-3"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Pending Fines</small>
                        <h4 class="fw-bold mb-0 text-dark"><?= $denda_pending ?></h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3 mb-4">
            <div class="card metric-card shadow-sm p-3">
                <div class="d-flex align-items-center">
                    <div class="avatar bg-label-info p-2 rounded-3 me-3">
                        <i class="bx bx-user-plus fs-3"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">New Members</small>
                        <h4 class="fw-bold mb-0 text-dark"><?= $anggota_baru ?></h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 3. Logs & Quick Access -->
    <div class="row">
        <!-- Daily Activities -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-black text-dark">Daily Log <span class="text-muted small fw-normal ms-2"><?= date('D, d M Y') ?></span></h5>
                    <div class="dropdown">
                        <button class="btn p-0" type="button" data-bs-toggle="dropdown"><i class="bx bx-dots-vertical-rounded"></i></button>
                        <div class="dropdown-menu dropdown-menu-end"><a class="dropdown-item" href="javascript:void(0);">Export CSV</a></div>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-muted">
                                <th class="ps-4">Transaction</th>
                                <th>Borrower</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Manage</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($peminjaman_hari_ini)): ?>
                                <?php foreach($peminjaman_hari_ini as $pl): ?>
                                <tr>
                                    <td class="ps-4 py-3"><span class="fw-bold text-primary">#PMJ-<?= $pl['id'] ?></span></td>
                                    <td><span class="text-dark fw-medium"><?= esc($pl['name']) ?></span></td>
                                    <td>
                                        <?php 
                                            $st = $pl['status'];
                                            $badge = ($st == 'dipinjam') ? 'warning' : (($st == 'diajukan') ? 'secondary' : (($st == 'diajukan_kembali') ? 'info' : 'success'));
                                            $icon = ($st == 'dipinjam') ? 'bx-time' : (($st == 'diajukan') ? 'bx-plus-circle' : (($st == 'diajukan_kembali') ? 'bx-search-alt' : 'bx-check-double'));
                                        ?>
                                        <span class="badge bg-label-<?= $badge ?> rounded-pill px-3 py-2">
                                            <i class="bx <?= $icon ?> me-1"></i> <?= strtoupper($st) ?>
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="<?= base_url('admin/peminjaman/detail/' . $pl['id']) ?>" class="btn btn-sm btn-outline-primary rounded-circle">
                                            <i class="bx bx-chevron-right"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted">No transactions found for today yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Launch -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-4">Quick Management</h5>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('admin/peminjaman') ?>" class="action-button btn btn-label-primary text-start border d-flex align-items-center">
                            <div class="bg-primary text-white p-2 rounded me-3"><i class="bx bx-barcode-reader"></i></div>
                            <div>
                                <div class="fw-bold text-dark">Sirkulasi Loket</div>
                                <small class="text-muted fs-tiny">Barcode check-in/out</small>
                            </div>
                        </a>
                        <a href="<?= base_url('admin/anggota/create') ?>" class="action-button btn btn-label-info text-start border d-flex align-items-center">
                            <div class="bg-info text-white p-2 rounded me-3"><i class="bx bx-user-plus"></i></div>
                            <div>
                                <div class="fw-bold text-dark">New Member</div>
                                <small class="text-muted fs-tiny">Registration form</small>
                            </div>
                        </a>
                        <a href="<?= base_url('admin/buku') ?>" class="action-button btn btn-label-success text-start border d-flex align-items-center">
                            <div class="bg-success text-white p-2 rounded me-3"><i class="bx bx-book"></i></div>
                            <div>
                                <div class="fw-bold text-dark">Catalog Manager</div>
                                <small class="text-muted fs-tiny">Inventory & Stock</small>
                            </div>
                        </a>
                    </div>
                    
                    <!-- Maintenance Note -->
                    <div class="mt-5 p-3 bg-light rounded-3 border">
                        <div class="d-flex align-items-start">
                            <i class="bx bx-info-circle text-primary me-2 mt-1"></i>
                            <div>
                                <div class="fw-bold small">Petugas Tip:</div>
                                <p class="mb-0 small text-muted">Pastikan kondisi buku dicek sebelum melakukan verifikasi pengembalian untuk menghindari denda yang salah.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

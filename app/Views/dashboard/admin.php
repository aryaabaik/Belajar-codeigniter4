<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<style>
    /* Premium Dashboard Styles */
    .dashboard-header {
        background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
        border-radius: 16px;
        padding: 2.5rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    .dashboard-header::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.03);
        border-radius: 50%;
    }
    .stat-card {
        border: none;
        border-radius: 16px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        background: #fff;
        border: 1px solid #f1f5f9;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.04) !important;
    }
    .icon-box {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .table-modern thead th {
        background: #f8fafc;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        font-weight: 700;
        color: #64748b;
        border-top: none;
    }
    .table-modern tbody tr {
        transition: background 0.2s;
    }
    .table-modern tbody tr:hover {
        background: #f8fafc;
    }
    .badge-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <!-- 1. Hero Welcome Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="dashboard-header text-white mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <?php 
                            $hour = date('H');
                            $greeting = ($hour < 12) ? 'Good Morning' : (($hour < 17) ? 'Good Afternoon' : 'Good Evening');
                        ?>
                        <h2 class="text-white fw-bold mb-2"><?= $greeting ?>, Administrator! 👋</h2>
                        <p class="text-white-50 mb-0 opacity-75">
                            Status sistem saat ini <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 px-2 py-1 small">Optimal</span>. 
                            Anda memiliki kendali penuh atas <?= $countBooks ?> koleksi buku dan <?= $countAnggota ?> anggota aktif.
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end d-none d-md-block">
                        <button class="btn btn-primary shadow-sm px-4 py-2" onclick="location.reload()">
                            <i class="bx bx-refresh me-2"></i> Refresh Data
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 2. Statistics Grid -->
    <div class="row mb-5">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card shadow-sm h-100 p-3">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-box bg-label-primary">
                        <i class="bx bx-user fs-4 text-primary"></i>
                    </div>
                    <div class="ms-auto">
                        <span class="text-success small fw-bold">+12%</span>
                    </div>
                </div>
                <h6 class="text-muted fw-medium mb-1">Total Users</h6>
                <h3 class="fw-bold text-dark mb-0"><?= number_format($countUsers) ?></h3>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card shadow-sm h-100 p-3">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-box bg-label-success">
                        <i class="bx bx-book-open fs-4 text-success"></i>
                    </div>
                </div>
                <h6 class="text-muted fw-medium mb-1">Library Collection</h6>
                <h3 class="fw-bold text-dark mb-0"><?= number_format($countBooks) ?></h3>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card shadow-sm h-100 p-3">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-box bg-label-info">
                        <i class="bx bx-spreadsheet fs-4 text-info"></i>
                    </div>
                </div>
                <h6 class="text-muted fw-medium mb-1">Active Loans</h6>
                <h3 class="fw-bold text-dark mb-0"><?= number_format($countLending) ?></h3>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card stat-card shadow-sm h-100 p-3">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-box bg-label-danger">
                        <i class="bx bx-wallet-alt fs-4 text-danger"></i>
                    </div>
                </div>
                <h6 class="text-muted fw-medium mb-1">Total Revenue</h6>
                <h3 class="fw-bold text-dark mb-0">Rp <?= number_format($pendapatanDenda, 0, ',', '.') ?></h3>
            </div>
        </div>
    </div>

    <!-- 3. Recent Activity & Management -->
    <div class="row">
        <!-- Activity Table -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm rounded-4 h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                    <div>
                        <h5 class="mb-0 fw-bold">Recent Borrowing Session</h5>
                        <small class="text-muted">Monitoring aktivitas sirkulasi terbaru</small>
                    </div>
                    <a href="<?= base_url('admin/peminjaman') ?>" class="btn btn-sm btn-light text-primary fw-bold">View History</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Transaction ID</th>
                                <th>Borrower</th>
                                <th>Assigned Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($recentPeminjaman as $rp): ?>
                            <tr>
                                <td class="ps-4 py-3"><span class="fw-bold text-dark opacity-75">#PM-<?= str_pad($rp['id'], 4, '0', STR_PAD_LEFT) ?></span></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= esc($rp['anggota']) ?></div>
                                </td>
                                <td class="text-muted small"><?= date('D, d M Y', strtotime($rp['tanggal_pinjam'])) ?></td>
                                <td>
                                    <?php 
                                        $colors = [
                                            'dipinjam' => 'info',
                                            'diajukan' => 'warning',
                                            'diajukan_kembali' => 'primary',
                                            'kembali' => 'success',
                                            'terlambat' => 'danger'
                                        ];
                                        $label = $colors[$rp['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-label-<?= $label ?> py-2 px-3 rounded-pill" style="min-width: 90px;">
                                        <?= strtoupper($rp['status']) ?>
                                    </span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Access -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm rounded-4 bg-label-primary border-start border-primary border-5 h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Quick Management Hub</h5>
                    <p class="text-muted small mb-4">Akses cepat ke modul sirkulasi dan inventaris perpustakaan.</p>
                    
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('admin/peminjaman/create') ?>" class="btn btn-primary d-flex align-items-center justify-content-between py-2">
                            <span>Register New Loan</span>
                            <i class="bx bx-plus-circle"></i>
                        </a>
                        <a href="<?= base_url('admin/buku/create') ?>" class="btn btn-white bg-white border d-flex align-items-center justify-content-between py-2">
                            <span class="text-dark">Add Book Entry</span>
                            <i class="bx bx-layer text-primary"></i>
                        </a>
                        <a href="<?= base_url('admin/denda') ?>" class="btn btn-white bg-white border d-flex align-items-center justify-content-between py-2">
                            <span class="text-dark">Financial Report</span>
                            <i class="bx bx-bar-chart-alt text-danger"></i>
                        </a>
                    </div>

                    <div class="mt-4 pt-4 border-top border-primary border-opacity-10">
                        <div class="d-flex align-items-center">
                            <div class="avatar avatar-sm me-2">
                                <span class="avatar-initial rounded-circle bg-primary"><i class="bx bx-support"></i></span>
                            </div>
                            <div>
                                <h6 class="mb-0 small fw-bold">System Support</h6>
                                <p class="mb-0 x-small text-muted">V 2.5.0 - Enterprise Edition</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

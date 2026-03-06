<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<style>
    /* Premium Member Dashboard Styles */
    .member-welcome-banner {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
        border-radius: 24px;
        padding: 3rem;
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    .member-welcome-banner::before {
        content: '';
        position: absolute;
        top: -10%;
        left: -5%;
        width: 300px;
        height: 300px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        filter: blur(40px);
    }
    .stat-glass-card {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        border-radius: 16px;
        padding: 1.5rem;
        color: white;
        transition: transform 0.3s;
    }
    .stat-glass-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.2);
    }
    .book-card {
        border: none;
        border-radius: 18px;
        background: #fff;
        transition: all 0.3s;
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }
    .book-card:hover {
        transform: scale(1.03);
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
    }
    .book-card-img {
        height: 180px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #e2e8f0;
    }
    .denda-alert-premium {
        background: #fff5f5;
        border-left: 4px solid #feb2b2;
        border-radius: 12px;
        padding: 1.25rem;
    }
    .denda-success-premium {
        background: #f0fff4;
        border-left: 4px solid #9ae6b4;
        border-radius: 12px;
        padding: 1.25rem;
    }
</style>

<div class="container-xxl flex-grow-1 container-p-y">
    <!-- 1. Hero Welcome & Stats -->
    <div class="member-welcome-banner text-white">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-4 mb-lg-0">
                <span class="badge bg-white bg-opacity-20 text-white mb-3 px-3 py-2 rounded-pill small fw-bold text-uppercase">Member Dashboard</span>
                <h1 class="text-white fw-black mb-2">Hello, <?= user()->username ?>! ✨</h1>
                <p class="text-white-50 opacity-80 mb-0 fs-5">Selamat datang kembali di pusat literasi digital Anda. Siap untuk petualangan buku berikutnya?</p>
            </div>
            <div class="col-lg-5">
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-glass-card text-center">
                            <i class="bx bx-book-reader fs-2 mb-2"></i>
                            <div class="fs-3 fw-bold"><?= $aktifCount ?></div>
                            <div class="small opacity-75">Reading Now</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-glass-card text-center">
                            <i class="bx bx-check-double fs-2 mb-2"></i>
                            <div class="fs-3 fw-bold"><?= $selesaiCount ?></div>
                            <div class="small opacity-75">Completed</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- 2. Main Content (Left) -->
        <div class="col-lg-8">
            <!-- Recommendation Section -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h5 class="mb-0 fw-bold text-dark">Koleksi Terbaru Untukmu</h5>
                <a href="<?= base_url('anggota/katalog') ?>" class="btn btn-sm btn-label-primary px-3">Eksplorasi Katalog</a>
            </div>

            <div class="row g-4 mb-5">
                <?php if(!empty($bukuRekomendasi)): ?>
                    <?php foreach($bukuRekomendasi as $br): ?>
                        <div class="col-md-3 col-6">
                            <a href="<?= base_url('anggota/katalog/detail/' . $br['id']) ?>" class="text-decoration-none">
                                <div class="card book-card h-100 shadow-sm border-0">
                                    <div class="book-card-img">
                                        <i class="bx bxs-book-alt display-4 opacity-10"></i>
                                    </div>
                                    <div class="card-body p-3">
                                        <h6 class="card-title text-dark fw-bold mb-1 text-truncate" title="<?= esc($br['judul']) ?>"><?= esc($br['judul']) ?></h6>
                                        <p class="text-muted small mb-0 text-truncate"><?= esc($br['pengarang']) ?></p>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center py-5">
                        <i class="bx bx-loader-alt bx-spin text-muted fs-1 mb-2"></i>
                        <p class="text-muted">Stay tuned for new arrivals...</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Active Loans Table -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold"><i class="bx bx-history me-2 text-primary"></i>Aktivitas Pinjaman</h5>
                    <a href="<?= base_url('anggota/riwayat') ?>" class="btn btn-sm btn-light">Lihat Semua</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="small text-uppercase text-muted">
                                <th class="ps-4">Book Information</th>
                                <th>Due Date</th>
                                <th class="text-end pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($myLendings as $row): ?>
                            <tr>
                                <td class="ps-4 py-3">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-sm me-3 bg-label-primary p-1 rounded">
                                            <i class="bx bx-book"></i>
                                        </div>
                                        <div class="fw-bold text-dark"><?= esc($row->judul) ?></div>
                                    </div>
                                </td>
                                <td class="text-muted"><?= date('d M Y', strtotime($row->tanggal_kembali ?? $row->tanggal_pinjam)) ?></td>
                                <td class="text-end pe-4">
                                    <?php 
                                        $st = $row->status;
                                        $st_label = [
                                            'dipinjam' => ['bg-warning', 'Dipinjam'],
                                            'diajukan' => ['bg-secondary', 'Pending'],
                                            'diajukan_kembali' => ['bg-info', 'Ditinjau'],
                                            'kembali' => ['bg-success', 'Selesai'],
                                            'ditolak' => ['bg-danger', 'Ditolak']
                                        ];
                                        $lb = $st_label[$st] ?? ['bg-dark', $st];
                                    ?>
                                    <span class="badge <?= $lb[0] ?> bg-glow rounded-pill px-3"><?= $lb[1] ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($myLendings)): ?>
                            <tr><td colspan="3" class="text-center py-5 text-muted">Mulai pinjam buku pertamamu hari ini!</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- 3. Sidebar Info (Right) -->
        <div class="col-lg-4">
            <!-- Denda Hub -->
            <?php if($totalDenda > 0): ?>
                <div class="denda-alert-premium mb-4 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div class="avatar bg-danger bg-opacity-10 p-2 rounded-circle me-3">
                            <i class="bx bx-error-alt text-danger fs-4"></i>
                        </div>
                        <h6 class="mb-0 fw-bold text-danger">Peringatan Tagihan</h6>
                    </div>
                    <div class="mb-3">
                        <span class="text-muted small d-block mb-1">Total Tunggakan:</span>
                        <h3 class="text-danger fw-black mb-0">Rp <?= number_format($totalDenda, 0, ',', '.') ?></h3>
                    </div>
                    <p class="text-muted small mb-4 lh-sm">Selesaikan pembayaran di loket petugas agar akun Anda tetap aktif untuk peminjaman berikutnya.</p>
                    <a href="<?= base_url('anggota/denda') ?>" class="btn btn-danger w-100 rounded-pill fw-bold">Rincian Tagihan</a>
                </div>
            <?php else: ?>
                <div class="denda-success-premium mb-4 shadow-sm text-center py-4">
                    <div class="avatar bg-success bg-opacity-10 p-3 rounded-circle mx-auto mb-3" style="width: 60px; height: 60px;">
                        <i class="bx bx-check-double text-success fs-2"></i>
                    </div>
                    <h5 class="fw-bold text-success mb-1">Akun Bersih!</h5>
                    <p class="text-muted small mb-0 px-4">Kamu sangat disiplin. Akunmu bebas dari segala bentuk denda per hari ini.</p>
                </div>
            <?php endif; ?>

            <!-- Quick Access Links -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">Quick Navigation</h6>
                    <div class="list-group list-group-flush">
                        <a href="<?= base_url('anggota/profil') ?>" class="list-group-item list-group-item-action border-0 px-0 d-flex align-items-center">
                            <i class="bx bx-user-circle me-3 fs-5 text-primary"></i> 
                            <span>Profil Lengkap</span>
                            <i class="bx bx-chevron-right ms-auto text-muted"></i>
                        </a>
                        <a href="<?= base_url('anggota/katalog') ?>" class="list-group-item list-group-item-action border-0 px-0 d-flex align-items-center">
                            <i class="bx bx-search-alt me-3 fs-5 text-info"></i> 
                            <span>Cari Koleksi Buku</span>
                            <i class="bx bx-chevron-right ms-auto text-muted"></i>
                        </a>
                        <a href="<?= base_url('anggota/riwayat') ?>" class="list-group-item list-group-item-action border-0 px-0 d-flex align-items-center">
                            <i class="bx bx-book-bookmark me-3 fs-5 text-warning"></i> 
                            <span>Riwayat Pinjaman</span>
                            <i class="bx bx-chevron-right ms-auto text-muted"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Library Quote of the Day -->
            <div class="card border-0 bg-dark rounded-4 text-white overflow-hidden shadow-lg">
                <div class="card-body p-4 position-relative">
                    <i class="bx bxs-quote-left display-1 position-absolute top-0 end-0 opacity-10" style="margin-right: -20px; margin-top: -20px;"></i>
                    <h6 class="text-white-50 small mb-2 text-uppercase fw-bold">Quote of the day</h6>
                    <p class="fs-5 fw-medium mb-3">"Membaca adalah jendela dunia, dan perpustakaan adalah kuncinya."</p>
                    <div class="d-flex align-items-center">
                        <div class="bg-primary px-2 rounded x-small me-2">Librarian</div>
                        <span class="small opacity-50">Antigravity AI</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

        <?php
        $db = \Config\Database::connect();
        $notifications = [];

        if (logged_in()) {
            if (in_groups('anggota')) {
                $anggota = $db->table('anggota')->where('user_id', user_id())->get()->getRow();
                if ($anggota) {
                    $dueBooks = $db->table('peminjaman')
                                   ->where('anggota_id', $anggota->id)
                                   ->where('status', 'dipinjam')
                                   ->where('tanggal_kembali <=', date('Y-m-d', strtotime('+2 days')))
                                   ->get()->getResultArray();
                    foreach($dueBooks as $dbk) {
                        $notifications[] = ['title' => 'Deadline Kembali', 'icon' => 'bx-calendar-exclamation', 'color' => 'text-warning'];
                    }
                }
            } else {
                $pending = $db->table('peminjaman')->where('status', 'diajukan')->countAllResults();
                if ($pending > 0) $notifications[] = ['title' => 'Pengajuan Pinjam', 'icon' => 'bx-paper-plane', 'color' => 'text-primary'];
                
                $toCheck = $db->table('peminjaman')->where('status', 'diajukan_kembali')->countAllResults();
                if ($toCheck > 0) $notifications[] = ['title' => 'Verifikasi Buku', 'icon' => 'bx-shield-quarter', 'color' => 'text-info'];
            }
        }
        $notificationCount = count($notifications);
        ?>

        <style>
            #layout-navbar {
                background: rgba(255, 255, 255, 0.95) !important;
                backdrop-filter: saturate(180%) blur(10px);
                border-bottom: 1px solid #eef0f2;
                box-shadow: none !important;
            }
            .search-input-group {
                background: #f8f9fa;
                border: 1px solid #e9ecef;
                transition: all 0.3s ease;
            }
            .search-input-group:focus-within {
                background: #fff;
                border-color: #696cff;
                box-shadow: 0 0 0 0.25rem rgba(105, 108, 255, 0.1);
            }
            .nav-item-icon {
                color: #566a7f;
                transition: color 0.2s;
            }
            .nav-item-icon:hover {
                color: #696cff;
            }
            .notification-badge {
                width: 8px;
                height: 8px;
                background: #ff3e1d;
                border: 2px solid #fff;
                padding: 0;
            }
            .dropdown-user .avatar {
                transition: transform 0.2s;
            }
            .dropdown-user:hover .avatar {
                transform: scale(1.05);
            }
        </style>

        <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center" id="layout-navbar">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
                <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                    <i class="bx bx-menu bx-sm"></i>
                </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
                <!-- Global Search -->
                <div class="navbar-nav align-items-center">
                    <form action="<?= base_url('search') ?>" method="get">
                        <div class="nav-item d-flex align-items-center search-input-group px-3 py-1 rounded-3">
                            <i class="bx bx-search fs-5 text-muted"></i>
                            <input type="text" name="keyword" id="nav-search-input" class="form-control border-0 shadow-none bg-transparent ms-1 py-1" placeholder="Cari apapun... (tekan /)" style="width: 250px; font-size: 0.9rem;" value="<?= request()->getGet('keyword') ?>" />
                        </div>
                    </form>
                </div>

                <ul class="navbar-nav flex-row align-items-center ms-auto gap-3">
                    <!-- Notifications -->
                    <li class="nav-item dropdown dropdown-notifications">
                        <a class="nav-link dropdown-toggle hide-arrow position-relative" href="javascript:void(0);" data-bs-toggle="dropdown">
                            <i class="bx bx-bell fs-4 nav-item-icon"></i>
                            <?php if($notificationCount > 0): ?>
                                <span class="badge notification-badge rounded-circle position-absolute" style="top: 10px; right: 5px;"></span>
                            <?php endif; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm p-2" style="min-width: 250px;">
                            <li class="dropdown-header text-uppercase small pb-2 border-bottom mb-2 fw-bold text-muted">Aktivitas Terbaru</li>
                            <?php if($notificationCount > 0): ?>
                                <?php foreach($notifications as $notif): ?>
                                    <li>
                                        <div class="dropdown-item d-flex align-items-center py-2 px-3 rounded text-wrap">
                                            <i class="bx <?= $notif['icon'] ?> <?= $notif['color'] ?> me-3 fs-5"></i>
                                            <span style="font-size: 0.85rem;"><?= $notif['title'] ?></span>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <li class="text-center py-3 text-muted small">Tidak ada notifikasi</li>
                            <?php endif; ?>
                        </ul>
                    </li>

                    <!-- Profile Dropdown -->
                    <li class="nav-item navbar-dropdown dropdown-user dropdown">
                        <a class="nav-link dropdown-toggle hide-arrow d-flex align-items-center" href="javascript:void(0);" data-bs-toggle="dropdown">
                            <div class="avatar avatar-sm border border-light">
                                <?php $fotoNav = user()->foto && user()->foto != 'default.png' ? base_url('img/profil/' . user()->foto) : base_url('assets/img/avatars/1.png'); ?>
                                <img src="<?= $fotoNav ?>" alt class="rounded-circle" style="object-fit:cover" />
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2" style="min-width: 220px;">
                            <li class="px-3 py-2 mb-2 bg-light rounded-3">
                                <div class="d-flex align-items-center border-start border-primary border-3 ps-2">
                                    <div class="flex-grow-1">
                                        <span class="fw-bold d-block text-dark lh-1 mb-1"><?= user()->username; ?></span>
                                        <?php 
                                            $displayRole = user()->role ?? 'USER';
                                            $roleColor = (strtolower($displayRole) == 'admin') ? 'text-primary fw-bold' : 'text-muted';
                                        ?>
                                        <span class="<?= $roleColor ?>" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?= strtoupper($displayRole); ?></span>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2 rounded" href="<?= base_url(in_groups('anggota') ? 'anggota/profil' : 'user'); ?>">
                                    <i class="bx bx-user me-2 fs-5 text-muted"></i>
                                    <span>My Profile</span>
                                </a>
                            </li>
                            <?php
                                $dendaModel = new \App\Models\Denda();
                                $unpaidCount = 0;
                                if (logged_in()) {
                                    if (in_groups('anggota')) {
                                        $db = \Config\Database::connect();
                                        $anggota = $db->table('anggota')->where('user_id', user_id())->get()->getRow();
                                        if ($anggota) { $unpaidCount = $dendaModel->join('peminjaman', 'peminjaman.id = denda.peminjaman_id')->where('peminjaman.anggota_id', $anggota->id)->where('denda.status_bayar', 'belum_lunas')->countAllResults(); }
                                    } else { $unpaidCount = $dendaModel->where('status_bayar', 'belum_lunas')->countAllResults(); }
                                }
                            ?>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between py-2 rounded" href="<?= base_url(in_groups('anggota') ? 'anggota/denda' : 'admin/denda'); ?>">
                                    <div class="d-flex align-items-center">
                                        <i class="bx bx-wallet me-2 fs-5 text-muted"></i>
                                        <span>Billing</span>
                                    </div>
                                    <?php if($unpaidCount > 0): ?>
                                        <span class="badge bg-danger rounded-pill" style="font-size: 0.7rem;"><?= $unpaidCount ?></span>
                                    <?php endif; ?>
                                </a>
                            </li>
                            <li class="dropdown-divider mx-n2 my-2"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center py-2 rounded text-danger" href="<?= base_url('logout'); ?>">
                                    <i class="bx bx-log-out me-2 fs-5"></i>
                                    <span class="fw-bold">Sign Out</span>
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </nav>

        <script>
            // Shortcut pencarian menggunakan tombol "/"
            document.addEventListener('keydown', function(e) {
                if (e.key === '/' && document.activeElement.tagName !== 'INPUT' && document.activeElement.tagName !== 'TEXTAREA') {
                    e.preventDefault();
                    document.getElementById('nav-search-input').focus();
                }
            });
        </script>




<?php 
    $role = user() ? user()->role : 'user';
    $dashUrl = 'user';
    if ($role == 'admin') {
        $dashUrl = 'admin';
    } elseif ($role == 'petugas') {
        $dashUrl = 'petugas';
    } elseif ($role == 'anggota') {
        $dashUrl = 'anggota';
    }
?>

<style>
/* Style Sidebar Mewah */
.app-brand {
    padding: 1.5rem;
    margin-bottom: 0.5rem;
}
.app-brand-link .bx-book-reader {
    background: linear-gradient(135deg, #696cff 0%, #3f4194 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    filter: drop-shadow(0 2px 4px rgba(105, 108, 255, 0.3));
}
.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) {
    background: linear-gradient(72.47deg, #696cff 22.16%, rgba(105, 108, 255, 0.7) 76.47%) !important;
    box-shadow: 0px 4px 8px rgba(105, 108, 255, 0.4) !important;
    color: #fff !important;
}
.menu-vertical .menu-item.active > .menu-link:not(.menu-toggle) i {
    color: #fff !important;
}
.menu-header-text {
    font-weight: 700 !important;
    color: #a1acb8 !important;
    letter-spacing: 1px;
}
.sidebar-profile-card {
    background: linear-gradient(135deg, #f5f5f9 0%, #ffffff 100%);
    border-radius: 12px;
    margin: 1.5rem;
    padding: 1rem;
    border: 1px solid rgba(105, 108, 255, 0.1);
    box-shadow: 0 4px 12px rgba(0,0,0,0.03);
}
.sidebar-profile-card .avatar {
    width: 32px;
    height: 32px;
}
</style>

<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme shadow-lg border-end">
  <div class="app-brand demo">
    <a href="<?= base_url($dashUrl) ?>" class="app-brand-link">
      <span class="app-brand-logo demo">
        <i class='bx bx-book-content fs-1'></i>
      </span>
      <span class="app-brand-text demo menu-text fw-bolder ms-2 text-uppercase" style="font-size: 1.4rem; letter-spacing: -0.5px;">
        Pustaka<span class="text-primary">Kita</span>
      </span>
    </a>

    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="bx bx-chevron-left bx-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboard Section -->
    <li class="menu-item <?= (service('uri')->getSegment(1) == $dashUrl && empty(service('uri')->getSegment(2))) ? 'active' : '' ?>">
      <a href="<?= base_url($dashUrl) ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-grid-alt"></i>
        <div data-i18n="Dashboard">Dashboard</div>
      </a>
    </li>

    <?php if(in_array($role, ['admin', 'petugas'])) : ?>
    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Sirkulasi & Layanan</span>
    </li>
    
    <?php if(in_array($role, ['petugas', 'admin'])) : ?>
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'peminjaman' && service('uri')->getSegment(3) == 'pengajuan') ? 'active' : '' ?>">
      <a href="<?= base_url('admin/peminjaman/pengajuan') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-mail-send text-info"></i>
        <div data-i18n="Pengajuan">Antrian Pinjam</div>
      </a>
    </li>
    <?php endif; ?>
    
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'peminjaman' && service('uri')->getSegment(3) != 'pengajuan') ? 'active' : '' ?>">
      <a href="<?= base_url('admin/peminjaman') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-sync text-success"></i>
        <div data-i18n="Peminjaman">Log Peminjaman</div>
      </a>
    </li>
    
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'denda') ? 'active open' : '' ?>">
      <a href="<?= base_url('admin/denda') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-wallet-alt text-warning"></i>
        <div data-i18n="Denda">Keuangan & Denda</div>
      </a>
    </li>
    
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'laporan') ? 'active open' : '' ?>">
      <a href="<?= base_url('admin/laporan') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bxs-pie-chart-alt-2 text-danger"></i>
        <div data-i18n="Laporan">Analitik & Laporan</div>
      </a>
    </li>

    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Manajemen Data</span>
    </li>
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'buku') ? 'active open' : '' ?>">
      <a href="<?= base_url('admin/buku') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-layer"></i>
        <div data-i18n="Katalog Buku">Koleksi Buku</div>
      </a>
    </li>
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'kategori') ? 'active open' : '' ?>">
      <a href="<?= base_url('admin/kategori') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-purchase-tag-alt"></i>
        <div data-i18n="Kategori Buku">Kategori</div>
      </a>
    </li>
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'anggota') ? 'active open' : '' ?>">
      <a href="<?= base_url('admin/anggota') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-user-pin"></i>
        <div data-i18n="Data Anggota">Database Member</div>
      </a>
    </li>
    <?php endif; ?>

    <?php if($role == 'anggota') : ?>
    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Layanan Literasi</span>
    </li>
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'katalog') ? 'active' : '' ?>">
      <a href="<?= base_url('anggota/katalog') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-collection text-info"></i>
        <div data-i18n="Katalog Buku">Eksplorasi Buku</div>
      </a>
    </li>
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'riwayat') ? 'active' : '' ?>">
      <a href="<?= base_url('anggota/riwayat') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-spreadsheet text-success"></i>
        <div data-i18n="Riwayat Pinjam">Pinjaman Saya</div>
      </a>
    </li>
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'denda') ? 'active' : '' ?>">
      <a href="<?= base_url('anggota/denda') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-credit-card-front text-warning"></i>
        <div data-i18n="Denda">Tagihan Saya</div>
      </a>
    </li>
    <?php endif; ?>

    <?php if($role == 'admin') : ?>
    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Konfigurasi</span>
    </li>
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'users') ? 'active open' : '' ?>">
      <a href="<?= base_url('admin/users') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-shield-quarter"></i>
        <div data-i18n="Akses">Hak Akses User</div>
      </a>
    </li>
    <li class="menu-item <?= (service('uri')->getSegment(2) == 'sistem') ? 'active open' : '' ?>">
      <a href="<?= base_url('admin/sistem/backup') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-cog"></i>
        <div data-i18n="Sistem">Sistem & Backup</div>
      </a>
    </li>
    <?php endif; ?>

    <li class="menu-header small text-uppercase">
      <span class="menu-header-text">Akses Akun</span>
    </li>
    <li class="menu-item <?= (service('uri')->getSegment(1) == ($role == 'anggota' ? 'anggota' : 'user') && (service('uri')->getSegment(2) == 'profil' || !service('uri')->getSegment(2))) ? 'active' : '' ?>">
      <a href="<?= base_url($role == 'anggota' ? 'anggota/profil' : 'user') ?>" class="menu-link">
        <i class="menu-icon tf-icons bx bx-id-card"></i>
        <div data-i18n="Profil Saya">My Identity</div>
      </a>
    </li>
  </ul>

  <!-- Bottom Profile Card -->
  <div class="sidebar-profile-card d-flex align-items-center">
    <div class="avatar avatar-online me-2">
      <img src="<?= user()->foto ? base_url('img/profil/' . user()->foto) : base_url('assets/img/avatars/1.png') ?>" alt class="rounded-circle" style="object-fit:cover">
    </div>
    <div class="flex-grow-1 overflow-hidden">
      <div class="fw-bold text-dark text-truncate" style="font-size: 0.85rem;"><?= user()->username ?></div>
      <div class="text-muted text-uppercase" style="font-size: 0.7rem; letter-spacing: 0.5px;"><?= $role ?></div>
    </div>
    <a href="<?= base_url('logout') ?>" class="text-danger" title="Logout">
        <i class="bx bx-log-out-circle fs-5"></i>
    </a>
  </div>
</aside>


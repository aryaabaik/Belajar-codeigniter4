<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Manajemen Anggota</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Home</a></li>
                    <li class="breadcrumb-item active">Anggota</li>
                </ol>
            </nav>
        </div>
        <?php if(user()->role === 'petugas'): ?>
        <a href="<?= base_url('admin/anggota/create') ?>" class="btn btn-primary">
            <i class="bx bx-user-plus me-1"></i> Registrasi Anggota
        </a>
        <?php endif; ?>
    </div>

    <!-- Stats Overview -->
    <div class="row mb-4">
        <div class="col-md-3 col-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="badge bg-label-primary p-2 mb-2 rounded"><i class="bx bx-group fs-3"></i></div>
                    <h5 class="card-title mb-1"><?= count($anggota) ?></h5>
                    <p class="text-muted mb-0 small">Total Anggota</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="badge bg-label-success p-2 mb-2 rounded"><i class="bx bx-user-check fs-3"></i></div>
                    <h5 class="card-title mb-1"><?= count(array_filter($anggota, fn($a) => !empty($a['username']))) ?></h5>
                    <p class="text-muted mb-0 small">Terhubung Akun</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="badge bg-label-warning p-2 mb-2 rounded"><i class="bx bx-building fs-3"></i></div>
                    <h5 class="card-title mb-1"><?= count(array_unique(array_column($anggota, 'kelas'))) ?></h5>
                    <p class="text-muted mb-0 small">Total Kelas/Dep</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-6 mb-4">
            <div class="card h-100 shadow-sm border-0">
                <div class="card-body">
                    <div class="badge bg-label-info p-2 mb-2 rounded"><i class="bx bx-calendar-star fs-3"></i></div>
                    <h5 class="card-title mb-1"><?= count(array_filter($anggota, fn($a) => date('Y-m', strtotime($a['created_at'])) == date('Y-m'))) ?></h5>
                    <p class="text-muted mb-0 small">Anggota Baru (Bulan Ini)</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header border-bottom d-flex justify-content-between align-items-center py-3">
            <h5 class="mb-0">Daftar Anggota Aktif</h5>
            <div class="d-flex align-items-center">
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="bx bx-search"></i></span>
                    <input type="text" id="searchAnggota" class="form-control" placeholder="Cari NIS atau Nama..." />
                </div>
            </div>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th width="5%" class="ps-4">No</th>
                        <th>Profil Anggota</th>
                        <th>Identitas</th>
                        <th>Kontak</th>
                        <th>Status Akun</th>
                        <th width="10%" class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0" id="tableAnggotaBody">
                    <?php if (count($anggota) > 0) : ?>
                        <?php $no = 1; foreach ($anggota as $row) : ?>
                            <tr class="member-row">
                                <td class="ps-4 fw-bold text-muted"><?= $no++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar me-3">
                                            <span class="avatar-initial rounded-circle bg-label-<?= ['primary', 'success', 'warning', 'info', 'danger'][rand(0, 4)] ?>">
                                                <?= strtoupper(substr($row['name'], 0, 1)) ?>
                                            </span>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold text-heading member-name"><?= esc($row['name']) ?></span>
                                            <small class="text-muted"><?= esc($row['kelas']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="fw-medium text-heading member-nis"><?= esc($row['nis']) ?></span>
                                        <small class="text-muted">NIS / Instansi</small>
                                    </div>
                                </td>
                                <td>
                                    <?php if($row['no_hp']): ?>
                                        <div class="d-flex align-items-center">
                                            <i class="bx bx-phone me-1 text-primary"></i>
                                            <span><?= esc($row['no_hp']) ?></span>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-muted small">---</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if(!empty($row['username'])): ?>
                                        <span class="badge bg-label-success">
                                            <i class="bx bx-check-circle me-1"></i> <?= esc($row['username']) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-label-secondary">Tidak Terhubung</span>
                                    <?php endif; ?>
                                </td>
                                <td class="pe-4">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="<?= base_url('admin/anggota/rekap/' . $row['id']) ?>" class="btn btn-sm btn-icon btn-label-info" title="Detail & Histori">
                                            <i class="bx bx-id-card"></i>
                                        </a>

                                        <?php if(user()->role === 'petugas'): ?>
                                            <a href="<?= base_url('admin/anggota/edit/' . $row['id']) ?>" class="btn btn-sm btn-icon btn-label-primary" title="Edit Profil">
                                                <i class="bx bx-edit-alt"></i>
                                            </a>

                                            <form action="<?= base_url('admin/anggota/delete/' . $row['id']) ?>" method="post" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm btn-icon btn-label-danger btn-delete" title="Hapus Permanen" data-text="Menghapus anggota ini akan memutus hubungan dengan akun loginnya. Lanjutkan?">
                                                    <i class="bx bx-trash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="avatar avatar-xl bg-label-secondary mb-3 mx-auto">
                                    <span class="avatar-initial rounded-circle"><i class="bx bx-user-x fs-1"></i></span>
                                </div>
                                <h5 class="text-muted">Anggota tidak ditemukan</h5>
                                <p class="text-muted small">Belum ada anggota yang terdaftar di perpustakaan ini.</p>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const searchInput = document.getElementById("searchAnggota");
    const rows = document.querySelectorAll(".member-row");

    searchInput.addEventListener("keyup", function() {
        let filter = searchInput.value.toLowerCase();
        rows.forEach(row => {
            let name = row.querySelector(".member-name").textContent.toLowerCase();
            let nis = row.querySelector(".member-nis").textContent.toLowerCase();
            if (name.includes(filter) || nis.includes(filter)) {
                row.style.display = "";
            } else {
                row.style.display = "none";
            }
        });
    });
});
</script>
<?= $this->endSection(); ?>

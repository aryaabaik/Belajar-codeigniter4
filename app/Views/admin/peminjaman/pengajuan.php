<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <span class="text-muted fw-light">Transaksi / <a href="<?= base_url('admin/peminjaman') ?>" class="text-muted">Peminjaman</a> /</span> Pengajuan Baru
            </h4>
            <p class="text-muted mb-0">Kelola permintaan peminjaman buku dari anggota (Self-Service)</p>
        </div>
        <div class="d-flex gap-2">
            <span class="badge bg-label-info py-2 px-3 fs-6 d-flex align-items-center">
                <i class="bx bx-bell me-2"></i> <?= count($pengajuan) ?> Menunggu ACC
            </span>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom py-3">
            <h5 class="mb-0">Antrean Pengajuan</h5>
            <button class="btn btn-sm btn-icon btn-label-secondary" title="Refresh"><i class="bx bx-refresh"></i></button>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead class="bg-light">
                    <tr>
                        <th width="5%" class="ps-4 text-uppercase small fw-bold">No</th>
                        <th class="text-uppercase small fw-bold">Peminjam</th>
                        <th class="text-uppercase small fw-bold">Unit Buku</th>
                        <th class="text-uppercase small fw-bold">Tgl Pengajuan</th>
                        <th width="20%" class="text-center pe-4 text-uppercase small fw-bold">Aksi Keputusan</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php if (count($pengajuan) > 0) : ?>
                        <?php $no = 1; foreach ($pengajuan as $row) : ?>
                            <tr>
                                <td class="ps-4 fw-bold">#<?= $no++ ?></td>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center">
                                        <div class="avatar-wrapper me-3">
                                            <div class="avatar avatar-sm">
                                                <span class="avatar-initial rounded-circle bg-label-primary"><?= strtoupper(substr($row['name'], 0, 1)) ?></span>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold text-heading"><?= esc($row['name']) ?></span>
                                            <small class="text-muted">ID: <?= esc($row['nis']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex flex-column">
                                        <span class="text-dark fw-bold"><?= esc($row['judul']) ?></span>
                                        <div class="d-flex align-items-center mt-1">
                                            <span class="badge bg-label-info p-1 px-2" style="font-size: 0.65rem;"><i class="bx bx-hash me-1"></i><?= esc($row['kode_buku']) ?></span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bx bx-calendar-alt text-muted me-2"></i>
                                        <span><?= esc(date('d M Y', strtotime($row['created_at']))) ?></span>
                                    </div>
                                </td>
                                <td class="pe-4">
                                    <div class="d-flex justify-content-center gap-2">
                                        <form action="<?= base_url('admin/peminjaman/setujui/' . $row['id']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-success btn-sm btn-approve d-flex align-items-center shadow-sm">
                                                <i class="bx bx-check-circle me-1"></i> Setujui
                                            </button>
                                        </form>

                                        <form action="<?= base_url('admin/peminjaman/tolak/' . $row['id']) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm btn-delete d-flex align-items-center" data-text="Aksi ini akan menolak permintaan peminjaman. Lanjutkan?">
                                                <i class="bx bx-x-circle me-1"></i> Tolak
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="empty-state py-4">
                                    <div class="avatar avatar-xl bg-label-secondary mb-3 mx-auto">
                                        <span class="avatar-initial rounded-circle"><i class="bx bx-check-shield fs-1"></i></span>
                                    </div>
                                    <h5 class="mb-1 text-muted">Semua bersih!</h5>
                                    <p class="text-muted">Tidak ada pengajuan peminjaman yang menunggu persetujuan.</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="card-footer border-top bg-light p-3">
            <div class="d-flex align-items-center">
                <i class="bx bx-info-circle me-2 text-info"></i>
                <small class="text-muted">Persetujuan akan otomatis mengurangi stok buku dan mengatur tenggat kembali ke 7 hari dari hari ini.</small>
            </div>
        </div>
    </div>
</div>

<style>
.table th {
    background-color: #f8f9fa !important;
}
.btn-approve:hover {
    background-color: #61d329;
    border-color: #61d329;
    transform: translateY(-1px);
}
.empty-state {
    max-width: 400px;
    margin: 0 auto;
}
</style>
<?= $this->endSection(); ?>

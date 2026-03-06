<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Data Statistik /</span> <?= $title; ?></h4>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center pb-0">
            <h5 class="mb-0 border-bottom pb-2">Laporan Semua Transaksi Peminjaman (History)</h5>
        </div>
        <div class="table-responsive text-nowrap mt-3">
            <table class="table table-striped table-hover">
                <thead class="table-light">
                    <tr>
                        <th width="5%">No</th>
                        <th>Kode Pinjam</th>
                        <th>Nama Anggota</th>
                        <th>Buku Yang Dipinjam</th>
                        <th>Tgl Pinjam & Kembali</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php if (count($laporan) > 0) : ?>
                        <?php $no = 1; foreach ($laporan as $row) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="fw-bold text-primary">#<?= esc($row['id']) ?></span></td>
                                <td><?= esc($row['anggota']) ?></td>
                                <td>
                                    <span class="text-wrap d-inline-block" style="max-width: 250px;">
                                        <?= esc($row['buku_pinjam'] ?? '-') ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-label-info mb-1"><i class="bx bx-log-out-circle me-1"></i> <?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?></span><br>
                                    <span class="badge bg-label-secondary"><i class="bx bx-log-in-circle me-1"></i> <?= date('d M Y', strtotime($row['tanggal_kembali'])) ?></span>
                                </td>
                                <td>
                                    <?php if ($row['status'] == 'dipinjam') : ?>
                                        <span class="badge bg-label-warning text-uppercase"><i class="bx bx-refresh bx-spin me-1"></i> Aktif Pinjam</span>
                                    <?php elseif ($row['status'] == 'dikembalikan') : ?>
                                        <span class="badge bg-label-success text-uppercase"><i class="bx bx-check-double me-1"></i> Selesai</span>
                                    <?php else : ?>
                                        <span class="badge bg-label-danger text-uppercase"><i class="bx bx-x me-1"></i> <?= esc($row['status']) ?></span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada transaksi di perpustakaan.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="container">
                <div class="d-flex justify-content-start my-4">
                    <?= $pager->links('laporan', 'pagination'); ?>
                </div>
            </div>
        </div>
        
    </div>
</div>
<?= $this->endSection(); ?>

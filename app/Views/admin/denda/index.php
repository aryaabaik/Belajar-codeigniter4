<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1"><?= $title; ?></h4>
            <p class="text-muted mb-0">Monitor dan kelola penagihan denda keterlambatan atau kerusakan buku</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-label-secondary" onclick="location.reload()">
                <i class="bx bx-refresh me-1"></i> Refresh Data
            </button>
        </div>
    </div>

    <?php
        $totalUnpaid = 0;
        $totalPaidMonth = 0;
        $countUnpaid = 0;
        $currentMonth = date('m');

        foreach($denda as $d) {
            if($d['status_bayar'] == 'belum_lunas') {
                $totalUnpaid += $d['jumlah_denda'];
                $countUnpaid++;
            } else {
                if(date('m', strtotime($d['updated_at'])) == $currentMonth) {
                    $totalPaidMonth += $d['jumlah_denda'];
                }
            }
        }
    ?>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-sm-6 col-lg-4 mb-4">
            <div class="card card-border-shadow-danger h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2 pb-1">
                        <div class="avatar me-2">
                            <span class="avatar-initial rounded bg-label-danger"><i class="bx bx-wallet"></i></span>
                        </div>
                        <h4 class="ms-1 mb-0">Rp <?= number_format($totalUnpaid, 0, ',', '.') ?></h4>
                    </div>
                    <p class="mb-1">Total Piutang Denda</p>
                    <p class="mb-0">
                        <span class="fw-medium me-1 text-danger"><?= $countUnpaid ?></span>
                        <small class="text-muted">transaksi belum lunas</small>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-sm-6 col-lg-4 mb-4">
            <div class="card card-border-shadow-success h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2 pb-1">
                        <div class="avatar me-2">
                            <span class="avatar-initial rounded bg-label-success"><i class="bx bx-trending-up"></i></span>
                        </div>
                        <h4 class="ms-1 mb-0">Rp <?= number_format($totalPaidMonth, 0, ',', '.') ?></h4>
                    </div>
                    <p class="mb-1">Pemasukan Bulan Ini</p>
                    <p class="mb-0">
                        <span class="fw-medium me-1">Lunas</span>
                        <small class="text-muted">bulan <?= date('M') ?></small>
                    </p>
                </div>
            </div>
        </div>
        <div class="col-sm-12 col-lg-4 mb-4">
            <div class="card card-border-shadow-primary h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2 pb-1">
                        <div class="avatar me-2">
                            <span class="avatar-initial rounded bg-label-primary"><i class="bx bx-receipt"></i></span>
                        </div>
                        <h4 class="ms-1 mb-0"><?= count($denda) ?></h4>
                    </div>
                    <p class="mb-1">Total Histori Denda</p>
                    <p class="mb-0">
                        <span class="fw-medium me-1">Akumulasi</span>
                        <small class="text-muted">sepanjang masa</small>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center border-bottom">
            <h5 class="mb-0">Daftar Tagihan & Riwayat Pembayaran</h5>
            <div class="d-flex align-items-center">
                <div class="input-group input-group-merge">
                    <span class="input-group-text"><i class="bx bx-search"></i></span>
                    <input type="text" class="form-control" id="searchDenda" placeholder="Cari Nama atau ID...">
                </div>
            </div>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th class="ps-4">No. Transaksi</th>
                        <th>Anggota & Buku</th>
                        <th>Keterangan</th>
                        <th>Nominal</th>
                        <th>Status</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0" id="tableDenda">
                    <?php if (count($denda) > 0) : ?>
                        <?php foreach ($denda as $row) : ?>
                            <tr class="denda-row">
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar avatar-xs me-2">
                                            <span class="avatar-initial rounded-circle bg-label-secondary">#</span>
                                        </div>
                                        <span class="fw-bold text-heading"><?= esc($row['peminjaman_id']) ?></span>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-start align-items-center">
                                        <div class="avatar-wrapper me-3">
                                            <div class="avatar avatar-sm">
                                                <span class="avatar-initial rounded-circle bg-label-<?= ['primary', 'info', 'warning', 'success', 'danger'][rand(0, 4)] ?>">
                                                    <?= strtoupper(substr($row['anggota'], 0, 1)) ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column">
                                            <span class="fw-semibold text-heading denda-search-name"><?= esc($row['anggota']) ?></span>
                                            <small class="text-muted text-truncate" style="max-width: 200px;"><?= esc($row['judul']) ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <?php if(!empty($row['keterangan'])): ?>
                                        <span class="badge bg-label-secondary"><?= esc($row['keterangan']) ?></span>
                                    <?php else: ?>
                                        <span class="text-muted small">---</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="fw-bold fs-6 <?= $row['status_bayar'] == 'lunas' ? 'text-success' : 'text-danger' ?>">
                                        Rp <?= number_format($row['jumlah_denda'], 0, ',', '.') ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($row['status_bayar'] == 'lunas') : ?>
                                        <span class="badge bg-label-success rounded-pill px-3">
                                            <i class="bx bx-check-double me-1"></i> LUNAS
                                        </span>
                                    <?php else : ?>
                                        <span class="badge bg-label-warning rounded-pill px-3">
                                            <i class="bx bx-time-five me-1"></i> BELUM LUNAS
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center pe-4">
                                    <?php if ($row['status_bayar'] == 'belum_lunas' && user()->role === 'petugas') : ?>
                                        <div class="d-flex justify-content-center gap-2">
                                            <form action="<?= base_url('admin/denda/bayar/' . $row['id']) ?>" method="post" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-primary btn-sm px-3 shadow-sm btn-bayar" data-total="Rp <?= number_format($row['jumlah_denda'], 0, ',', '.') ?>">
                                                    <i class="bx bx-money me-1"></i> Bayar
                                                </button>
                                            </form>

                                            <?php if(!empty($row['no_hp'])): ?>
                                                <a href="https://wa.me/<?= str_replace(['+', '-', ' '], '', $row['no_hp']) ?>?text=Halo%20<?= urlencode($row['anggota']) ?>,%20ini%20dari%20Perpustakaan.%20Anda%20memiliki%20tagihan%20denda%20sebesar%20Rp<?= number_format($row['jumlah_denda'], 0, ',', '.') ?>%20karena%20<?= urlencode($row['keterangan']) ?>.%20Mohon%20segera%20diselesaikan.%20Terima%20kasih." 
                                                   target="_blank" 
                                                   class="btn btn-label-success btn-sm btn-icon" 
                                                   title="Tagih via WhatsApp">
                                                    <i class="bx bxl-whatsapp fs-4"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    <?php elseif($row['status_bayar'] == 'lunas') : ?>
                                        <button class="btn btn-sm btn-outline-secondary" disabled><i class="bx bx-check me-1"></i> Selesai</button>
                                    <?php else: ?>
                                        <span class="text-muted small">Hubungi Petugas</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="avatar avatar-xl bg-label-secondary mx-auto mb-3">
                                    <span class="avatar-initial rounded-circle"><i class="bx bx-receipt fs-1"></i></span>
                                </div>
                                <h5 class="text-muted">Tidak ada tagihan denda</h5>
                                <p class="text-muted small">Semua data tagihan atau riwayat denda akan muncul di sini.</p>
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
.card-border-shadow-success { border-bottom: 3px solid #71dd37; }

.table th {
    text-transform: uppercase;
    font-size: 0.75rem;
    letter-spacing: 1px;
    font-weight: 600;
}
.btn-bayar:hover { transform: translateY(-1px); transition: all 0.2s; }
</style>

<?= $this->section('scripts'); ?>
<script>
$(document).ready(function() {
    // Search Functionality
    $('#searchDenda').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $('.denda-row').filter(function() {
            const name = $(this).find('.denda-search-name').text().toLowerCase();
            const id = $(this).find('.text-heading').text().toLowerCase();
            $(this).toggle(name.indexOf(value) > -1 || id.indexOf(value) > -1);
        });
    });

    // Confirmation for payment
    $('.btn-bayar').on('click', function(e) {
        e.preventDefault();
        const form = $(this).closest('form');
        const total = $(this).data('total');

        Swal.fire({
            title: 'Konfirmasi Pembayaran',
            text: `Apakah Anda yakin ingin memproses pelunasan denda sebesar ${total}?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#696cff',
            cancelButtonColor: '#8592a3',
            confirmButtonText: 'Ya, Lunasi!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>

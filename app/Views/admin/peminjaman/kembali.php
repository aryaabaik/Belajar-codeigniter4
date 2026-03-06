<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <span class="text-muted fw-light">Transaksi / <a href="<?= base_url('admin/peminjaman') ?>" class="text-muted">Peminjaman</a> /</span> Proses Pengembalian
            </h4>
            <p class="text-muted mb-0">Verifikasi kondisi fisik buku dan selesaikan transaksi</p>
        </div>
        <a href="<?= base_url('admin/peminjaman') ?>" class="btn btn-label-secondary">
            <i class="bx bx-chevron-left me-1"></i> Batal
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">

            <!-- MEMBER REPORT ALERT -->
            <?php if (!empty($laporanKerusakan)): ?>
            <div class="alert alert-danger border-0 shadow-sm mb-4 d-flex align-items-start p-4" role="alert">
                <span class="badge badge-center rounded-pill bg-danger me-3 p-3">
                    <i class="bx bx-error fs-3"></i>
                </span>
                <div class="w-100">
                    <h6 class="alert-heading fw-bold mb-2">Laporan Kerusakan dari Anggota</h6>
                    <p class="mb-3 small">Anggota melaporkan adanya kendala/kerusakan pada unit saat pengajuan kembali. Mohon lakukan pengecekan fisik secara mendalam.</p>
                    
                    <div class="bg-white rounded p-1">
                        <table class="table table-sm mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-3">Keterangan Anggota</th>
                                    <th class="text-end pe-3">Estimasi Denda</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($laporanKerusakan as $lk): ?>
                                <tr>
                                    <td class="ps-3 py-2 fw-medium"><?= esc($lk['keterangan']) ?></td>
                                    <td class="text-end pe-3 py-2 text-danger fw-bold">Rp <?= number_format($lk['jumlah_denda'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <div class="card shadow-sm border-0 overflow-hidden">
                <div class="bg-primary p-4 text-center">
                    <div class="avatar avatar-xl bg-white shadow-sm mb-3 mx-auto">
                        <span class="avatar-initial rounded-circle text-primary fs-1"><i class="bx bx-repost"></i></span>
                    </div>
                    <h5 class="text-white mb-1">Konfirmasi Pengembalian</h5>
                    <p class="text-white opacity-75 mb-0">Peminjam: <strong><?= esc($peminjaman['name']) ?></strong></p>
                </div>
                
                <div class="card-body p-4 pt-5">
                    <div class="row g-4 mb-5">
                        <div class="col-sm-6 border-end">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bx bx-calendar text-muted me-2"></i>
                                <span class="text-muted small text-uppercase fw-semibold">Tanggal Pinjam</span>
                            </div>
                            <h6 class="mb-0"><?= date('d F Y', strtotime($peminjaman['tanggal_pinjam'])) ?></h6>
                        </div>
                        <div class="col-sm-6">
                            <div class="d-flex align-items-center mb-2">
                                <i class="bx bx-calendar-star text-muted me-2"></i>
                                <span class="text-muted small text-uppercase fw-semibold">Tenggat Kembali</span>
                            </div>
                            <h6 class="mb-0 <?= strtotime(date('Y-m-d')) > strtotime($peminjaman['tanggal_kembali']) ? 'text-danger' : '' ?>">
                                <?= date('d F Y', strtotime($peminjaman['tanggal_kembali'])) ?>
                                <?php if(strtotime(date('Y-m-d')) > strtotime($peminjaman['tanggal_kembali'])): ?>
                                    <span class="badge bg-label-danger ms-1">Terlambat</span>
                                <?php endif; ?>
                            </h6>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 d-flex align-items-center">
                        <i class="bx bx-book-bookmark me-2 text-primary"></i> Daftar Unit Buku
                    </h6>
                    <div class="list-group list-group-flush border rounded mb-5">
                        <?php foreach($detail as $d): ?>
                        <div class="list-group-item d-flex justify-content-between align-items-center py-3">
                            <div class="d-flex align-items-center">
                                <span class="badge badge-center rounded bg-label-secondary me-3"><i class="bx bx-book"></i></span>
                                <div>
                                    <span class="fw-semibold d-block text-heading"><?= esc($d['judul']) ?></span>
                                    <small class="text-muted">Kode: <?= esc($d['kode_buku']) ?></small>
                                </div>
                            </div>
                            <i class="bx bx-chevron-right text-muted"></i>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <form action="<?= base_url('admin/peminjaman/proses_kembali/' . $peminjaman['id']) ?>" method="post">
                        <?= csrf_field() ?>
                        
                        <div class="bg-light rounded p-4 mb-4">
                            <div class="mb-4">
                                <label class="form-label fw-bold" for="status_buku">Hasil Penilaian Kondisi (Assessment):</label>
                                <select name="status_buku" class="form-select form-select-lg border-2 border-primary" id="status_buku">
                                    <option value="normal">✅ Normal / Layak (Sesuai)</option>
                                    <option value="rusak" <?= !empty($laporanKerusakan) ? 'selected' : '' ?>>⚠️ Rusak (Denda + Rp 20.000)</option>
                                    <option value="hilang">🚫 Hilang (Denda + Rp 50.000 & Update Stok)</option>
                                </select>
                            </div>

                            <div class="d-flex justify-content-between align-items-center p-3 bg-white rounded border border-dashed">
                                <div class="d-flex align-items-center">
                                    <i class="bx bx-wallet fs-4 me-2 text-primary"></i>
                                    <span class="fw-medium">Akumulasi Denda Telat:</span>
                                </div>
                                <?php if($perkiraanDenda > 0): ?>
                                    <div class="text-end">
                                        <h5 class="text-danger fw-bold mb-0">Rp <?= number_format($perkiraanDenda, 0, ',', '.') ?></h5>
                                        <small class="text-muted">Terlambat sistematis</small>
                                    </div>
                                <?php else: ?>
                                    <span class="badge bg-label-success">Tepat Waktu - Bebas Denda</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="d-grid gap-3">
                            <button type="submit" class="btn btn-primary btn-lg btn-approve py-3 shadow-sm">
                                <i class="bx bx-cloud-upload me-2 fs-4"></i> Selesaikan & Simpan Pengembalian
                            </button>
                            <a href="<?= base_url('admin/peminjaman') ?>" class="btn btn-label-secondary">Kembali ke Daftar</a>
                        </div>
                    </form>
                </div>
                
                <div class="card-footer bg-light border-top p-4">
                    <div class="d-flex">
                        <i class="bx bx-info-circle fs-4 me-3 text-info"></i>
                        <p class="mb-0 small text-muted">Status buku akan otomatis diperbarui dan stok akan bertambah (kecuali status "Hilang"). Klik tombol di atas untuk memvalidasi peminjaman ini sebagai Selesai.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>


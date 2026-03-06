<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Member /</span> <?= $title; ?></h4>

    <?php
        $totalTunggakan = 0;
        foreach($denda as $d) if($d['status_bayar'] != 'lunas') $totalTunggakan += $d['jumlah_denda'];
    ?>

    <!-- Ringkasan Tagihan -->
    <div class="row mb-4">
        <div class="col-md-4 col-6 mb-3">
            <div class="card bg-label-danger border-0 shadow-none h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-danger p-2 me-2 rounded"><i class="bx bx-error-circle text-white"></i></span>
                        <small class="fw-semibold text-danger">Total Tunggakan</small>
                    </div>
                    <h3 class="text-danger fw-bold mb-0">Rp <?= number_format($totalTunggakan, 0, ',', '.') ?></h3>
                    <?php if($totalTunggakan > 0): ?>
                        <small class="text-danger">Segera lunasi untuk dapat meminjam buku!</small>
                    <?php else: ?>
                        <small class="text-success fw-semibold"><i class="bx bx-check-circle"></i> Tidak ada tunggakan</small>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-6 mb-3">
            <div class="card bg-label-success border-0 shadow-none h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-success p-2 me-2 rounded"><i class="bx bx-wallet text-white"></i></span>
                        <small class="fw-semibold text-success">Total Sudah Lunas</small>
                    </div>
                    <?php
                        $totalLunas = 0;
                        foreach($denda as $d) if($d['status_bayar'] == 'lunas') $totalLunas += $d['jumlah_denda'];
                    ?>
                    <h3 class="text-success fw-bold mb-0">Rp <?= number_format($totalLunas, 0, ',', '.') ?></h3>
                    <small class="text-muted">Riwayat pembayaran</small>
                </div>
            </div>
        </div>
        <div class="col-md-4 col-12 mb-3">
            <div class="card bg-label-info border-0 shadow-none h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge bg-info p-2 me-2 rounded"><i class="bx bx-receipt text-white"></i></span>
                        <small class="fw-semibold text-info">Total Tagihan</small>
                    </div>
                    <h3 class="text-info fw-bold mb-0"><?= count($denda) ?> <small class="fs-6 fw-normal">item</small></h3>
                    <small class="text-muted">Keseluruhan catatan denda</small>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Denda -->
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bx bx-receipt me-2 text-warning"></i>Daftar Tagihan & Histori Denda</h5>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Buku</th>
                                <th>Keterangan</th>
                                <th>Jumlah Denda</th>
                                <th>Status</th>
                                <th>Tanggal Tagihan</th>
                                <th>Bayar</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <?php if (count($denda) > 0) : ?>
                                <?php $no = 1; foreach ($denda as $row) : ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><span class="fw-bold"><?= esc($row['judul']) ?></span></td>
                                        <td>
                                            <span class="badge bg-label-secondary small text-wrap" style="max-width:200px; white-space:normal;"><?= esc($row['keterangan']) ?></span>
                                        </td>
                                        <td><span class="text-danger fw-bold">Rp <?= number_format($row['jumlah_denda'], 0, ',', '.') ?></span></td>
                                        <td>
                                            <?php if ($row['status_bayar'] == 'lunas') : ?>
                                                <span class="badge bg-label-success"><i class="bx bx-check-circle me-1"></i> Lunas</span>
                                            <?php else : ?>
                                                <span class="badge bg-label-warning"><i class="bx bx-time-five me-1"></i> Belum Lunas</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                        <td>
                                            <?php if ($row['status_bayar'] != 'lunas') : ?>
                                                <button class="btn btn-sm btn-primary btn-bayar-online"
                                                    data-id="<?= $row['id'] ?>"
                                                    data-judul="<?= esc($row['judul']) ?>"
                                                    data-nominal="<?= $row['jumlah_denda'] ?>"
                                                    data-nominal-fmt="Rp <?= number_format($row['jumlah_denda'], 0, ',', '.') ?>"
                                                    data-url="<?= base_url('anggota/denda/bayar_online/' . $row['id']) ?>">
                                                    <i class="bx bx-credit-card me-1"></i> Bayar Online
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted small"><i class="bx bx-check"></i> Selesai</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bx bx-check-double display-1 opacity-25 text-success"></i>
                                        <p class="h5 mt-3 text-success">Luar Biasa! Anda tidak memiliki denda.</p>
                                        <p class="text-muted small">Kembalikan buku tepat waktu untuk mempertahankan rekam jejak ini.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- =================== MODAL BAYAR ONLINE =================== -->
<div class="modal fade" id="modalBayarOnline" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold"><i class="bx bx-credit-card me-2"></i>Pembayaran Online Denda Perpustakaan</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">

                <!-- Ringkasan -->
                <div class="alert alert-primary d-flex align-items-center mb-4">
                    <i class="bx bx-info-circle me-3 fs-4"></i>
                    <div>
                        <strong>Tagihan untuk:</strong> <span id="pay-judul" class="text-dark"></span><br>
                        <strong>Nominal:</strong> <span id="pay-nominal" class="fw-bold text-danger fs-5"></span>
                    </div>
                </div>

                <!-- Pilih Metode -->
                <h6 class="fw-bold mb-3">Pilih Metode Pembayaran:</h6>

                <!-- Tab Kategori Metode -->
                <ul class="nav nav-pills mb-3" id="payTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-bank">🏦 Transfer Bank</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-ewallet">📱 E-Wallet</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-qris">🔲 QRIS</button>
                    </li>
                </ul>

                <div class="tab-content" id="payTabContent">
                    <!-- Tab Bank -->
                    <div class="tab-pane fade show active" id="tab-bank">
                        <div class="row g-3">
                            <div class="col-6">
                                <label class="card border-2 p-3 text-center cursor-pointer metode-card" data-metode="transfer_bca" style="cursor:pointer">
                                    <input type="radio" name="metode_bayar" value="transfer_bca" class="d-none">
                                    <div class="fw-bold text-primary fs-4">BCA</div>
                                    <small class="text-muted">Virtual Account</small>
                                </label>
                            </div>
                            <div class="col-6">
                                <label class="card border-2 p-3 text-center cursor-pointer metode-card" data-metode="transfer_mandiri" style="cursor:pointer">
                                    <input type="radio" name="metode_bayar" value="transfer_mandiri" class="d-none">
                                    <div class="fw-bold text-warning fs-4">Mandiri</div>
                                    <small class="text-muted">Virtual Account</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Tab E-Wallet -->
                    <div class="tab-pane fade" id="tab-ewallet">
                        <div class="row g-3">
                            <div class="col-4">
                                <label class="card border-2 p-3 text-center metode-card" data-metode="gopay" style="cursor:pointer">
                                    <input type="radio" name="metode_bayar" value="gopay" class="d-none">
                                    <div class="fw-bold text-success fs-4">GoPay</div>
                                    <small class="text-muted">Gojek Wallet</small>
                                </label>
                            </div>
                            <div class="col-4">
                                <label class="card border-2 p-3 text-center metode-card" data-metode="ovo" style="cursor:pointer">
                                    <input type="radio" name="metode_bayar" value="ovo" class="d-none">
                                    <div class="fw-bold text-purple fs-4" style="color: purple;">OVO</div>
                                    <small class="text-muted">OVO Wallet</small>
                                </label>
                            </div>
                            <div class="col-4">
                                <label class="card border-2 p-3 text-center metode-card" data-metode="dana" style="cursor:pointer">
                                    <input type="radio" name="metode_bayar" value="dana" class="d-none">
                                    <div class="fw-bold fs-4" style="color: #1187ed;">DANA</div>
                                    <small class="text-muted">DANA Wallet</small>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Tab QRIS -->
                    <div class="tab-pane fade" id="tab-qris">
                        <div class="row">
                            <div class="col-6 mx-auto">
                                <label class="card border-2 p-3 text-center metode-card" data-metode="qris" style="cursor:pointer">
                                    <input type="radio" name="metode_bayar" value="qris" class="d-none">
                                    <div class="text-center p-3">
                                        <div class="fw-bold text-dark fs-5 mb-1">QRIS</div>
                                        <div class="bg-light rounded p-3" style="font-size: 60px; letter-spacing: -4px;">▓░▓░<br>░▓░▓<br>▓░▓░</div>
                                        <small class="text-muted mt-2 d-block">Scan QR Code dengan aplikasi e-money apapun</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Selected method display -->
                <div id="selected-method-display" class="alert alert-light border mt-3 d-none">
                    <i class="bx bx-check-circle text-success me-1"></i>
                    Metode dipilih: <strong id="selected-method-name"></strong>
                </div>

                <input type="hidden" id="metode-terpilih" value="">
                <input type="hidden" id="pay-url" value="">
                <input type="hidden" id="pay-csrf" value="<?= csrf_hash() ?>">
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x me-1"></i> Batal</button>
                <button class="btn btn-primary" id="btn-konfirmasi-bayar" disabled>
                    <i class="bx bx-check-shield me-1"></i> Konfirmasi & Bayar Sekarang
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Klik tombol bayar
    $('.btn-bayar-online').on('click', function() {
        $('#pay-judul').text($(this).data('judul'));
        $('#pay-nominal').text($(this).data('nominal-fmt'));
        $('#pay-url').val($(this).data('url'));
        $('#metode-terpilih').val('');
        $('#btn-konfirmasi-bayar').prop('disabled', true);
        $('input[name="metode_bayar"]').prop('checked', false);
        $('.metode-card').removeClass('border-primary bg-light');
        $('#selected-method-display').addClass('d-none');
        // Reset CSRF setiap kali modal dibuka supaya tidak expired
        $('#pay-csrf').val('<?= csrf_hash() ?>');
        var modal = new bootstrap.Modal(document.getElementById('modalBayarOnline'));
        modal.show();
    });

    // Pilih metode
    $(document).on('click', '.metode-card', function() {
        var metode = $(this).data('metode');
        $('.metode-card').removeClass('border-primary bg-light');
        $(this).addClass('border-primary bg-light');
        $(this).find('input[type="radio"]').prop('checked', true);
        $('#metode-terpilih').val(metode);
        $('#btn-konfirmasi-bayar').prop('disabled', false);
        $('#selected-method-name').text(metode.replace('_', ' ').toUpperCase());
        $('#selected-method-display').removeClass('d-none');
    });

    // Konfirmasi Pembayaran
    $('#btn-konfirmasi-bayar').on('click', function() {
        var metode = $('#metode-terpilih').val();
        var url    = $('#pay-url').val();
        var csrf   = $('#pay-csrf').val();
        var nominal = $('#pay-nominal').text();

        if (!metode) {
            Swal.fire({ icon: 'warning', title: 'Pilih Metode!', text: 'Silakan pilih metode pembayaran terlebih dahulu.' });
            return;
        }

        // Tutup modal dulu agar SweetAlert tidak terblokir backdrop
        var modalInstance = bootstrap.Modal.getInstance(document.getElementById('modalBayarOnline'));
        if (modalInstance) modalInstance.hide();
        $('.modal-backdrop').remove();
        $('body').removeClass('modal-open').css('overflow', '').css('padding-right', '');

        Swal.fire({
            title: 'Konfirmasi Pembayaran',
            html: `Anda akan membayar <b>${nominal}</b><br>melalui <b>${metode.replace('_', ' ').toUpperCase()}</b>.<br><br>Lanjutkan?`,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: '✓ Ya, Bayar Sekarang!',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#696cff',
        }).then((result) => {
            if (result.isConfirmed) {
                // Tampilkan loading
                Swal.fire({
                    title: 'Memproses...',
                    html: 'Menghubungi server pembayaran...',
                    allowOutsideClick: false,
                    didOpen: () => { Swal.showLoading(); }
                });

                // Kirim AJAX
                setTimeout(function() {
                    $.ajax({
                        url: url,
                        method: 'POST',
                        data: {
                            metode: metode,
                            '<?= csrf_token() ?>': csrf
                        },
                        dataType: 'json',
                        success: function(res) {
                            if (res.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Pembayaran Berhasil! 🎉',
                                    text: res.message,
                                    confirmButtonText: 'Lihat Riwayat',
                                    confirmButtonColor: '#71dd37'
                                }).then(() => { location.reload(); });
                            } else {
                                Swal.fire({ icon: 'error', title: 'Gagal!', text: res.message });
                            }
                        },
                        error: function(xhr) {
                            Swal.fire({ icon: 'error', title: 'Error!', text: 'Terjadi kesalahan koneksi ('+xhr.status+'). Coba lagi.' });
                        }
                    });
                }, 1500);
            } else {
                // Buka kembali modal jika user batal
                new bootstrap.Modal(document.getElementById('modalBayarOnline')).show();
            }
        });
    });
});
</script>
<?= $this->endSection() ?>


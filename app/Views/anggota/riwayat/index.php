<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Member /</span> <?= $title; ?></h4>

    <div class="row">
        <div class="col-md-12 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Daftar Transaksi Saya (Aktif & Histori)</h5>
                    <a href="<?= base_url('anggota/katalog') ?>" class="btn btn-sm btn-primary">
                        <i class="bx bx-plus me-1"></i> Pinjam Buku Baru
                    </a>
                </div>
                <div class="table-responsive text-nowrap">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">No</th>
                                <th>Informasi Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Target Kembali</th>
                                <th>Status Pinjam</th>
                                <th>Denda (Bila Ada)</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="table-border-bottom-0">
                            <?php if (count($riwayat) > 0) : ?>
                                <?php $no = 1; foreach ($riwayat as $row) : ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td>
                                            <span class="fw-bold text-dark d-block mb-1"><?= esc($row['judul']) ?></span>
                                            <span class="badge bg-label-info small">#<?= esc($row['kode_buku']) ?></span>
                                        </td>
                                        <td><?= date('d M Y', strtotime($row['tanggal_pinjam'])) ?></td>
                                        <td><?= date('d M Y', strtotime($row['tanggal_kembali'])) ?></td>
                                        <td>
                                            <?php if($row['status'] == 'diajukan'): ?>
                                                <span class="badge bg-label-info"><i class="bx bx-time me-1"></i> Menunggu Konfirmasi</span>
                                            <?php elseif($row['status'] == 'ditolak'): ?>
                                                <span class="badge bg-label-danger"><i class="bx bx-x-circle me-1"></i> Ditolak Petugas</span>
                                            <?php elseif($row['status'] == 'diajukan_kembali'): ?>
                                                <span class="badge bg-label-primary"><i class="bx bx-loader fs-tiny me-1"></i> Proses Pengembalian</span>
                                            <?php elseif($row['status'] == 'dipinjam'): ?>
                                                <span class="badge bg-label-warning">Dipinjam</span>
                                                <?php if(strtotime(date('Y-m-d')) > strtotime($row['tanggal_kembali'])): ?>
                                                    <br><span class="badge bg-label-danger mt-1 small">Terlambat!</span>
                                                <?php endif; ?>
                                            <?php else: ?>
                                                <span class="badge bg-label-success">Dikembalikan</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php
                                            if(in_array($row['status'], ['dipinjam', 'diajukan_kembali']) && strtotime(date('Y-m-d')) > strtotime($row['tanggal_kembali'])):
                                                $selisih = abs(floor(strtotime(date('Y-m-d')) - strtotime($row['tanggal_kembali'])) / (60*60*24));
                                                echo '<span class="text-danger fw-bold">± Rp' . number_format($selisih*1000, 0, ',', '.') . '</span>';
                                                echo '<br><small class="text-muted">'.$selisih.' hari terlambat</small>';
                                            else:
                                                echo '<span class="text-muted small">-</span>';
                                            endif;
                                            ?>
                                        </td>
                                        <td>
                                            <?php if($row['status'] == 'dipinjam'): ?>
                                                <button type="button" class="btn btn-sm btn-outline-primary btn-kembalikan"
                                                    data-id="<?= $row['id'] ?>"
                                                    data-judul="<?= esc($row['judul']) ?>"
                                                    data-kode="<?= esc($row['kode_buku']) ?>"
                                                    data-terlambat="<?= (strtotime(date('Y-m-d')) > strtotime($row['tanggal_kembali'])) ? 'yes' : 'no' ?>"
                                                    data-selisih="<?= max(0, floor((strtotime(date('Y-m-d')) - strtotime($row['tanggal_kembali'])) / (60*60*24))) ?>">
                                                    <i class="bx bx-redo me-1"></i> Kembalikan
                                                </button>
                                            <?php else: ?>
                                                <span class="text-muted small">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted mt-3">
                                            <i class="bx bx-history display-1 opacity-25"></i>
                                            <p class="h5 mt-3">Anda belum pernah meminjam buku.</p>
                                            <a href="<?= base_url('anggota/katalog') ?>" class="btn btn-outline-primary mt-2">Mulai Pinjam Sekarang</a>
                                        </div>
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

<!-- =================== MODAL PENGEMBALIAN BUKU =================== -->
<div class="modal fade" id="modalKembalikan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="formKembalikan" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="kondisi" id="input-kondisi" value="baik">
            <input type="hidden" name="nominal_denda" id="input-nominal" value="0">

                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title fw-bold"><i class="bx bx-redo me-2"></i>Formulir Pengembalian Buku</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">

                    <!-- Info Buku -->
                    <div class="alert alert-light border mb-3">
                        <div class="d-flex align-items-center">
                            <i class="bx bx-book text-primary fs-4 me-3"></i>
                            <div>
                                <div class="fw-bold" id="modal-judul"></div>
                                <small class="text-muted" id="modal-kode"></small>
                            </div>
                        </div>
                    </div>

                    <!-- Alert keterlambatan -->
                    <div id="alert-terlambat" class="alert alert-warning d-none">
                        <i class="bx bx-error me-2"></i> <strong>Perhatian!</strong>
                        Buku ini terlambat dikembalikan <strong id="teks-selisih"></strong>.
                        Denda keterlambatan otomatis akan dihitung oleh petugas.
                    </div>

                    <!-- Kondisi Buku -->
                    <h6 class="fw-bold mb-3">Kondisi Buku Saat Dikembalikan:</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="card border-2 p-3 text-center kondisi-card selected-card" data-kondisi="baik" style="cursor:pointer; border-color:#71dd37 !important;">
                                <div class="fs-2 mb-1">✅</div>
                                <div class="fw-bold text-success">Baik / Normal</div>
                                <small class="text-muted">Tidak ada kerusakan</small>
                            </label>
                        </div>
                        <div class="col-6">
                            <label class="card border-2 p-3 text-center kondisi-card" data-kondisi="rusak" style="cursor:pointer;">
                                <div class="fs-2 mb-1">⚠️</div>
                                <div class="fw-bold text-danger">Rusak</div>
                                <small class="text-muted">Ada kerusakan/cacat</small>
                            </label>
                        </div>
                    </div>

                    <!-- Form kerusakan (muncul saat pilih rusak) -->
                    <div id="form-rusak" class="d-none">
                        <hr>
                        <h6 class="fw-bold text-danger mb-2"><i class="bx bx-error-circle me-1"></i> Laporan Kerusakan</h6>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi Kerusakan <span class="text-danger">*</span></label>
                            <textarea name="deskripsi_kerusakan" id="deskripsi-kerusakan" class="form-control" rows="3"
                                placeholder="Contoh: Sampul lepas, halaman robek, buku basah/berjamur..."></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Estimasi Tingkat Kerusakan:</label>
                            <div class="d-flex gap-2 flex-wrap">
                                <button type="button" class="btn btn-sm btn-outline-warning quick-denda" data-nominal="25000">Ringan (Rp 25.000)</button>
                                <button type="button" class="btn btn-sm btn-outline-danger quick-denda" data-nominal="75000">Sedang (Rp 75.000)</button>
                                <button type="button" class="btn btn-sm btn-outline-dark quick-denda" data-nominal="150000">Berat (Rp 150.000)</button>
                            </div>
                        </div>
                        <div class="mb-2">
                            <label class="form-label fw-semibold">Nominal Denda (Rp):</label>
                            <input type="number" id="input-nominal-display" class="form-control"
                                placeholder="Masukkan nominal denda (minim Rp 10.000)"
                                min="10000" step="5000">
                            <small class="text-muted">Denda akan dikonfirmasi oleh petugas saat pengecekan fisik.</small>
                        </div>
                        <div class="alert alert-danger mt-2 small">
                            <i class="bx bx-info-circle me-1"></i>
                            Tagihan denda akan <strong>langsung dibuat</strong> setelah Anda submit. Silakan segera lunasi via menu Denda Saya.
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="bx bx-x me-1"></i> Batal</button>
                    <button type="submit" id="btn-submit-kembali" class="btn btn-primary">
                        <i class="bx bx-check me-1"></i> Ajukan Pengembalian
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection(); ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Buka modal saat klik tombol Kembalikan
    $('.btn-kembalikan').on('click', function() {
        var id       = $(this).data('id');
        var judul    = $(this).data('judul');
        var kode     = $(this).data('kode');
        var terlambat= $(this).data('terlambat');
        var selisih  = $(this).data('selisih');

        $('#modal-judul').text(judul);
        $('#modal-kode').text('Kode: ' + kode);
        $('#formKembalikan').attr('action', '<?= base_url('anggota/riwayat/kembalikan/') ?>' + id);

        // Reset form
        $('#input-kondisi').val('baik');
        $('#input-nominal').val(0);
        $('#input-nominal-display').val('');
        $('#deskripsi-kerusakan').val('');
        $('#form-rusak').addClass('d-none');
        $('.kondisi-card').css('border-color', '').css('background-color', '');
        $('[data-kondisi="baik"]').css('border-color', '#71dd37').css('background-color', '#f3fde9');

        // Keterlambatan
        if (terlambat === 'yes') {
            $('#alert-terlambat').removeClass('d-none');
            $('#teks-selisih').text(selisih + ' hari');
        } else {
            $('#alert-terlambat').addClass('d-none');
        }

        new bootstrap.Modal(document.getElementById('modalKembalikan')).show();
    });

    // Pilih kondisi buku
    $(document).on('click', '.kondisi-card', function() {
        var kondisi = $(this).data('kondisi');
        $('.kondisi-card').css('border-color', '').css('background-color', '');
        if (kondisi === 'baik') {
            $(this).css('border-color', '#71dd37').css('background-color', '#f3fde9');
            $('#form-rusak').addClass('d-none');
        } else {
            $(this).css('border-color', '#ff3e1d').css('background-color', '#fff5f4');
            $('#form-rusak').removeClass('d-none');
        }
        $('#input-kondisi').val(kondisi);
    });

    // Tombol shortcut nominal denda
    $(document).on('click', '.quick-denda', function() {
        var nominal = $(this).data('nominal');
        $('#input-nominal-display').val(nominal);
        $('#input-nominal').val(nominal);
        $('.quick-denda').removeClass('active');
        $(this).addClass('active');
    });

    // Update hidden input nominal saat diketik manual
    $('#input-nominal-display').on('input', function() {
        $('#input-nominal').val($(this).val());
    });

    // Submit form dengan konfirmasi SweetAlert
    $('#formKembalikan').on('submit', function(e) {
        e.preventDefault();
        var kondisi = $('#input-kondisi').val();
        var form = this;
        var modalInstance = bootstrap.Modal.getInstance(document.getElementById('modalKembalikan'));

        if (kondisi === 'rusak') {
            var nominal = parseInt($('#input-nominal').val()) || 0;
            var desc = $('#deskripsi-kerusakan').val().trim();
            if (!desc) {
                Swal.fire({ icon: 'warning', title: 'Isi Deskripsi!', text: 'Harap isi deskripsi kerusakan buku.' });
                return;
            }
            if (nominal < 10000) {
                Swal.fire({ icon: 'warning', title: 'Nominal Denda!', text: 'Nominal denda minimal Rp 10.000.' });
                return;
            }

            // Tutup modal dulu agar SweetAlert tidak tertutup backdrop
            if (modalInstance) modalInstance.hide();
            // Hapus backdrop yang tersisa
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open').css('overflow', '').css('padding-right', '');

            Swal.fire({
                icon: 'warning',
                title: 'Lapor Kerusakan Buku',
                html: `Anda melaporkan buku dalam kondisi <b class="text-danger">RUSAK</b>.<br>
                       Tagihan denda <b>Rp ${nominal.toLocaleString('id-ID')}</b> akan otomatis dibuat.<br><br>
                       Pastikan informasi ini benar sebelum melanjutkan.`,
                showCancelButton: true,
                confirmButtonColor: '#ff3e1d',
                cancelButtonColor: '#8592a3',
                confirmButtonText: '⚠️ Ya, Laporkan & Kembalikan',
                cancelButtonText: 'Periksa Lagi'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                } else {
                    // Buka kembali modal jika user batalkan
                    new bootstrap.Modal(document.getElementById('modalKembalikan')).show();
                }
            });
        } else {
            // Tutup modal dulu agar SweetAlert tidak tertutup backdrop
            if (modalInstance) modalInstance.hide();
            $('.modal-backdrop').remove();
            $('body').removeClass('modal-open').css('overflow', '').css('padding-right', '');

            Swal.fire({
                icon: 'question',
                title: 'Konfirmasi Pengembalian',
                text: 'Buku akan diajukan kembali dan perlu dicek fisik oleh petugas. Lanjutkan?',
                showCancelButton: true,
                confirmButtonColor: '#696cff',
                cancelButtonColor: '#8592a3',
                confirmButtonText: 'Ya, Kembalikan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                } else {
                    // Buka kembali modal jika user batalkan
                    new bootstrap.Modal(document.getElementById('modalKembalikan')).show();
                }
            });
        }
    });
});
</script>
<?= $this->endSection() ?>

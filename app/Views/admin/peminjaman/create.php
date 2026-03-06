<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">
                <span class="text-muted fw-light">Transaksi / <a href="<?= base_url('admin/peminjaman') ?>" class="text-muted">Peminjaman</a> /</span> Tambah Baru
            </h4>
            <p class="text-muted mb-0">Input data peminjaman buku untuk anggota secara manual</p>
        </div>
        <a href="<?= base_url('admin/peminjaman') ?>" class="btn btn-label-secondary">
            <i class="bx bx-chevron-left me-1"></i> Kembali
        </a>
    </div>

    <form action="<?= base_url('admin/peminjaman/store') ?>" method="POST" id="formPeminjaman">
        <?= csrf_field() ?>
        <div class="row">
            <!-- Main Form -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">Informasi Transaksi</h5>
                        <small class="text-muted float-end">Lengkapi data di bawah</small>
                    </div>
                    <div class="card-body">
                        <div class="row mb-4">
                            <div class="col-12">
                                <label class="form-label fw-bold" for="anggota_id">Pilih Anggota Peminjam</label>
                                <div class="input-group input-group-merge">
                                    <span class="input-group-text"><i class="bx bx-user"></i></span>
                                    <select name="anggota_id" id="anggota_id" class="form-select" required>
                                        <option value="">-- Cari atau Pilih Anggota --</option>
                                        <?php foreach($anggota as $a): ?>
                                            <option value="<?= $a['id'] ?>" data-nis="<?= esc($a['nis']) ?>"><?= esc($a['name']) ?> (<?= esc($a['nis']) ?>)</option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-6 mb-3 mb-md-0">
                                <label class="form-label fw-bold" for="tanggal_pinjam">Tanggal Pinjam</label>
                                <input type="date" class="form-control" name="tanggal_pinjam" id="tanggal_pinjam" value="<?= date('Y-m-d') ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold" for="tanggal_kembali">Batas Pengembalian</label>
                                <input type="date" class="form-control" name="tanggal_kembali" id="tanggal_kembali" value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                                <div class="form-text text-warning"><i class="bx bx-info-circle me-1"></i>Default durasi pinjam adalah 7 hari.</div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <label class="form-label fw-bold mb-0">Katalog Buku Tersedia</label>
                                <span class="badge bg-label-primary"><?= count($buku) ?> Judul Tersedia</span>
                            </div>
                            
                            <div class="book-selection-container border rounded p-0 overflow-hidden">
                                <div class="bg-light p-2 border-bottom d-flex align-items-center">
                                    <div class="input-group input-group-sm input-group-merge">
                                        <span class="input-group-text"><i class="bx bx-search"></i></span>
                                        <input type="text" class="form-control" id="searchBuku" placeholder="Cari Kode atau Judul Buku...">
                                    </div>
                                </div>
                                <div class="list-group list-group-flush" style="max-height: 400px; overflow-y: auto;" id="listBuku">
                                    <?php if(empty($buku)): ?>
                                        <div class="p-4 text-center">
                                            <i class="bx bx-box fs-1 text-muted opacity-50 mb-2"></i>
                                            <p class="text-muted mb-0">Tidak ada buku tersedia saat ini.</p>
                                        </div>
                                    <?php else: ?>
                                        <?php foreach($buku as $b): ?>
                                            <label class="list-group-item list-group-item-action d-flex align-items-center py-3 book-item" for="buku_<?= $b['id'] ?>" style="cursor: pointer;">
                                                <input class="form-check-input me-3 flex-shrink-0" type="checkbox" name="buku_id[]" value="<?= $b['id'] ?>" id="buku_<?= $b['id'] ?>" data-judul="<?= esc($b['judul']) ?>" data-kode="<?= esc($b['kode_buku']) ?>">
                                                <div class="w-100">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h6 class="mb-0 fw-semibold text-heading"><?= esc($b['judul']) ?></h6>
                                                        <span class="badge bg-label-info"><?= esc($b['kode_buku']) ?></span>
                                                    </div>
                                                    <div class="d-flex align-items-center mt-1">
                                                        <small class="text-muted me-3"><i class="bx bx-layer me-1"></i>Stok: <strong><?= $b['stok'] ?></strong></small>
                                                        <small class="text-muted"><i class="bx bx-purchase-tag-alt me-1"></i>Penerbit: <?= esc($b['penerbit'] ?? 'N/A') ?></small>
                                                    </div>
                                                </div>
                                            </label>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Sidebar -->
            <div class="col-lg-4">
                <div class="card mb-4 shadow-sm border-primary border-top border-3">
                    <div class="card-header pb-2">
                        <h5 class="card-title mb-0">Ringkasan Pinjam</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex flex-column gap-3 mb-4 mt-2">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Peminjam:</span>
                                <span id="summaryAnggota" class="fw-bold text-primary text-end">---</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Total Buku:</span>
                                <span id="summaryTotalBuku" class="fw-bold">0 Buku</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Tgl Kembali:</span>
                                <span id="summaryTglKembali" class="fw-bold"><?= date('d M Y', strtotime('+7 days')) ?></span>
                            </div>
                        </div>

                        <div id="selectedBooksList" class="mb-4">
                            <p class="small text-muted mb-2 text-uppercase fw-semibold letter-spacing-1">Daftar Buku:</p>
                            <div class="alert alert-secondary py-2 px-3 mb-0" id="emptyBooksMsg">
                                <small>Belum ada buku dipilih</small>
                            </div>
                            <ul class="list-unstyled mb-0" id="addedBooks"></ul>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-primary btn-lg shadow-sm" id="btnSubmit" disabled>
                                <i class="bx bx-cloud-upload me-2"></i> Simpan Transaksi
                            </button>
                            <button type="reset" class="btn btn-label-secondary" id="btnReset">Reset Form</button>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info border-0 shadow-none mb-0" role="alert">
                    <div class="d-flex">
                        <i class="bx bx-bulb fs-4 me-2"></i>
                        <div>
                            <p class="mb-0 small"><strong>Tips:</strong> Pastikan kondisi fisik buku sudah diperiksa sebelum diserahkan ke anggota.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<style>
.book-selection-container {
    background: #fff;
}
.book-item:hover {
    background-color: #f8f9fa;
}
.form-check-input:checked + div h6 {
    color: #696cff;
}
#addedBooks li {
    padding: 8px 12px;
    background: #f0f1ff;
    border-radius: 8px;
    margin-bottom: 8px;
    color: #696cff;
    font-size: 0.85rem;
    font-weight: 500;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.letter-spacing-1 { letter-spacing: 0.5px; }
</style>

<?= $this->section('scripts'); ?>
<script>
$(document).ready(function() {
    function updateSummary() {
        const anggota = $('#anggota_id option:selected').text();
        const isAnggotaSelected = $('#anggota_id').val() !== "";
        
        $('#summaryAnggota').text(isAnggotaSelected ? anggota : '---');

        const selectedBooks = $('input[name="buku_id[]"]:checked');
        const count = selectedBooks.length;
        $('#summaryTotalBuku').text(count + ' Buku');

        if(count > 0) {
            $('#emptyBooksMsg').addClass('d-none');
            $('#addedBooks').empty();
            selectedBooks.each(function() {
                const judul = $(this).data('judul');
                const kode = $(this).data('kode');
                $('#addedBooks').append(`<li>
                    <span>${judul}</span>
                    <small class="badge bg-white text-primary p-1 ms-2 font-size-xs" style="font-size: 0.65rem;">${kode}</small>
                </li>`);
            });
            $('#btnSubmit').prop('disabled', !isAnggotaSelected);
        } else {
            $('#emptyBooksMsg').removeClass('d-none');
            $('#addedBooks').empty();
            $('#btnSubmit').prop('disabled', true);
        }
    }

    $('#anggota_id').on('change', updateSummary);
    $(document).on('change', 'input[name="buku_id[]"]', updateSummary);
    
    $('#tanggal_kembali').on('change', function() {
        const val = $(this).val();
        if(val) {
            const date = new Date(val);
            const options = { day: 'numeric', month: 'short', year: 'numeric' };
            $('#summaryTglKembali').text(date.toLocaleDateString('id-ID', options));
        }
    });

    // Search Buku
    $('#searchBuku').on('keyup', function() {
        const value = $(this).val().toLowerCase();
        $('.book-item').filter(function() {
            const text = $(this).text().toLowerCase();
            $(this).toggle(text.indexOf(value) > -1);
        });
    });

    $('#btnReset').on('click', function() {
        setTimeout(updateSummary, 100);
    });
});
</script>
<?= $this->endSection(); ?>
<?= $this->endSection(); ?>

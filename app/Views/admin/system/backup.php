<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pengaturan Sistem /</span> <?= $title; ?></h4>

    <?php if (session()->getFlashdata('success')) : ?>
        <div class="alert alert-success alert-dismissible" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')) : ?>
        <div class="alert alert-danger alert-dismissible" role="alert">
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Database Backup -->
        <div class="col-md-6 col-12 mb-4">
            <div class="card">
                <h5 class="card-header"><i class="bx bx-data text-primary me-2"></i> Database Backup</h5>
                <div class="card-body">
                    <p class="mb-4">Buat salinan data (backup) dari seluruh tabel di dalam sistem perpustakaan. 
                        Proses ini dapat melindungi data krusial Anda seperti <strong>User, Katalog Buku, Peminjaman, dan Denda</strong> agar tidak hilang secara permanen jika terjadi kesalahan sistem.
                    </p>
                    <div class="alert alert-warning mb-4" role="alert">
                        <h6 class="alert-heading fw-bold mb-1">Peringatan Penting!</h6>
                        <span>Pastikan traffic sistem sedang senggang saat melakukan backup database besar.</span>
                    </div>

                    <form action="<?= base_url('admin/sistem/do_backup') ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-primary d-grid w-100">
                            <span class="d-flex align-items-center justify-content-center text-nowrap">
                                <i class="bx bx-download bx-sm me-2"></i> Ekspor SQL / Backup Database Sekarang
                            </span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Maintenance Mode -->
        <div class="col-md-6 col-12 mb-4">
            <div class="card text-center">
                <div class="card-body mt-4">
                    <div class="mb-4">
                        <i class="bx bx-server text-warning" style="font-size: 4rem;"></i>
                    </div>
                    <h5>Mode Maintenance</h5>
                    <p>
                        Gunakan mode <strong>Maintenance</strong> apabila Anda sedang menerapkan <i>Update</i> fitur atau saat melakukan migrasi besar. Anggota tidak akan bisa meminjam buku.
                    </p>
                    <button class="btn btn-label-warning" disabled>Segera Hadir: Aktifkan Mode Maintenance</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

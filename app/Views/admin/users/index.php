<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Pengaturan Sistem /</span> <?= end($title) ? $title : 'Manajemen User'; ?></h4>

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

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Akun Pengguna</h5>
            <?php if(user()->role === 'superadmin'): // Placeholder jika ada superadmin, atau sembunyikan jika admin biasa tidak boleh tambah ?>
            <a href="<?= base_url('admin/users/create') ?>" class="btn btn-primary">
                <i class="bx bx-plus me-1"></i> Tambah User Baru
            </a>
            <?php endif; ?>
        </div>
        <div class="table-responsive text-nowrap">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Role Akses</th>
                        <th>Status</th>
                        <?php if(user()->role !== 'admin'): ?>
                        <th width="20%">Aksi</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                    <?php if (count($users) > 0) : ?>
                        <?php $no = 1; foreach ($users as $row) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><span class="fw-bold text-primary"><?= esc($row->username) ?></span></td>
                                <td><?= esc($row->email) ?></td>
                                <td>
                                    <?php if ($row->role == 'admin') : ?>
                                        <span class="badge bg-label-danger"><i class="bx bx-shield-quarter me-1"></i> Admin</span>
                                    <?php elseif ($row->role == 'petugas') : ?>
                                        <span class="badge bg-label-warning"><i class="bx bx-user-check me-1"></i> Petugas</span>
                                    <?php else : ?>
                                        <span class="badge bg-label-success"><i class="bx bx-user me-1"></i> Anggota</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($row->active) : ?>
                                        <span class="badge bg-label-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-label-secondary">Tidak Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <?php if(user()->role !== 'admin'): ?>
                                <td>
                                    <!-- Edit Role & Data -->
                                    <a href="<?= base_url('admin/users/edit/' . $row->id) ?>" class="btn btn-sm btn-icon btn-outline-primary" title="Edit Data & Role">
                                        <i class="bx bx-edit-alt"></i>
                                    </a>

                                    <?php if ($row->id !== user()->id) : ?>
                                    <!-- Hanya Muncul jika bukan diri sendiri -->
                                    <button type="button" class="btn btn-sm btn-icon btn-outline-warning" title="Reset Password" data-bs-toggle="modal" data-bs-target="#resetModal<?= $row->id ?>">
                                        <i class="bx bx-key"></i>
                                    </button>

                                    <!-- Delete -->
                                    <form action="<?= base_url('admin/users/delete/' . $row->id) ?>" method="post" class="d-inline">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-sm btn-icon btn-outline-danger btn-delete" title="Hapus User" data-text="Menghapus user '<?= esc($row->username) ?>' bersifat permanen dan tidak bisa dikembalikan!">
                                            <i class="bx bx-trash"></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                            </tr>

                            <!-- Modal Reset Password -->
                            <div class="modal fade" id="resetModal<?= $row->id ?>" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog" role="document">
                                    <form action="<?= base_url('admin/users/reset_password/' . $row->id) ?>" method="POST">
                                        <?= csrf_field() ?>
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel1">Reset Password: <?= esc($row->username) ?></h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row">
                                                    <div class="col mb-3">
                                                        <label for="new_password" class="form-label">Password Baru</label>
                                                        <input type="password" id="new_password" name="new_password" class="form-control" placeholder="****" required />
                                                        <div class="form-text">Pastikan password baru minimal 8 karakter.</div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-primary">Reset Password</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data user.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>

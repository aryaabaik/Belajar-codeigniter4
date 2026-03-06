<?= $this->extend('layout/dashboard'); ?>

<?= $this->section('content'); ?> 
<div class="container">
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">User -</span> List</h4>
    </div>

   
        <div class="row">
            <div class="col">
                <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Username</th>
      <th scope="col">Email</th>
      <th scope="col">Role</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <?php $i = 1; ?>
    <?php foreach($users as $user): ?>
    <tr>
      <th scope="row"><?= $i++ ?></th>
      <td><?= $user->username ?></td>
      <td><?= $user->email ?></td>
      <td><?= $user->role ?></td>
      <td>
        <a href="/admin/edit/<?= $user->id ?>" class="btn btn-sm btn-primary">Edit</a>
        <a href="/admin/detail/<?= $user->id ?>" class="btn btn-sm btn-info">Detail</a>
      </td>
    </tr>
    <?php endforeach; ?> 
  </tbody>
</table>
            </div>
        </div>
    </div>
<?= $this->endSection(); ?>
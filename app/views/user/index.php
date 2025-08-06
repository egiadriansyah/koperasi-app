<div class="container-fluid">
    <h3 class="mb-4">Data Petugas</h3>
    <a href="<?= BASEURL; ?>/user/tambah" class="btn btn-primary mb-3">Tambah Petugas</a>

    <?php Flasher::flash(); ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data['users'] as $user): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $user['nama_user'] ?></td>
                <td><?= $user['username'] ?></td>
                <td><?= $user['nama_level'] ?></td>
                <td>
                    <a href="<?= BASEURL; ?>/user/edit/<?= $user['id_user'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?= BASEURL; ?>/user/hapus/<?= $user['id_user'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

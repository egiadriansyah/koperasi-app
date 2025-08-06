<div class="container-fluid">
    <h3 class="mb-4">Data Level</h3>
    <a href="<?= BASEURL; ?>/level/tambah" class="btn btn-primary mb-3">Tambah Level</a>

    <?php Flasher::flash(); ?>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Level</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($data['levels'] as $level): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $level['nama_level'] ?></td>
                <td>
                    <a href="<?= BASEURL; ?>/level/edit/<?= $level['id_level'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?= BASEURL; ?>/level/hapus/<?= $level['id_level'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>

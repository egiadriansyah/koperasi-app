<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

<?php Flasher::flash(); ?>

<a href="<?= BASEURL; ?>/item/tambah" class="btn btn-primary mb-2">Tambah</a>
<table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Item</th>
                <th>UOM</th>
                <th>Harga Beli</th>
                <th>Harga Jual</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['items'] as $i => $row): ?>
                <tr>
                    <td><?= $i + 1; ?></td>
                    <td><?= $row['nama_item']; ?></td>
                    <td><?= $row['uom']; ?></td>
                    <td><?= number_format($row['harga_beli'], 0, ',', '.'); ?></td>
                    <td><?= number_format($row['harga_jual'], 0, ',', '.'); ?></td>
                    <td>
                        <a href="<?= BASEURL; ?>/item/edit/<?= $row['id_item']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= BASEURL; ?>/item/hapus/<?= $row['id_item']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

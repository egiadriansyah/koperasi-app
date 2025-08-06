<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

<?php Flasher::flash(); ?>

<a href="<?= BASEURL; ?>/customer/tambah" class="btn btn-primary mb-2">Tambah Customer</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Telp</th>
                <th>Fax</th>
                <th>Email</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['customer'] as $c) : ?>
                <tr>
                    <td><?= $c['nama_customer']; ?></td>
                    <td><?= $c['alamat']; ?></td>
                    <td><?= $c['telp']; ?></td>
                    <td><?= $c['fax']; ?></td>
                    <td><?= $c['email']; ?></td>
                    <td>
                        <a href="<?= BASEURL; ?>/customer/edit/<?= $c['id_customer']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="<?= BASEURL; ?>/customer/hapus/<?= $c['id_customer']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

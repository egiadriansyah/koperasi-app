<div class="container-fluid">
    <h3 class="mb-4 text-gray-800">Data Transaksi</h3>
    <?php Flasher::flash(); ?>
    <a href="<?= BASEURL; ?>/transaction/tambah" class="btn btn-primary mb-3">Tambah Transaksi</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Item</th>
                <th>Qty</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Sales</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['transactions'] as $i => $row): ?>
            <tr>
                <td><?= $i + 1; ?></td>
                <td><?= $row['nama_item']; ?></td>
                <td><?= $row['quantity']; ?></td>
                <td>Rp <?= number_format($row['price'], 0, ',', '.'); ?></td>
                <td>Rp <?= number_format($row['amount'], 0, ',', '.'); ?></td>
                <td><?= $row['do_number']; ?></td>
                <td>
                    <a href="<?= BASEURL; ?>/transaction/edit/<?= $row['id_transaction']; ?>" class="btn btn-success btn-sm">Edit</a>
                    <a href="<?= BASEURL; ?>/transaction/hapus/<?= $row['id_transaction']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin hapus?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

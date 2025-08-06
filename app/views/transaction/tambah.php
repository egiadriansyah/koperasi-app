<div class="container-fluid">
    <h3 class="mb-4 text-gray-800">Tambah Transaksi</h3>
    <form action="<?= BASEURL; ?>/transaction/simpan" method="post">
        <div class="mb-3">
            <label>Item</label>
            <select name="id_item" class="form-control" required>
                <?php foreach ($data['items'] as $item): ?>
                    <option value="<?= $item['id_item']; ?>"><?= $item['nama_item']; ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="text" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Sales</label>
            <select name="id_sales" class="form-control" required>
                <?php foreach ($data['sales'] as $s): ?>
                    <option value="<?= $s['id_sales']; ?>">DO: <?= $s['do_number']; ?> (<?= $s['tgl_sales']; ?>)</option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= BASEURL; ?>/transaction" class="btn btn-secondary">Kembali</a>
    </form>
</div>

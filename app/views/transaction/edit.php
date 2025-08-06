<div class="container-fluid">
    <h3 class="mb-4 text-gray-800">Edit Transaksi</h3>
    <form action="<?= BASEURL; ?>/transaction/update" method="post">
        <input type="hidden" name="id_transaction" value="<?= $data['transaction']['id_transaction']; ?>">
        <div class="mb-3">
            <label>Item</label>
            <select name="id_item" class="form-control" required>
                <?php foreach ($data['items'] as $item): ?>
                    <option value="<?= $item['id_item']; ?>" <?= $item['id_item'] == $data['transaction']['id_item'] ? 'selected' : ''; ?>>
                        <?= $item['nama_item']; ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-3">
            <label>Quantity</label>
            <input type="number" name="quantity" class="form-control" value="<?= $data['transaction']['quantity']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Harga</label>
            <input type="text" name="price" class="form-control" value="<?= $data['transaction']['price']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Sales</label>
            <select name="id_sales" class="form-control" required>
                <?php foreach ($data['sales'] as $s): ?>
                    <option value="<?= $s['id_sales']; ?>" <?= $s['id_sales'] == $data['transaction']['id_sales'] ? 'selected' : ''; ?>>
                        DO: <?= $s['do_number']; ?> (<?= $s['tgl_sales']; ?>)
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="<?= BASEURL; ?>/transaction" class="btn btn-secondary">Batal</a>
    </form>
</div>

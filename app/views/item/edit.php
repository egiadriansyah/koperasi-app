<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h3 class="h3 mb-4 text-gray-800">Edit Item</h3>

    <form action="<?= BASEURL; ?>/item/update" method="post">
        <!-- ID disembunyikan -->
        <input type="hidden" name="id_item" value="<?= $data['item']['id_item']; ?>">

        <div class="mb-3">
            <label>Nama Item</label>
            <input type="text" name="nama_item" class="form-control" required value="<?= $data['item']['nama_item']; ?>">
        </div>

        <div class="mb-3">
            <label>UOM</label>
            <input type="text" name="uom" class="form-control" value="<?= $data['item']['uom']; ?>">
        </div>

        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_beli" class="form-control" value="<?= $data['item']['harga_beli']; ?>">
        </div>

        <div class="mb-3">
            <label>Harga Jual</label>
            <input type="number" name="harga_jual" class="form-control" value="<?= $data['item']['harga_jual']; ?>">
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= BASEURL; ?>/item" class="btn btn-secondary">Batal</a>
    </form>
</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

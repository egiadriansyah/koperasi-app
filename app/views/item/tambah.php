<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h3 class="h3 mb-4 text-gray-800">Tambah Item</h3>
<form action="<?= BASEURL; ?>/item/simpan" method="post">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama_item" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>UOM</label>
            <input type="text" name="uom" class="form-control">
        </div>
        <div class="mb-3">
            <label>Harga Beli</label>
            <input type="number" name="harga_jual" class="form-control">
        </div>
        <div class="mb-3">
            <label>Harga Jual</label>
            <input type="number" name="harga_beli" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= BASEURL; ?>/item" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h3 class="h3 mb-4 text-gray-800">Tambah Customer</h3>
<form action="<?= BASEURL; ?>/customer/simpan" method="post">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama_customer" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required></textarea>
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telp" class="form-control">
        </div>
        <div class="mb-3">
            <label>Fax</label>
            <input type="text" name="fax" class="form-control">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= BASEURL; ?>/customer" class="btn btn-secondary">Kembali</a>
    </form>
</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->

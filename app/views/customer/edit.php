<!-- Begin Page Content -->
<div class="container-fluid">

<!-- Page Heading -->
<h3 class="h3 mb-4 text-gray-800">Edit Customer</h3>
    <form action="<?= BASEURL; ?>/customer/update" method="post">
        <input type="hidden" name="id_customer" value="<?= $data['customer']['id_customer']; ?>">

        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama_customer" class="form-control" value="<?= $data['customer']['nama_customer']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required><?= $data['customer']['alamat']; ?></textarea>
        </div>
        <div class="mb-3">
            <label>Telepon</label>
            <input type="text" name="telp" class="form-control" value="<?= $data['customer']['telp']; ?>">
        </div>
        <div class="mb-3">
            <label>Fax</label>
            <input type="text" name="fax" class="form-control" value="<?= $data['customer']['fax']; ?>">
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="<?= $data['customer']['email']; ?>">
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="<?= BASEURL; ?>/customer" class="btn btn-secondary">Kembali</a>
    </form>


</div>
<!-- /.container-fluid -->



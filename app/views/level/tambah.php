<div class="container-fluid">
    <h3 class="mb-4">Tambah Level</h3>
    <form action="<?= BASEURL; ?>/level/simpan" method="post">
        <div class="mb-3">
            <label>Nama Level</label>
            <input type="text" name="nama_level" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?= BASEURL; ?>/level" class="btn btn-secondary">Kembali</a>
    </form>
</div>

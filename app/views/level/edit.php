<div class="container-fluid">
    <h3 class="mb-4">Edit Level</h3>
    <form action="<?= BASEURL; ?>/level/update" method="post">
        <input type="hidden" name="id_level" value="<?= $data['level']['id_level'] ?>">

        <div class="mb-3">
            <label>Nama Level</label>
            <input type="text" name="nama_level" class="form-control" value="<?= $data['level']['nama_level'] ?>" required>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="<?= BASEURL; ?>/level" class="btn btn-secondary">Kembali</a>
    </form>
</div>

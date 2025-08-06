<div class="container-fluid">
    <h3 class="mb-4">Tambah Petugas</h3>
    <form action="<?= BASEURL; ?>/user/simpan" method="post">
        <div class="mb-3">
            <label>Nama</label>
            <input type="text" name="nama_user" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Level</label>
            <select name="level_id" class="form-control" required>
                <option value="">-- Pilih Level --</option>
                <?php foreach ($data['levels'] as $lvl): ?>
                    <option value="<?= $lvl['id_level'] ?>"><?= $lvl['nama_level'] ?></option>
                <?php endforeach ?>
            </select>
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?= BASEURL; ?>/user" class="btn btn-secondary">Kembali</a>
    </form>
</div>

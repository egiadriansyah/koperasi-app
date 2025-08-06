<div class="container-fluid">
    <h3 class="mb-4">Identitas Koperasi</h3>
    <?php Flasher::flash(); ?>
    <form action="<?= BASEURL; ?>/identitas/update" method="post">
        <input type="hidden" name="id_identitas" value="<?= $data['identitas']['id_identitas']; ?>">

        <div class="mb-3">
            <label>Nama Identitas</label>
            <input type="text" class="form-control" name="nama_identitas" value="<?= $data['identitas']['nama_identitas']; ?>" required>
        </div>

        <div class="mb-3">
            <label>Badan Hukum</label>
            <input type="text" class="form-control" name="badan_hukum" value="<?= $data['identitas']['badan_hukum']; ?>">
        </div>

        <div class="mb-3">
            <label>NPWP</label>
            <input type="text" class="form-control" name="npwp" value="<?= $data['identitas']['npwp']; ?>">
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" class="form-control" name="email" value="<?= $data['identitas']['email']; ?>">
        </div>

        <div class="mb-3">
            <label>URL</label>
            <input type="text" class="form-control" name="url" value="<?= $data['identitas']['url']; ?>">
        </div>

        <div class="mb-3">
            <label>Alamat</label>
            <textarea class="form-control" name="alamat"><?= $data['identitas']['alamat']; ?></textarea>
        </div>

        <div class="mb-3">
            <label>Telp</label>
            <input type="text" class="form-control" name="telp" value="<?= $data['identitas']['telp']; ?>">
        </div>

        <div class="mb-3">
            <label>Fax</label>
            <input type="text" class="form-control" name="fax" value="<?= $data['identitas']['fax']; ?>">
        </div>

        <div class="mb-3">
            <label>Rekening</label>
            <input type="text" class="form-control" name="rekening" value="<?= $data['identitas']['rekening']; ?>">
        </div>

        <div class="mb-3">
            <label>Foto (URL / Path)</label>
            <input type="text" class="form-control" name="foto" value="<?= $data['identitas']['foto']; ?>">
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
</div>

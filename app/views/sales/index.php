<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Data Invoice</h1>

    <?php Flasher::flash(); ?>

    <button class="btn btn-primary mb-3" data-toggle="modal" data-target="#formModal">Tambah Sales</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>DO Number</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($data['sales'] as $i => $row): ?>
                <tr>
                    <td><?= $i + 1; ?></td>
                    <td><?= $row['tgl_sales']; ?></td>
                    <td><?= $row['nama_customer']; ?></td>
                    <td><?= $row['do_number']; ?></td>
                    <td><?= ucfirst($row['status']); ?></td>
                    <td>
                        <a href="#"
                           class="btn btn-success btn-sm tampilModalUbah"
                           data-toggle="modal"
                           data-target="#formModal"
                           data-id="<?= $row['id_sales']; ?>">Edit</a>
                        <a href="<?= BASEURL; ?>/sales/hapus/<?= $row['id_sales']; ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<!-- Modal Tambah/Ubah -->
<div class="modal fade" id="formModal" tabindex="-1" role="dialog" aria-labelledby="formModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="formSales" action="<?= BASEURL; ?>/sales/tambah" method="post">
                <input type="hidden" name="id_sales" id="id_sales">
                <div class="modal-header">
                    <h5 class="modal-title" id="formModalLabel">Tambah Sales</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <label for="tgl_sales">Tanggal Sales</label>
                        <input type="date" name="tgl_sales" id="tgl_sales" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="id_customer">Customer</label>
                        <select name="id_customer" id="id_customer" class="form-control" required>
                            <option value="">-- Pilih Customer --</option>
                            <?php foreach ($this->model('CustomerModel')->getAll() as $cust): ?>
                                <option value="<?= $cust['id_customer']; ?>"><?= $cust['nama_customer']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="do_number">DO Number</label>
                        <input type="text" name="do_number" id="do_number" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="">-- Pilih Status --</option>
                            <option value="pending">Pending</option>
                            <option value="approved">Approved</option>
                            <option value="lunas">Lunas</option>
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Script AJAX -->
<script>
$(function () {
    $('.tampilModalUbah').on('click', function () {
        $('#formModalLabel').text('Ubah Sales');
        $('#formSales').attr('action', '<?= BASEURL; ?>/sales/ubah');

        const id = $(this).data('id');

        $.ajax({
            url: '<?= BASEURL; ?>/sales/getubah',
            method: 'post',
            data: { id: id },
            dataType: 'json',
            success: function (data) {
                $('#id_sales').val(data.id_sales);
                $('#tgl_sales').val(data.tgl_sales);
                $('#id_customer').val(data.id_customer);
                $('#do_number').val(data.do_number);
                $('#status').val(data.status);
            },
            error: function () {
                alert('Gagal memuat data.');
            }
        });
    });

    $('#formModal').on('hidden.bs.modal', function () {
        $('#formModalLabel').text('Tambah Sales');
        $('#formSales').attr('action', '<?= BASEURL; ?>/sales/tambah');
        $('#formSales')[0].reset();
        $('#id_sales').val('');
    });
});
</script>

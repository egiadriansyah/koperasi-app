<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Profil Saya</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <table class="table table-bordered">
                <tr>
                    <th>Nama</th>
                    <td><?= $data['user']['nama_user']; ?></td>
                </tr>
                <tr>
                    <th>Username</th>
                    <td><?= $data['user']['username']; ?></td>
                </tr>
                <tr>
                    <th>Level</th>
                    <td><?= $data['user']['level']; ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>

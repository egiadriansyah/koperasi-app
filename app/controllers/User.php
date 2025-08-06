<?php

class User extends Controller
{
    public function index()
    {
        $data['title'] = 'Petugas';
        $data['users'] = $this->model('UserModel')->getAll();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('user/index', $data);
        $this->view('templates/footer');
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Petugas';
        $data['levels'] = $this->model('LevelModel')->getAll();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('user/tambah', $data);
        $this->view('templates/footer');
    }

    public function simpan()
    {
        if ($this->model('UserModel')->tambah($_POST) > 0) {
            Flasher::setFlash('berhasil', 'ditambahkan', 'success');
        } else {
            Flasher::setFlash('gagal', 'ditambahkan', 'danger');
        }
        header('Location: ' . BASEURL . '/user');
        exit;
    }

    public function edit($id)
    {
        $data['title'] = 'Edit Petugas';
        $data['user'] = $this->model('UserModel')->getById($id);
        $data['levels'] = $this->model('LevelModel')->getAll();
        $this->view('templates/header', $data);
        $this->view('templates/sidebar', $data);
        $this->view('templates/topbar');
        $this->view('user/edit', $data);
        $this->view('templates/footer');
    }

    public function update()
{
    // Cegah user diubah menjadi level manager (id = 1)
    if ($_POST['level_id'] == 1) {
        Flasher::setFlash('tidak bisa', 'mengubah menjadi manager', 'danger');
        header('Location: ' . BASEURL . '/user/edit/' . $_POST['id_user']);
        exit;
    }

    if ($this->model('UserModel')->ubah($_POST) > 0) {
        Flasher::setFlash('berhasil', 'diubah', 'success');
    } else {
        Flasher::setFlash('gagal', 'diubah', 'danger');
    }

    header('Location: ' . BASEURL . '/user');
    exit;
}


    public function hapus($id)
    {
        if ($this->model('UserModel')->hapus($id) > 0) {
            Flasher::setFlash('berhasil', 'dihapus', 'success');
        } else {
            Flasher::setFlash('gagal', 'dihapus', 'danger');
        }
        header('Location: ' . BASEURL . '/user');
        exit;
    }
}
